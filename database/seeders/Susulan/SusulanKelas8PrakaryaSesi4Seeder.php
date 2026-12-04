<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Prakarya Kelas VIII - Sesi 4 (5 Des 2026)
 * Soal dari akun guru 198711242015042002; 2 peserta; 11:40-12:50.
 */
class SusulanKelas8PrakaryaSesi4Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Prakarya Kelas VIII - Sesi 4 (5 Des 2026)';
    protected string $guru = '198711242015042002';
    protected int $durasi = 50;
    protected string $mulai = '11:40';
    protected string $selesai = '12:50';

    protected array $nisn = [
        '3137374370', // ANGGELINA NATASIA NURLATU (VIII-E)
        '3140519294', // BIBINYA SALIU (VIII-E)
    ];
}
