<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Matematika Kelas VIII - Sesi 2 (5 Des 2026)
 * Soal dari akun guru 198405022011012018; 1 peserta; 08:50-10:00.
 */
class SusulanKelas8MatematikaSesi2Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Matematika Kelas VIII - Sesi 2 (5 Des 2026)';
    protected string $guru = '198405022011012018';
    protected int $durasi = 60;
    protected string $mulai = '08:50';
    protected string $selesai = '10:00';

    protected array $nisn = [
        '0131532345', // FARID LAHU KADATUA (VIII-F)
    ];
}
