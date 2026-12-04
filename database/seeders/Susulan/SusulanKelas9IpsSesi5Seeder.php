<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPS Kelas IX - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 197006192005012008; 2 peserta; 13:20-14:30.
 */
class SusulanKelas9IpsSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPS Kelas IX - Sesi 5 (5 Des 2026)';
    protected string $guru = '197006192005012008';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0119303384', // JHON CHERRY AIPASSA (IX-B)
        '0122921380', // Virlovsya Thasya Noya (IX-B)
    ];
}
