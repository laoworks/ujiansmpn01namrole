<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPS Kelas VII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 198410122011012019; 2 peserta; 07:30-08:40.
 */
class SusulanKelas7IpsSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPS Kelas VII - Sesi 1 (5 Des 2026)';
    protected string $guru = '198410122011012019';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '0137057901', // OKTA WIRA YUDAH SOLEMAN (VII-C)
        '3134754124', // GEBYLA TRESIA SOLISSA (VII-E)
    ];
}
