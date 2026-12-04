<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PAK Kelas VIII - Sesi 6 (5 Des 2026)
 * Soal dari akun guru 198407072015042001; 11 peserta; 14:40-15:50.
 */
class SusulanKelas8PakSesi6Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PAK Kelas VIII - Sesi 6 (5 Des 2026)';
    protected string $guru = '198407072015042001';
    protected int $durasi = 60;
    protected string $mulai = '14:40';
    protected string $selesai = '15:50';

    protected array $nisn = [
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
