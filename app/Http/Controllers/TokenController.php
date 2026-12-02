<?php

namespace App\Http\Controllers;

use App\Models\SesiUjian;
use App\Models\TokenUjian;
use App\Models\Ujian;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TokenController extends Controller
{
    /** Waktu minimal (detik) yang diberikan setelah sesi yang sudah ditutup dibuka kembali */
    private const SISA_MINIMAL_DETIK = 300;

    public function index(Request $request, Ujian $ujian): View
    {
        $this->izin($ujian);

        $ujian->load(['mapel', 'kelas']);
        $siswa = $this->siswaPeserta($ujian)->get();
        $tokens = TokenUjian::where('ujian_id', $ujian->id)->get()->keyBy('user_id');

        // Pencarian: nama, NIS (username), nama kelas, atau kode token
        $cari = trim((string) $request->query('q', ''));
        $tampil = $siswa;

        if ($cari !== '') {
            $kata = mb_strtolower($cari);

            $tampil = $siswa->filter(function ($s) use ($kata, $tokens) {
                return str_contains(mb_strtolower((string) $s->name), $kata)
                    || str_contains(mb_strtolower((string) $s->username), $kata)
                    || str_contains(mb_strtolower((string) ($s->kelas?->nama ?? '')), $kata)
                    || str_contains(mb_strtolower((string) ($tokens->get($s->id)?->token ?? '')), $kata);
            });
        }

        return view('token.index', [
            'ujian' => $ujian,
            'perKelas' => $tampil->groupBy(fn ($s) => $s->kelas->nama),
            'tokens' => $tokens,
            // Ringkasan tetap menghitung semua siswa, bukan hasil pencarian
            'total' => $siswa->count(),
            'adaToken' => $siswa->filter(fn ($s) => $tokens->has($s->id))->count(),
            'dipakai' => $siswa->filter(fn ($s) => $tokens->get($s->id)?->dipakai_at)->count(),
            'cari' => $cari,
            'ditemukan' => $tampil->count(),
        ]);
    }

    /**
     * Layar QR ujian (QR tetap, bisa diunduh dan dicetak).
     * Guru boleh membukanya sejak Draft untuk mencetak lebih awal;
     * siswa baru bisa memakainya setelah ujian diaktifkan.
     */
    public function qr(Ujian $ujian): View|RedirectResponse
    {
        $this->izin($ujian);

        if ($ujian->status === 'selesai') {
            return redirect()->route('token.index', $ujian)
                ->withErrors(['aksi' => 'Ujian sudah ditutup, QR tidak tersedia.']);
        }

        $ujian->load(['mapel', 'kelas']);

        return view('token.qr', [
            'ujian' => $ujian,
            'namaKelas' => $ujian->kelas->pluck('nama')->sort()->implode(', '),
        ]);
    }

    /** Data QR (kode tetap) dan jumlah siswa yang sudah masuk */
    public function qrData(Ujian $ujian): JsonResponse
    {
        $this->izin($ujian);

        if ($ujian->status === 'selesai') {
            return response()->json(['pesan' => 'Ujian sudah ditutup.'], 409);
        }

        $kode = $ujian->kodeMasuk();

        return response()->json([
            'svg' => $this->svgQr('UJIAN:'.$ujian->id.':'.$kode),
            'kode' => $kode,
            'kode_tampil' => substr($kode, 0, 4).' '.substr($kode, 4),
            'masuk' => SesiUjian::where('ujian_id', $ujian->id)->count(),
            'total' => $this->siswaPeserta($ujian)->count(),
        ])->header('Cache-Control', 'no-store');
    }

    public function cetak(Ujian $ujian): View
    {
        $this->izin($ujian);

        $ujian->load(['mapel', 'kelas']);
        $siswa = $this->siswaPeserta($ujian)->get();
        $tokens = TokenUjian::where('ujian_id', $ujian->id)->get()->keyBy('user_id');

        return view('token.cetak', [
            'ujian' => $ujian,
            'perKelas' => $siswa->filter(fn ($s) => $tokens->has($s->id))
                ->groupBy(fn ($s) => $s->kelas->nama),
            'tokens' => $tokens,
        ]);
    }

    public function generate(Ujian $ujian): RedirectResponse
    {
        $this->izin($ujian);

        if ($ujian->status === 'selesai') {
            return back()->withErrors(['aksi' => 'Ujian sudah ditutup, token tidak bisa dibuat.']);
        }

        $siswaIds = $this->siswaPeserta($ujian)->pluck('users.id');
        $sudahAda = TokenUjian::where('ujian_id', $ujian->id)->pluck('user_id');
        $baru = $siswaIds->diff($sudahAda);

        if ($baru->isEmpty()) {
            return back()->with('status', 'Semua siswa sudah memiliki token.');
        }

        DB::transaction(function () use ($baru, $ujian) {
            foreach ($baru as $userId) {
                TokenUjian::create([
                    'ujian_id' => $ujian->id,
                    'user_id' => $userId,
                    'token' => TokenUjian::buatKode(),
                ]);
            }
        });

        return back()->with('status', $baru->count().' token berhasil dibuat.');
    }

    /**
     * Reset siswa: token baru dan hitungan pelanggaran mulai dari 0 lagi (lewat reset_at).
     * Log pelanggaran TIDAK diubah dan jawaban TIDAK dihapus.
     * Sesi yang sudah ditutup dibuka kembali dengan sisa waktu.
     */
    public function reset(Ujian $ujian, User $user): RedirectResponse
    {
        $this->izin($ujian);

        if ($ujian->status === 'selesai') {
            return back()->withErrors(['aksi' => 'Ujian sudah ditutup, token tidak bisa direset.']);
        }

        abort_unless($this->siswaPeserta($ujian)->whereKey($user->id)->exists(), 404);

        $token = TokenUjian::where('ujian_id', $ujian->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $sesi = SesiUjian::where('ujian_id', $ujian->id)
            ->where('user_id', $user->id)
            ->first();

        DB::transaction(function () use ($token, $sesi) {
            // Token baru dan bisa dipakai lagi
            $token->update([
                'token' => TokenUjian::buatKode(),
                'dipakai_at' => null,
            ]);

            if (! $sesi) {
                return;
            }

            $data = ['reset_at' => now()];

            // Hanya sesi yang sudah ditutup yang dibuka kembali.
            // Sesi yang masih berlangsung tidak diubah waktunya.
            if ($sesi->status === 'selesai') {
                // Sisa waktu = waktu yang masih tersisa saat sesi ditutup (minimal SISA_MINIMAL_DETIK)
                $akhir = $sesi->selesai_at ?? $sesi->batas_selesai_at;
                $sisa = max(
                    self::SISA_MINIMAL_DETIK,
                    $sesi->batas_selesai_at->getTimestamp() - $akhir->getTimestamp()
                );

                $data += [
                    'status' => 'berlangsung',
                    'selesai_at' => null,
                    'batas_selesai_at' => now()->addSeconds($sisa),
                    // Nilai lama dikosongkan, akan dihitung ulang saat siswa menyelesaikan ujian
                    'skor' => null,
                    'skor_maks' => null,
                    'nilai' => null,
                ];
            }

            $sesi->update($data);
        });

        return back()->with('status', 'Ujian '.$user->name.' dibuka kembali. Jawaban tetap tersimpan, siswa bisa memindai QR lagi dan melanjutkan.');
    }

    /** Guru: hanya ujian miliknya. Pengawas: hanya ujian yang sedang aktif. */
    private function izin(Ujian $ujian): void
    {
        $u = auth()->user();

        $boleh = ($u->hasRole(User::ROLE_GURU) && (int) $ujian->guru_id === (int) $u->id)
            || ($u->hasRole(User::ROLE_PENGAWAS) && $ujian->status === 'aktif');

        abort_unless($boleh, 403);
    }

    /** Siswa aktif di kelas-kelas peserta ujian */
    private function siswaPeserta(Ujian $ujian)
    {
        return User::with('kelas')
            ->where('role', User::ROLE_SISWA)
            ->where('is_active', true)
            ->whereIn('kelas_id', $ujian->kelas->pluck('id'))
            ->orderBy('kelas_id')
            ->orderBy('name');
    }

    /**
     * QR dibuat di server sebagai SVG (tanpa internet dan tanpa ekstensi PHP tambahan).
     * Margin 4 modul = standar QR, supaya mudah terbaca saat dicetak atau diunduh sebagai SVG.
     */
    private function svgQr(string $teks): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(360, 4), new SvgImageBackEnd()));
        $svg = $writer->writeString($teks);

        // Buang deklarasi XML agar aman disisipkan ke halaman
        return trim(preg_replace('/^<\?xml[^>]*\?>/', '', $svg));
    }
}