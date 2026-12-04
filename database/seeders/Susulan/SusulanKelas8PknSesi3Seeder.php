<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PKN Kelas VIII - Sesi 3 (5 Des 2026)
 * Soal dari akun guru 1991111120232120522; 1 peserta; 10:20-11:30.
 */
class SusulanKelas8PknSesi3Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PKN Kelas VIII - Sesi 3 (5 Des 2026)';
    protected string $guru = '1991111120232120522';
    protected int $durasi = 60;
    protected string $mulai = '10:20';
    protected string $selesai = '11:30';

    protected array $nisn = [
        '0131532345', // FARID LAHU KADATUA (VIII-F)
    ];
}
