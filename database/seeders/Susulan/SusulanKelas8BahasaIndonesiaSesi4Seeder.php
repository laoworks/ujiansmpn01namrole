<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Indonesia Kelas VIII - Sesi 4 (5 Des 2026)
 * Soal dari akun guru 199406212023212045; 12 peserta; 11:40-12:50.
 */
class SusulanKelas8BahasaIndonesiaSesi4Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Indonesia Kelas VIII - Sesi 4 (5 Des 2026)';
    protected string $guru = '199406212023212045';
    protected int $durasi = 60;
    protected string $mulai = '11:40';
    protected string $selesai = '12:50';

    protected array $nisn = [
        '0133063162', // AUREL LINESYA SOLISSA (VIII-B)
        '3135372593', // HAMDANI MALAWAT (VIII-C)
        '0132972909', // ARDIN TITAWAEL (VIII-E)
        '0128317492', // Novalbry yesua solissa (VIII-E)
        '0128256047', // BARKAT SALIU (VIII-F)
        '3139958216', // FARHAN AL HASAN MAHU (VIII-F)
        '0131532345', // FARID LAHU KADATUA (VIII-F)
        '3137285105', // M. FAJAR LOLATU (VIII-F)
        '3138182966', // MUHAMMAD IQBAL (VIII-F)
        '3111451164', // Muhammad Zulfikar Loilatu (VIII-F)
        '0133256073', // RIVANO LATBUAL (VIII-F)
        '0126149446', // SEDEK WALLY (VIII-F)
    ];
}
