<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPA Kelas VIII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 198406232010012033; 2 peserta; 07:30-08:40.
 */
class SusulanKelas8IpaSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPA Kelas VIII - Sesi 1 (5 Des 2026)';
    protected string $guru = '198406232010012033';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '3137374370', // ANGGELINA NATASIA NURLATU (VIII-E)
        '0136767104', // Sujayanti (VIII-E)
    ];
}
