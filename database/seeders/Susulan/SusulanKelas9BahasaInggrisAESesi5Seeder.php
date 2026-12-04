<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Inggris (A-E) Kelas IX - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 198310032022212004; 3 peserta; 13:20-14:30.
 */
class SusulanKelas9BahasaInggrisAESesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Inggris (A-E) Kelas IX - Sesi 5 (5 Des 2026)';
    protected string $guru = '198310032022212004';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0124245404', // CELVINA NURFADILA KARATE (IX-D)
        '3125922705', // HADIJA SIOMPU (IX-D)
        '0129203806', // JOSHUA YEHUDA NASKAY (IX-D)
    ];
}
