<?php

namespace Database\Seeders\Susulan;

use App\Models\Soal;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Dasar semua seeder ujian susulan 5 Des 2026.
 * Satu seeder = satu ujian (satu jenjang, satu akun guru, satu sesi).
 *
 * Aman dijalankan ulang: ujian dicari lewat guru + judul. Jika ujian itu sudah
 * bukan Draft (sudah diaktifkan/dikerjakan), seeder melewatinya dan tidak mengubah apa pun.
 */
abstract class SusulanSeeder extends Seeder
{
    /** Tanggal pelaksanaan susulan */
    protected const TANGGAL = '2026-12-05';

    /** Kolom di tabel users yang berisi NISN siswa */
    protected const KOLOM_NISN = 'username';

    /** Kolom di tabel users yang berisi NIP/ID akun guru */
    protected const KOLOM_GURU = 'username';

    protected string $judul = '';
    protected string $guru = '';
    protected int $durasi = 60;
    protected string $mulai = '';    // H:i
    protected string $selesai = '';  // H:i

    /** @var array<int, string> NISN peserta */
    protected array $nisn = [];

    public function run(): void
    {
        $guru = User::where(static::KOLOM_GURU, $this->guru)->first();
        if (! $guru) {
            $this->galat("Akun guru {$this->guru} tidak ditemukan. Dilewati: {$this->judul}");

            return;
        }

        // Mapel diambil dari soal milik akun guru ini (mapel yang paling banyak soalnya)
        $perMapel = Soal::where('guru_id', $guru->id)
            ->selectRaw('mapel_id, COUNT(*) AS jumlah')
            ->groupBy('mapel_id')
            ->orderByDesc('jumlah')
            ->get();

        if ($perMapel->isEmpty()) {
            $this->galat("Akun {$this->guru} ({$guru->name}) belum punya soal. Dilewati: {$this->judul}");

            return;
        }
        if ($perMapel->count() > 1) {
            $this->peringatan("Akun {$guru->name} punya soal dari {$perMapel->count()} mapel; dipakai mapel_id {$perMapel->first()->mapel_id}.");
        }

        $mapelId = $perMapel->first()->mapel_id;
        $soalIds = Soal::where('guru_id', $guru->id)
            ->where('mapel_id', $mapelId)
            ->orderBy('id')
            ->pluck('id')
            ->all();

        // Siswa dicari lewat NISN
        $nisn = array_values(array_unique(array_map('strval', $this->nisn)));
        $siswa = User::where('role', User::ROLE_SISWA)
            ->whereIn(static::KOLOM_NISN, $nisn)
            ->get();

        $ditemukan = $siswa->pluck(static::KOLOM_NISN)->map(fn ($v) => (string) $v)->all();
        $hilang = array_values(array_diff($nisn, $ditemukan));
        if ($hilang) {
            $this->peringatan('NISN tidak ditemukan di database ('.count($hilang).'): '.implode(', ', $hilang));
        }

        $nonaktif = $siswa->where('is_active', false);
        if ($nonaktif->isNotEmpty()) {
            $this->peringatan('Siswa nonaktif (tidak akan terhitung sebagai peserta): '
                .$nonaktif->pluck('name')->implode(', '));
        }

        $mulai = static::TANGGAL.' '.$this->mulai.':00';
        $selesai = static::TANGGAL.' '.$this->selesai.':00';

        $hasil = DB::transaction(function () use ($guru, $mapelId, $soalIds, $siswa, $mulai, $selesai) {
            $data = [
                'mapel_id' => $mapelId,
                'judul' => $this->judul,
                'durasi_menit' => $this->durasi,
                'mulai_at' => $mulai,
                'selesai_at' => $selesai,
                'acak_soal' => true,
            ];

            $ujian = Ujian::where('guru_id', $guru->id)->where('judul', $this->judul)->first();

            if ($ujian) {
                if ($ujian->status !== 'draft') {
                    return "dilewati (status {$ujian->status})";
                }
                $ujian->update($data);
            } else {
                $ujian = Ujian::create($data + ['guru_id' => $guru->id, 'status' => 'draft']);
            }

            $sync = [];
            foreach ($soalIds as $i => $id) {
                $sync[$id] = ['urutan' => $i + 1];
            }

            $ujian->soal()->sync($sync);
            $ujian->kelas()->sync([]);                       // peserta dipilih per siswa
            $ujian->siswa()->sync($siswa->pluck('id')->all());

            $ujian->jadwal()->delete();
            $ujian->jadwal()->create(['urutan' => 1, 'mulai_at' => $mulai, 'selesai_at' => $selesai]);

            return 'dibuat/diperbarui (Draft)';
        });

        $this->info(sprintf(
            '%s: %s | guru %s | %d soal | %d siswa',
            $this->judul,
            $hasil,
            $guru->name,
            count($soalIds),
            $siswa->count()
        ));
    }

    private function info(string $pesan): void
    {
        $this->command?->info($pesan);
    }

    private function peringatan(string $pesan): void
    {
        $this->command?->warn('  ! '.$pesan);
    }

    private function galat(string $pesan): void
    {
        $this->command?->error($pesan);
    }
}
