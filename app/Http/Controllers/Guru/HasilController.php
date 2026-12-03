<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\LogPelanggaran;
use App\Models\SesiUjian;
use App\Models\Soal;
use App\Models\Ujian;
use App\Models\User;
use App\Services\Penilai;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HasilController extends Controller
{
    public function index(Ujian $ujian): View
    {
        $this->milik($ujian);
        $ujian->load(['mapel', 'kelas']);

        $this->rapikan($ujian);

        $sesi = SesiUjian::where('ujian_id', $ujian->id)
            ->withCount(['log as pelanggaran' => fn ($q) => $q
                ->where('dihitung', true)
                // Hanya pelanggaran sejak reset terakhir
                ->where(fn ($w) => $w
                    ->whereNull('sesi_ujian.reset_at')
                    ->orWhereColumn($q->qualifyColumn('created_at'), '>', 'sesi_ujian.reset_at')),
            ])
            ->get()
            ->keyBy('user_id');

        $siswa = $this->daftarSiswa($ujian, $sesi->keys());

        $selesai = $sesi->where('status', 'selesai')->whereNotNull('nilai');

        return view('guru.hasil.index', [
            'ujian' => $ujian,
            'sesi' => $sesi,
            'perKelas' => $siswa->groupBy(fn ($s) => $s->kelas?->nama ?? '-'),
            'stat' => [
                'peserta' => $siswa->count(),
                'mulai' => $sesi->count(),
                'selesai' => $selesai->count(),
                'rata' => $selesai->avg('nilai'),
                'tertinggi' => $selesai->max('nilai'),
                'terendah' => $selesai->min('nilai'),
            ],
        ]);
    }

    public function detail(Ujian $ujian, SesiUjian $sesi): View
    {
        $this->milik($ujian);
        abort_unless((int) $sesi->ujian_id === (int) $ujian->id, 404);

        $this->rapikan($ujian);
        $sesi->refresh()->load('user.kelas');

        $daftar = Soal::with('opsi')->whereIn('id', $sesi->urutan)->get()->keyBy('id');
        $jawaban = $sesi->jawaban()->get()->keyBy('soal_id');
        $log = $sesi->log()->orderBy('created_at')->get();

        $baris = collect($sesi->urutan)->map(function ($id) use ($daftar, $jawaban) {
            $s = $daftar->get($id);
            $j = $jawaban->get($id);
            $dijawab = $j && $j->jawaban !== null;

            return [
                'soal' => $s,
                'jawaban' => $this->teksJawaban($s, $j?->jawaban),
                'kunci' => $this->teksKunci($s),
                'dijawab' => $dijawab,
                'benar' => $j?->is_benar,
                'poin' => $j?->poin_didapat ?? 0,
                'ragu' => (bool) $j?->ragu,
                // Waktu terakhir jawaban diubah (updated_at)
                'waktu' => $dijawab ? $j->updated_at : null,
            ];
        })->filter(fn ($b) => $b['soal'])->values();

        // Jarak waktu dihitung berdasarkan urutan pengerjaan sebenarnya (bukan nomor soal)
        $prev = $sesi->mulai_at->getTimestamp();
        $selisih = [];
        $urutKerja = [];
        $n = 0;

        $terurut = $baris
            ->filter(fn ($b) => $b['waktu'])
            ->sortBy(fn ($b) => $b['waktu']->getTimestamp());

        foreach ($terurut as $i => $b) {
            $t = $b['waktu']->getTimestamp();
            $selisih[$i] = max(0, $t - $prev);
            $urutKerja[$i] = ++$n;
            $prev = $t;
        }

        $waktuTerakhir = $n > 0 ? $prev : null;

        $baris = $baris->map(fn ($b, $i) => $b + [
            'selisih' => $selisih[$i] ?? null,
            'urut_kerja' => $urutKerja[$i] ?? null,
        ]);

        // Total durasi pengerjaan (detik); null bila sesi belum selesai
        $durasiTotal = $sesi->selesai_at
            ? max(0, $sesi->selesai_at->getTimestamp() - $sesi->mulai_at->getTimestamp())
            : null;

        // ---- Ringkasan statistik ----
        $daftarSelisih = $baris->pluck('selisih')->filter(fn ($v) => $v !== null);

        $ringkasan = [
            'total' => $baris->count(),
            'dijawab' => $baris->where('dijawab', true)->count(),
            'tidak_dijawab' => $baris->where('dijawab', false)->count(),
            'benar' => $baris->filter(fn ($b) => $b['dijawab'] && $b['benar'])->count(),
            'salah' => $baris->filter(fn ($b) => $b['dijawab'] && ! $b['benar'])->count(),
            'ragu' => $baris->where('ragu', true)->count(),
            'rata_selisih' => $daftarSelisih->isNotEmpty() ? (int) round($daftarSelisih->avg()) : null,
            'maks_selisih' => $daftarSelisih->max(),
            'min_selisih' => $daftarSelisih->min(),
            'nomor_terlama' => $daftarSelisih->isNotEmpty() ? $daftarSelisih->sortDesc()->keys()->first() + 1 : null,
            'nomor_tercepat' => $daftarSelisih->isNotEmpty() ? $daftarSelisih->sort()->keys()->first() + 1 : null,
            // Jeda antara jawaban terakhir dan sesi ditutup
            'sisa_akhir' => ($waktuTerakhir && $sesi->selesai_at)
                ? max(0, $sesi->selesai_at->getTimestamp() - $waktuTerakhir)
                : null,
        ];

        // ---- Linimasa: mulai, jawaban, pelanggaran, selesai ----
        $linimasa = collect([[
            'waktu' => $sesi->mulai_at,
            'tipe' => 'mulai',
            'teks' => 'Ujian dimulai',
            'dihitung' => null,
        ]]);

        foreach ($baris as $i => $b) {
            if ($b['waktu']) {
                $linimasa->push([
                    'waktu' => $b['waktu'],
                    'tipe' => 'jawab',
                    'teks' => 'Soal No. '.($i + 1).' dijawab'.($b['ragu'] ? ' (ragu-ragu)' : ''),
                    'dihitung' => null,
                ]);
            }
        }

        foreach ($log as $l) {
            $linimasa->push([
                'waktu' => $l->created_at,
                'tipe' => 'pelanggaran',
                'teks' => (LogPelanggaran::LABEL[$l->jenis] ?? $l->jenis).($l->keterangan ? ' - '.$l->keterangan : ''),
                'dihitung' => (bool) $l->dihitung,
            ]);
        }

        if ($sesi->selesai_at) {
            $linimasa->push([
                'waktu' => $sesi->selesai_at,
                'tipe' => 'selesai',
                'teks' => 'Ujian selesai',
                'dihitung' => null,
            ]);
        }

        $linimasa = $linimasa->sortBy(fn ($e) => $e['waktu']->getTimestamp())->values();

        return view('guru.hasil.detail', [
            'ujian' => $ujian,
            'sesi' => $sesi,
            'baris' => $baris,
            'ringkasan' => $ringkasan,
            'linimasa' => $linimasa,
            'durasiTotal' => $durasiTotal,
            'tipeLabel' => Soal::TIPE_LABEL,
            'log' => $log,
            'labelLog' => LogPelanggaran::LABEL,
        ]);
    }

    public function tampilNilai(Ujian $ujian): RedirectResponse
    {
        $this->milik($ujian);

        $ujian->update(['tampil_nilai' => ! $ujian->tampil_nilai]);

        return back()->with('status', $ujian->tampil_nilai
            ? 'Nilai sekarang ditampilkan kepada siswa.'
            : 'Nilai disembunyikan dari siswa.');
    }

    public function ekspor(Ujian $ujian): StreamedResponse
    {
        $this->milik($ujian);
        $ujian->load(['mapel', 'kelas']);

        $this->rapikan($ujian);

        $sesi = SesiUjian::where('ujian_id', $ujian->id)->get()->keyBy('user_id');

        $siswa = $this->daftarSiswa($ujian, $sesi->keys());

        // Cegah teks yang diawali = + - @ dibaca Excel sebagai rumus
        $aman = fn ($v) => is_string($v) && $v !== '' && in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true)
            ? "'".$v
            : $v;

        // Excel berbahasa Indonesia memakai koma sebagai pemisah desimal
        $angka = fn ($v) => $v === null ? '' : str_replace('.', ',', (string) $v);

        $namaFile = \Illuminate\Support\Str::slug($ujian->judul ?: 'ujian').'-hasil.csv';

        return response()->streamDownload(function () use ($siswa, $sesi, $aman, $angka) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8

            fputcsv($out, ['No', 'NIS', 'Nama', 'Kelas', 'Status', 'Mulai', 'Selesai', 'Durasi (menit)', 'Skor', 'Skor Maksimal', 'Nilai'], ';');

            $no = 0;
            foreach ($siswa as $s) {
                $x = $sesi->get($s->id);
                $selesai = $x && $x->status === 'selesai';

                $durasiMenit = ($x && $x->selesai_at)
                    ? round(max(0, $x->selesai_at->getTimestamp() - $x->mulai_at->getTimestamp()) / 60, 1)
                    : null;

                fputcsv($out, [
                    ++$no,
                    $aman($s->username),
                    $aman($s->name),
                    $aman($s->kelas?->nama ?? '-'),
                    ! $x ? 'Belum mulai' : ($selesai ? 'Selesai' : 'Mengerjakan'),
                    $x?->mulai_at->format('d/m/Y H:i') ?? '',
                    $x?->selesai_at?->format('d/m/Y H:i') ?? '',
                    $angka($durasiMenit),
                    $selesai ? $x->skor : '',
                    $selesai ? $x->skor_maks : '',
                    $selesai ? $angka($x->nilai) : '',
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function milik(Ujian $ujian): void
    {
        abort_unless((int) $ujian->guru_id === (int) auth()->id(), 403);
    }

    /**
     * Peserta ujian untuk rekap hasil: siswa di kelas yang dipilih, siswa yang dipilih per orang,
     * dan siapa pun yang sudah punya sesi. Siswa nonaktif tetap ikut agar rekap lengkap.
     */
    private function daftarSiswa(Ujian $ujian, $idSesi)
    {
        $pesertaIds = $ujian->pesertaQuery(false)->pluck('users.id');

        return User::with('kelas')
            ->where('role', User::ROLE_SISWA)
            ->where(fn ($q) => $q
                ->whereIn('id', $pesertaIds)
                ->orWhereIn('id', $idSesi))
            ->orderBy('kelas_id')
            ->orderBy('name')
            ->get();
    }

    /** Tutup sesi yang waktunya habis dan nilai sesi selesai yang belum dinilai */
    private function rapikan(Ujian $ujian): void
    {
        SesiUjian::with('ujian')->where('ujian_id', $ujian->id)->get()->each(function (SesiUjian $s) {
            $s->periksaKedaluwarsa();

            if ($s->status === 'selesai' && $s->nilai === null) {
                Penilai::nilai($s);
            }
        });
    }

    private function teksJawaban(Soal $s, mixed $j): string
    {
        if ($j === null) {
            return '(tidak dijawab)';
        }
        if ($s->tipe === 'pg') {
            return (string) $j;
        }
        if ($s->tipe === 'pg_kompleks') {
            return implode(', ', (array) $j);
        }

        return collect((array) $j)
            ->map(fn ($v, $k) => $k.': '.($v ? 'Benar' : 'Salah'))
            ->implode('; ');
    }

    private function teksKunci(Soal $s): string
    {
        if ($s->tipe === 'benar_salah') {
            return $s->opsi->map(fn ($o) => $o->kode.': '.($o->is_benar ? 'Benar' : 'Salah'))->implode('; ');
        }

        return $s->opsi->where('is_benar', true)->pluck('kode')->implode(', ');
    }
}