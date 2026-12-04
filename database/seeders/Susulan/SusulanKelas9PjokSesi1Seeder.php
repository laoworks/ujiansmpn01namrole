<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PJOK Kelas IX - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 19940213202421202612; 1 peserta; 07:30-08:40.
 */
class SusulanKelas9PjokSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PJOK Kelas IX - Sesi 1 (5 Des 2026)';
    protected string $guru = '19940213202421202612';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '0124245404', // CELVINA NURFADILA KARATE (IX-D)
    ];
}
