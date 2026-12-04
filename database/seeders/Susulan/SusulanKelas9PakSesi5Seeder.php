<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PAK Kelas IX - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 197409272008012012; 6 peserta; 13:20-14:30.
 */
class SusulanKelas9PakSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PAK Kelas IX - Sesi 5 (5 Des 2026)';
    protected string $guru = '197409272008012012';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0121929860', // ANGEL SHINE TASANE (IX-B)
        '3121439595', // M. Afgansyah Lesilawang (IX-B)
        '3120717670', // M. ROBY ARMANDAR (IX-B)
        '3129963482', // ABD MUTALIB LESILAWANG (IX-C)
        '0125425663', // Muhammad ikram layn (IX-D)
        '0123420959', // Sahmit Karamoy (IX-D)
    ];
}
