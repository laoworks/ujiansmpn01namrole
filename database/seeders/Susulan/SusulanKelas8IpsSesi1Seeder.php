<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPS Kelas VIII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 199006102025212188; 2 peserta; 07:30-08:40.
 */
class SusulanKelas8IpsSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPS Kelas VIII - Sesi 1 (5 Des 2026)';
    protected string $guru = '199006102025212188';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '0131532345', // FARID LAHU KADATUA (VIII-F)
        '0138511079', // TOFAN PATIEKOM (VIII-F)
    ];
}
