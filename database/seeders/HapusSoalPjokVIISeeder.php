<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use ReflectionClass;
use RuntimeException;

/**
 * Menghapus soal PJOK KELAS VII yang sudah ada di database, SIAPA PUN pemiliknya (guru_id mana pun).
 *
 * Soal dicocokkan lewat mapel_id + pertanyaan + stimulus dengan isi PjokVIISoalSeeder,
 * jadi soal kelas VIII dan soal lain TIDAK ikut terhapus. Opsi jawabannya (opsi_jawaban) ikut dihapus.
 *
 * Cek dulu tanpa menghapus (dry-run):
 *     DRY=1 php artisan db:seed --class=HapusSoalPjokVIISeeder --force
 * Hapus sungguhan:
 *     php artisan db:seed --class=HapusSoalPjokVIISeeder --force
 */
class HapusSoalPjokVIISeeder extends Seeder
{
    private const MAPEL = 'PJOK';

    public function run(): void
    {
        $dryRun = (bool) env('DRY', false);

        $mapelId = DB::table('mapel')->where('nama', self::MAPEL)->value('id');
        if (! $mapelId) {
            throw new RuntimeException('Mapel ' . self::MAPEL . ' tidak ditemukan.');
        }

        // Ambil daftar soal kelas VII dari PjokVIISoalSeeder (method-nya private, jadi lewat reflection).
        $ref = new ReflectionClass(PjokVIISoalSeeder::class);
        $seeder = $ref->newInstanceWithoutConstructor();
        $daftar = [];
        foreach (['soalPg', 'soalPgKompleks', 'soalBenarSalah'] as $nama) {
            $m = $ref->getMethod($nama);
            $m->setAccessible(true);
            $daftar = array_merge($daftar, $m->invoke($seeder));
        }

        $ids = [];
        foreach ($daftar as $soal) {
            $q = DB::table('soal')
                ->where('mapel_id', $mapelId)
                ->where('pertanyaan', $soal['pertanyaan']);

            $soal['stimulus'] === null
                ? $q->whereNull('stimulus')
                : $q->where('stimulus', $soal['stimulus']);

            foreach ($q->get(['id', 'guru_id']) as $row) {
                $ids[$row->id] = $row->guru_id;
            }
        }
        $perGuru = array_count_values($ids);
        $ids = array_keys($ids);

        $this->command->info('Soal kelas VII di seeder : ' . count($daftar));
        $this->command->info('Cocok di database        : ' . count($ids));
        foreach ($perGuru as $guruId => $jml) {
            $this->command->info("  - guru_id {$guruId} : {$jml} soal");
        }

        if ($ids === []) {
            $this->command->warn('Tidak ada soal kelas VII yang cocok di database.');
            return;
        }

        if ($dryRun) {
            $this->command->warn('DRY-RUN: tidak ada yang dihapus. Jalankan tanpa DRY=1 untuk menghapus.');
            return;
        }

        $opsi = DB::table('opsi_jawaban')->whereIn('soal_id', $ids)->delete();
        $soal = DB::table('soal')->whereIn('id', $ids)->delete();

        $this->command->info("Selesai: {$soal} soal dan {$opsi} opsi dihapus.");
    }
}