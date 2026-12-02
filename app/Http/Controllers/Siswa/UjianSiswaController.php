<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Middleware\PenjagaPerangkat;
use App\Models\Jawaban;
use App\Models\Kehadiran;
use App\Models\LogPelanggaran;
use App\Models\SesiUjian;
use App\Models\Soal;
use App\Models\TokenUjian;
use App\Models\Ujian;
use App\Services\TandaTangan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UjianSiswaController extends Controller
{
    /** Kejadian dalam beberapa detik pertama sejak sesi dimulai (atau direset) diabaikan */
    private const MASA_TENGGANG_DETIK = 10;

    /** Toleransi (detik) setelah waktu habis untuk jawaban yang tertunda di browser */
    private const TOLERANSI_KIRIM_DETIK = 120;

    public function index(Request $request): View
    {
        $user = $request->user();

        // Tutup sesi yang waktunya habis, ujiannya sudah ditutup, atau ujiannya sudah dihapus
        SesiUjian::with('ujian')
            ->where('user_id', $user->id)
            ->where('status', 'berlangsung')
            ->get()
            ->each(fn ($s) => $s->periksaKedaluwarsa());

        // Hanya sesi yang ujiannya masih ada
        $sesi = SesiUjian::whereHas('ujian')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('ujian_id');

        // Ujian untuk kelas siswa, atau yang memilih siswa ini per orang
        $ujian = Ujian::with('mapel')->withCount('soal')
            ->where('status', 'aktif')
            ->where(function ($q) use ($user) {
                $q->whereHas('siswa', fn ($s) => $s->where('users.id', $user->id));
                if ($user->kelas_id) {
                    $q->orWhereHas('kelas', fn ($k) => $k->where('kelas.id', $user->kelas_id));
                }
            })
            ->orderBy('mulai_at')
            ->get()
            ->reject(fn ($u) => $sesi->get($u->id)?->status === 'selesai')
            ->values();

        // Ujian yang bisa dilanjutkan langsung di perangkat ini (tanpa token baru)
        $lanjutIds = $sesi
            ->filter(fn ($s) => $s->status === 'berlangsung'
                && $s->kunci
                && hash_equals($s->kunci, (string) session('sesi_kunci_'.$s->id)))
            ->keys();

        $riwayat = SesiUjian::with('ujian.mapel')
            ->whereHas('ujian')
            ->where('user_id', $user->id)
            ->where('status', 'selesai')
            ->latest('selesai_at')
            ->get();

        // Tanda tangan kehadiran yang sudah disimpan siswa
        $ttd = Kehadiran::where('user_id', $user->id)
            ->whereIn('ujian_id', $ujian->pluck('id'))
            ->whereNotNull('ttd_peserta')
            ->get()
            ->keyBy('ujian_id')
            ->map(fn ($k) => TandaTangan::dataUri($k->ttd_peserta));

        $wajibTtd = (bool) config('ujian.wajib_ttd_peserta');

        return view('siswa.index', compact('ujian', 'sesi', 'lanjutIds', 'riwayat', 'ttd', 'wajibTtd'));
    }

    /**
     * Memulai atau melanjutkan ujian.
     * Isian "token" boleh berisi:
     *  - kode ujian dari QR (8 karakter, tetap selama ujian), atau
     *  - token pribadi siswa (6 karakter) dari pengawas.
     */
    public function mulai(Request $request, Ujian $ujian): RedirectResponse
    {
        $bag = 'ujian'.$ujian->id;
        $user = $request->user();

        $request->validateWithBag($bag, [
            'token' => ['required', 'string', 'max:20'],
        ], ['token.required' => 'Pindai QR atau masukkan kode ujian.']);

        $tolak = fn (string $pesan) => throw ValidationException::withMessages(['token' => $pesan])->errorBag($bag);

        abort_unless($ujian->diikutiOleh($user), 403);

        if ($ujian->status !== 'aktif') {
            $tolak('Ujian ini tidak aktif.');
        }

        // Jenis klien saat ini (app / seb / browser / lain) menentukan batas pelanggaran
        $klien = PenjagaPerangkat::klien($request);

        $sesi = SesiUjian::where('ujian_id', $ujian->id)->where('user_id', $user->id)->first();

        if ($sesi) {
            if ($sesi->status === 'selesai') {
                $tolak('Anda sudah menyelesaikan ujian ini.');
            }
            if ($sesi->periksaKedaluwarsa()) {
                $tolak('Waktu ujian Anda sudah habis.');
            }

            // Sudah melanggar sampai batas (sejak reset terakhir): akhiri sesi dan tolak untuk memulai lagi
            if ($sesi->pelanggaranAktif() >= $this->batasKlien($klien)) {
                $sesi->selesaikan();
                $tolak('Ujian Anda sudah diakhiri karena pelanggaran.');
            }
        } else {
            if (now()->lt($ujian->mulai_at)) {
                $tolak('Ujian belum dimulai.');
            }
            if (now()->gt($ujian->selesai_at)) {
                $tolak('Batas waktu untuk memulai ujian sudah lewat.');
            }
        }

        // Tanda tangan kehadiran wajib untuk memulai ujian baru (bukan untuk melanjutkan sesi)
        if (! $sesi && config('ujian.wajib_ttd_peserta')) {
            $sudahTtd = Kehadiran::where('ujian_id', $ujian->id)
                ->where('user_id', $user->id)
                ->whereNotNull('ttd_peserta')
                ->exists();

            if (! $sudahTtd) {
                $tolak('Isi tanda tangan kehadiran terlebih dahulu.');
            }
        }

        // Spasi dan tanda hubung diabaikan, jadi "K7F2 QXAB" tetap diterima
        $kode = strtoupper(preg_replace('/[\s\-]+/', '', (string) $request->input('token')));
        $lewatQr = strlen($kode) === Ujian::KODE_PANJANG;

        if ($lewatQr && ! $ujian->kodeMasukSah($kode)) {
            $tolak('Kode ujian salah. Pindai QR ujian atau periksa kembali kode yang diketik.');
        }

        $kunci = Str::random(40);

        // Siswa yang terlempar (sesi hilang, HP mati) boleh masuk lagi cukup dengan memindai QR.
        // Perangkat lama otomatis tidak berlaku karena kunci diganti.
        // Set 'izinkan_masuk_ulang_qr' => false di config/ujian.php bila pengawas harus selalu terlibat.
        $masukUlangQr = $sesi
            && $sesi->status === 'berlangsung'
            && $lewatQr
            && config('ujian.izinkan_masuk_ulang_qr', true);

        $sesi = DB::transaction(function () use ($ujian, $user, $kode, $sesi, $bag, $kunci, $klien, $lewatQr, $masukUlangQr) {
            $token = TokenUjian::where('ujian_id', $ujian->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($lewatQr) {
                // Masuk lewat QR: token pribadi dibuat otomatis bila belum ada
                if (! $token) {
                    $token = TokenUjian::create([
                        'ujian_id' => $ujian->id,
                        'user_id' => $user->id,
                        'token' => TokenUjian::buatKode(),
                    ]);
                }
            } elseif (! $token || ! hash_equals($token->token, $kode)) {
                throw ValidationException::withMessages(['token' => 'Token salah.'])->errorBag($bag);
            }

            if ($token->dipakai_at && ! $masukUlangQr) {
                throw ValidationException::withMessages([
                    'token' => 'Anda sudah masuk ujian ini. Minta pengawas untuk mereset token Anda, lalu pindai QR lagi.',
                ])->errorBag($bag);
            }

            $token->update(['dipakai_at' => now()]);

            if ($sesi) {
                // Lanjutkan sesi: perangkat lama tidak berlaku lagi, klien diperbarui
                $sesi->update(['kunci' => $kunci, 'klien' => $klien]);

                return $sesi;
            }

            $ids = $ujian->soal()->orderBy('ujian_soal.urutan')->pluck('soal.id')->all();
            if ($ujian->acak_soal) {
                shuffle($ids);
            }

            return SesiUjian::create([
                'ujian_id' => $ujian->id,
                'user_id' => $user->id,
                'mulai_at' => now(),
                'batas_selesai_at' => now()->addMinutes($ujian->durasi_menit),
                'urutan' => $ids,
                'kunci' => $kunci,
                'klien' => $klien,
                'status' => 'berlangsung',
            ]);
        });

        session()->put('sesi_kunci_'.$sesi->id, $kunci);

        return redirect()->route('siswa.ujian.kerjakan', $sesi);
    }

    /** Simpan tanda tangan kehadiran siswa untuk satu ujian (route: siswa.ttd.simpan) */
    public function simpanTtd(Request $request, Ujian $ujian): RedirectResponse
    {
        $user = $request->user();
        $bag = 'ujian'.$ujian->id;

        $tolak = fn (string $pesan) => throw ValidationException::withMessages(['ttd' => $pesan])->errorBag($bag);

        // Hanya siswa peserta ujian ini (lewat kelas atau dipilih per orang)
        abort_unless($ujian->diikutiOleh($user), 403);

        if ($ujian->status !== 'aktif') {
            $tolak('Ujian ini tidak aktif.');
        }

        // Tanda tangan hanya untuk langkah sebelum ujian dimulai
        if (SesiUjian::where('ujian_id', $ujian->id)->where('user_id', $user->id)->exists()) {
            $tolak('Ujian sudah dimulai, tanda tangan tidak bisa diubah.');
        }

        if (now()->gt($ujian->selesai_at)) {
            $tolak('Batas waktu untuk memulai ujian sudah lewat.');
        }

        $request->validateWithBag($bag, [
            'ttd' => ['required', 'string'],
        ], ['ttd.required' => 'Tanda tangan masih kosong.']);

        // Validasi format, tipe PNG, dan dimensi dilakukan oleh service
        $biner = TandaTangan::baca($request->input('ttd'));

        if ($biner === null) {
            $tolak('Tanda tangan tidak valid. Silakan ulangi.');
        }

        $kehadiran = Kehadiran::firstOrNew([
            'ujian_id' => $ujian->id,
            'user_id' => $user->id,
        ]);

        $lama = $kehadiran->ttd_peserta;

        $kehadiran->ttd_peserta = TandaTangan::tulis($biner, 'ttd/peserta/'.$ujian->id);
        $kehadiran->ttd_at = now();
        $kehadiran->hadir = true;
        $kehadiran->save();

        // Hapus file tanda tangan lama bila diganti
        TandaTangan::hapus($lama);

        return redirect()->route('siswa.dashboard')->with('status', 'Tanda tangan kehadiran tersimpan.');
    }

    public function kerjakan(SesiUjian $sesi): Response|RedirectResponse
    {
        $this->milik($sesi);
        $sesi->load('ujian.mapel');

        // Ujian sudah dihapus: tidak ada yang bisa dikerjakan
        if (! $sesi->ujian) {
            $sesi->periksaKedaluwarsa();

            return redirect()->route('siswa.dashboard');
        }

        if ($sesi->periksaKedaluwarsa() || $sesi->status === 'selesai') {
            return redirect()->route('siswa.ujian.selesai', $sesi);
        }

        if (! $this->kunciValid($sesi)) {
            return redirect()->route('siswa.dashboard')->withErrors([
                'token' => 'Pindai QR atau masukkan kode untuk melanjutkan ujian.',
            ], 'ujian'.$sesi->ujian_id);
        }

        $batas = $this->batas($sesi);
        $jumlahPelanggaran = $sesi->pelanggaranAktif();

        if ($jumlahPelanggaran >= $batas) {
            $sesi->selesaikan();

            return redirect()->route('siswa.ujian.selesai', $sesi);
        }

        $daftar = Soal::with('opsi')->whereIn('id', $sesi->urutan)->get()->keyBy('id');

        // Kunci jawaban (is_benar) sengaja tidak ikut dikirim
        $soal = collect($sesi->urutan)->map(function ($id) use ($daftar) {
            $s = $daftar[$id];

            return [
                'id' => $s->id,
                'tipe' => $s->tipe,
                'stimulus' => $s->stimulus,
                'gambar' => $s->gambar_url,
                'pertanyaan' => $s->pertanyaan,
                'opsi' => $s->opsi->map(fn ($o) => [
                    'kode' => $o->kode,
                    'teks' => $o->teks,
                    'gambar' => $o->gambar_url,
                ])->values()->all(),
            ];
        })->values()->all();

        $tersimpan = $sesi->jawaban()->get()->keyBy('soal_id');

        $init = [
            'soal' => $soal,
            'jawab' => (object) $tersimpan->map(fn ($j) => $j->jawaban)->filter(fn ($v) => $v !== null)->all(),
            'ragu' => (object) $tersimpan->filter(fn ($j) => $j->ragu)->map(fn () => true)->all(),
            'sisa' => $sesi->sisaDetik(),
            'urlJawab' => route('siswa.ujian.jawab', $sesi),
            'urlSelesai' => route('siswa.ujian.selesai', $sesi),
            'urlDashboard' => route('siswa.dashboard'),
            'pelanggaran' => $jumlahPelanggaran,
            'batas' => $batas,
            'klien' => $sesi->klien,                          // 'app' | 'seb' | 'browser'
            'urlLapor' => route('siswa.ujian.lapor', $sesi),
            'urlKeluar' => route('siswa.ujian.keluar', $sesi),
            'urlPing' => route('siswa.ujian.ping', $sesi),
            'kunci' => $sesi->kunci,                          // dikirim lewat header agar tidak bergantung pada session
        ];

        // Halaman ujian baru dimuat: browser jelas masih hidup
        $this->tandaiAktif($sesi);

        return response()
            ->view('siswa.kerjakan', [
                'sesi' => $sesi,
                'ujian' => $sesi->ujian,
                'init' => $init,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function jawab(Request $request, SesiUjian $sesi): JsonResponse
    {
        $this->milik($sesi);
        $sesi->loadMissing('ujian');

        // Perangkat lama (sesi sudah dilanjutkan di perangkat lain) atau kunci tidak sah: 409
        abort_unless($this->kunciValid($sesi), 409);

        if ($sesi->status !== 'berlangsung'
            || ! $sesi->ujian
            || $sesi->ujian->status !== 'aktif'
            || $sesi->batas_selesai_at->getTimestamp() + 10 < now()->getTimestamp()) {
            $sesi->selesaikan();

            return response()->json(['pesan' => 'Waktu ujian telah berakhir.'], 410);
        }

        $data = $request->validate([
            'soal_id' => ['required', 'integer'],
            'ragu' => ['required', 'boolean'],
            'jawaban' => ['nullable'],
        ]);

        abort_unless(in_array((int) $data['soal_id'], $sesi->urutan, true), 422);

        $soal = Soal::with('opsi')->findOrFail($data['soal_id']);
        $jawaban = $this->bersihkan($soal, $request->input('jawaban'));

        $cari = ['sesi_ujian_id' => $sesi->id, 'soal_id' => $soal->id];
        $isi = ['jawaban' => $jawaban, 'ragu' => $data['ragu']];

        try {
            Jawaban::updateOrCreate($cari, $isi);
        } catch (UniqueConstraintViolationException $e) {
            // Dua request bersamaan membuat baris yang sama: perbarui yang sudah ada
            Jawaban::where($cari)->first()?->update($isi);
        }

        // Siswa aktif menjawab: browser jelas masih hidup
        $this->tandaiAktif($sesi);

        return response()->json(['ok' => true, 'sisa' => $sesi->sisaDetik()]);
    }

    public function lapor(Request $request, SesiUjian $sesi): JsonResponse
    {
        $this->milik($sesi);
        $sesi->loadMissing('ujian');

        abort_unless($this->kunciValid($sesi), 409);

        if ($sesi->periksaKedaluwarsa() || $sesi->status !== 'berlangsung') {
            return response()->json(['pesan' => 'Waktu ujian telah berakhir.'], 410);
        }

        $batas = $this->batas($sesi);

        // Abaikan kejadian dalam masa tenggang setelah sesi dimulai atau direset
        if ($this->dalamMasaTenggang($sesi)) {
            return response()->json([
                'jumlah' => $sesi->pelanggaranAktif(),
                'batas' => $batas,
                'selesai' => false,
            ]);
        }

        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(LogPelanggaran::LABEL))],
            'keterangan' => ['nullable', 'string', 'max:200'],
            'kejadian' => ['nullable', 'string', 'max:64'],
        ]);

        // Laporan yang sama (dikirim ulang browser karena jaringan) hanya dihitung sekali
        if (! empty($data['kejadian'])
            && ! Cache::add('lapor:'.$sesi->id.':'.$data['kejadian'], 1, now()->addMinutes(10))) {
            return response()->json([
                'jumlah' => $sesi->pelanggaranAktif(),
                'batas' => $batas,
                'selesai' => false,
            ]);
        }

        $dihitung = in_array($data['jenis'], LogPelanggaran::DIHITUNG, true);

        // Kejadian yang sama dalam 2 detik dianggap satu kali
        $duplikat = $sesi->log()
            ->where('jenis', $data['jenis'])
            ->where('created_at', '>=', now()->subSeconds(2))
            ->exists();

        if (! $duplikat) {
            $sesi->log()->create([
                'jenis' => $data['jenis'],
                'keterangan' => $data['keterangan'] ?? null,
                'dihitung' => $dihitung,
            ]);
        }

        $jumlah = $sesi->pelanggaranAktif();
        $selesai = false;

        if ($dihitung && $jumlah >= $batas) {
            $sesi->selesaikan();
            $selesai = true;
        }

        return response()->json(['jumlah' => $jumlah, 'batas' => $batas, 'selesai' => $selesai]);
    }

    /**
     * Siswa meninggalkan aplikasi/tab ujian.
     * Dihitung sebagai pelanggaran; ujian selesai bila sudah mencapai batas.
     */
    public function keluar(Request $request, SesiUjian $sesi): JsonResponse
    {
        $this->milik($sesi);
        $sesi->loadMissing('ujian');

        abort_unless($this->kunciValid($sesi), 409);

        // Sudah selesai atau kedaluwarsa: tidak ada yang perlu dilakukan
        if ($sesi->periksaKedaluwarsa() || $sesi->status !== 'berlangsung') {
            return response()->json(['ok' => true, 'selesai' => true]);
        }

        $batas = $this->batas($sesi);

        // Abaikan kejadian dalam masa tenggang setelah sesi dimulai atau direset
        if ($this->dalamMasaTenggang($sesi)) {
            return response()->json([
                'ok' => true,
                'selesai' => false,
                'jumlah' => $sesi->pelanggaranAktif(),
                'batas' => $batas,
            ]);
        }

        // Kejadian yang sama dalam 2 detik dianggap satu kali
        $duplikat = $sesi->log()
            ->where('jenis', 'keluar_aplikasi')
            ->where('created_at', '>=', now()->subSeconds(2))
            ->exists();

        if (! $duplikat && array_key_exists('keluar_aplikasi', LogPelanggaran::LABEL)) {
            $sesi->log()->create([
                'jenis' => 'keluar_aplikasi',
                'keterangan' => 'Siswa meninggalkan aplikasi/tab ujian.',
                'dihitung' => true,
            ]);
        }

        $jumlah = $sesi->pelanggaranAktif();
        $selesai = $jumlah >= $batas;

        if ($selesai) {
            $sesi->selesaikan();
        }

        return response()->json([
            'ok' => true,
            'selesai' => $selesai,
            'jumlah' => $jumlah,
            'batas' => $batas,
        ]);
    }

    /**
     * Heartbeat: menjaga sesi tetap hidup, menyegarkan CSRF, menyinkronkan sisa waktu dengan server,
     * dan mendeteksi siswa yang pergi tanpa sempat dilaporkan JavaScript.
     */
    public function ping(SesiUjian $sesi): JsonResponse
    {
        $this->milik($sesi);
        $sesi->loadMissing('ujian');

        abort_unless($this->kunciValid($sesi), 409);

        $sesi->periksaKedaluwarsa();

        $baru = false;

        if ($sesi->status === 'berlangsung') {
            $baru = $this->periksaSenyap($sesi);

            if ($baru && $sesi->pelanggaranAktif() >= $this->batas($sesi)) {
                $sesi->selesaikan();
            } else {
                $this->tandaiAktif($sesi);
            }
        }

        return response()->json([
            'csrf' => csrf_token(),
            'sisa' => $sesi->sisaDetik(),
            'selesai' => $sesi->status !== 'berlangsung',
            'jumlah' => $sesi->pelanggaranAktif(),
            'batas' => $this->batas($sesi),
            'pelanggaran_baru' => $baru,
        ]);
    }

    public function kirim(Request $request, SesiUjian $sesi): RedirectResponse
    {
        $this->milik($sesi);

        // Jawaban yang gagal tersimpan satu per satu di browser tetap masuk sebelum dinilai
        if ($sesi->status === 'berlangsung'
            && $this->kunciValid($sesi)
            && $request->filled('jawaban_json')) {
            $this->simpanMassal($sesi, (string) $request->input('jawaban_json'));
        }

        $sesi->selesaikan();

        return redirect()->route('siswa.ujian.selesai', $sesi);
    }

    public function selesai(SesiUjian $sesi): View|RedirectResponse
    {
        $this->milik($sesi);
        $sesi->load('ujian.mapel');

        $sesi->periksaKedaluwarsa();

        // Ujian sudah dihapus: tidak ada halaman hasil untuk ditampilkan
        if (! $sesi->ujian) {
            return redirect()->route('siswa.dashboard');
        }

        if ($sesi->status !== 'selesai') {
            return redirect()->route('siswa.ujian.kerjakan', $sesi);
        }

        return view('siswa.selesai', [
            'sesi' => $sesi,
            'ujian' => $sesi->ujian,
            'terjawab' => $sesi->jawaban()->whereNotNull('jawaban')->count(),
            'total' => count($sesi->urutan),
            'tampilNilai' => $sesi->ujian->tampil_nilai,
        ]);
    }

    private function milik(SesiUjian $sesi): void
    {
        abort_unless((int) $sesi->user_id === (int) auth()->id(), 403);
    }

    /**
     * Kunci sesi dibaca dari header/field form lebih dulu, session hanya cadangan.
     * Dengan begitu sesi yang hilang atau cookie WebView yang tidak terkirim tidak mengusir siswa.
     */
    private function kunciValid(SesiUjian $sesi): bool
    {
        if (! $sesi->kunci) {
            return false;
        }

        $kandidat = request()->header('X-Kunci-Sesi')
            ?: request()->input('kunci')
            ?: session('sesi_kunci_'.$sesi->id);

        return $kandidat && hash_equals($sesi->kunci, (string) $kandidat);
    }

    /** Batas pelanggaran untuk sebuah sesi, berdasarkan jenis klien yang tercatat */
    private function batas(SesiUjian $sesi): int
    {
        return $this->batasKlien((string) $sesi->klien);
    }

    /** Browser = batas_browser; aplikasi, SEB, dan lainnya = batas_app */
    private function batasKlien(string $klien): int
    {
        $nilai = $klien === 'browser'
            ? config('ujian.batas_browser', 2)
            : config('ujian.batas_app', 1);

        return max(1, (int) $nilai);
    }

    /**
     * True jika sesi baru dimulai atau baru direset kurang dari MASA_TENGGANG_DETIK detik lalu.
     * Setelah reset, siswa perlu waktu memindai QR dan masuk layar penuh lagi.
     */
    private function dalamMasaTenggang(SesiUjian $sesi): bool
    {
        $acuan = collect([$sesi->mulai_at, $sesi->reset_at])
            ->filter()
            ->max();

        return $acuan !== null
            && $acuan->gt(now()->subSeconds(self::MASA_TENGGANG_DETIK));
    }

    /** Catat bahwa browser siswa masih hidup (tanpa mengubah updated_at) */
    private function tandaiAktif(SesiUjian $sesi): void
    {
        SesiUjian::whereKey($sesi->id)->update(['terakhir_ping_at' => now()]);
    }

    /**
     * Deteksi kepergian yang tidak sempat dilaporkan JavaScript
     * (Chrome HP dibekukan atau dimatikan sistem saat di background).
     * Mengembalikan true bila satu pelanggaran baru dicatat.
     *
     * Aturan: bila tidak ada ping lebih dari 'ujian.jeda_senyap' detik DAN tidak ada
     * pelanggaran yang tercatat sejak ping terakhir, berarti browser pergi tanpa melapor.
     * Hanya untuk klien 'browser'; aplikasi Android punya jalur sendiri lewat Flutter.
     */
    private function periksaSenyap(SesiUjian $sesi): bool
    {
        $terakhir = $sesi->terakhir_ping_at;

        if ($sesi->klien !== 'browser' || ! $terakhir || $this->dalamMasaTenggang($sesi)) {
            return false;
        }

        $jeda = now()->getTimestamp() - $terakhir->getTimestamp();

        if ($jeda <= (int) config('ujian.jeda_senyap', 120)) {
            return false;
        }

        // Browser sudah melapor sendiri selama jeda ini: jangan dihitung dua kali
        $sudahTercatat = $sesi->log()
            ->where('dihitung', true)
            ->where('created_at', '>=', $terakhir)
            ->exists();

        if ($sudahTercatat) {
            return false;
        }

        // Dua ping bersamaan untuk jeda yang sama hanya dihitung sekali
        if (! Cache::add('senyap:'.$sesi->id.':'.$terakhir->getTimestamp(), 1, now()->addMinutes(10))) {
            return false;
        }

        $sesi->log()->create([
            'jenis' => 'keluar_halaman',
            'keterangan' => 'Tidak ada sinyal dari browser selama '.$jeda.' detik (terdeteksi server).',
            'dihitung' => true,
        ]);

        return true;
    }

    /** Simpan semua jawaban dari browser sekaligus (toleransi setelah waktu habis) */
    private function simpanMassal(SesiUjian $sesi, string $json): void
    {
        if ($sesi->batas_selesai_at->getTimestamp() + self::TOLERANSI_KIRIM_DETIK < now()->getTimestamp()) {
            return;
        }

        $d = json_decode($json, true);
        if (! is_array($d)) {
            return;
        }

        $jawab = is_array($d['jawab'] ?? null) ? $d['jawab'] : [];
        $ragu = is_array($d['ragu'] ?? null) ? $d['ragu'] : [];
        $daftar = Soal::with('opsi')->whereIn('id', $sesi->urutan)->get()->keyBy('id');

        DB::transaction(function () use ($daftar, $jawab, $ragu, $sesi) {
            foreach ($daftar as $id => $soal) {
                if (! array_key_exists($id, $jawab) && ! array_key_exists($id, $ragu)) {
                    continue;
                }

                try {
                    $nilai = $this->bersihkan($soal, $jawab[$id] ?? null);
                } catch (HttpException $e) {
                    continue; // jawaban tidak valid dilewati
                }

                $cari = ['sesi_ujian_id' => $sesi->id, 'soal_id' => $id];
                $isi = ['jawaban' => $nilai, 'ragu' => (bool) ($ragu[$id] ?? false)];

                try {
                    Jawaban::updateOrCreate($cari, $isi);
                } catch (UniqueConstraintViolationException $e) {
                    Jawaban::where($cari)->first()?->update($isi);
                }
            }
        });
    }

    /** Pastikan jawaban sesuai tipe soal dan hanya memakai kode opsi yang ada */
    private function bersihkan(Soal $soal, mixed $nilai): array|string|null
    {
        if ($nilai === null || $nilai === '' || $nilai === []) {
            return null;
        }

        $kode = $soal->opsi->pluck('kode')->all();

        if ($soal->tipe === 'pg') {
            abort_unless(is_string($nilai) && in_array($nilai, $kode, true), 422, 'Jawaban tidak valid.');

            return $nilai;
        }

        if ($soal->tipe === 'pg_kompleks') {
            abort_unless(is_array($nilai) && array_is_list($nilai), 422, 'Jawaban tidak valid.');

            $nilai = array_values(array_unique($nilai));
            $semuaValid = collect($nilai)->every(fn ($v) => is_string($v) && in_array($v, $kode, true));
            abort_unless($semuaValid && count($nilai) <= 2, 422, 'Jawaban tidak valid.');

            return $nilai;
        }

        // benar_salah: {"1": true, "2": false}
        abort_unless(is_array($nilai), 422, 'Jawaban tidak valid.');

        $hasil = [];
        foreach ($nilai as $k => $v) {
            $k = (string) $k;
            abort_unless(in_array($k, $kode, true) && is_bool($v), 422, 'Jawaban tidak valid.');
            $hasil[$k] = $v;
        }

        return $hasil ?: null;
    }
}