<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Matematika Kelas IX - Sesi 4 (5 Des 2026)
 * Soal dari akun guru 198008212008042002; 4 peserta; 11:40-12:50.
 */
class SusulanKelas9MatematikaSesi4Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Matematika Kelas IX - Sesi 4 (5 Des 2026)';
    protected string $guru = '198008212008042002';
    protected int $durasi = 60;
    protected string $mulai = '11:40';
    protected string $selesai = '12:50';

    protected array $nisn = [
        '0124594208', // Milfira MufidahTuankotta (IX-A)
        '0123746479', // VILLIA AININDA PUTRI PURNAMA (IX-A)
        '3128864117', // AISYA TITAWAEL (IX-B)
        '0125425663', // Muhammad ikram layn (IX-D)
    ];
}
