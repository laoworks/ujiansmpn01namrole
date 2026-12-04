<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PKN Kelas IX - Sesi 6 (5 Des 2026)
 * Soal dari akun guru 199111112023212052; 6 peserta; 14:40-15:50.
 */
class SusulanKelas9PknSesi6Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PKN Kelas IX - Sesi 6 (5 Des 2026)';
    protected string $guru = '199111112023212052';
    protected int $durasi = 60;
    protected string $mulai = '14:40';
    protected string $selesai = '15:50';

    protected array $nisn = [
        '3128864117', // AISYA TITAWAEL (IX-B)
        '0124424398', // Alhafiz Booy (IX-D)
        '0125492663', // MIFDZAN HAIRUM TAKIMPO (IX-D)
        '0125425663', // Muhammad ikram layn (IX-D)
        '3129353633', // Marchelo Jhofred Izaac (IX-E)
        '0114611842', // TASRIK DEZKY SYAHPUTRA (IX-F)
    ];
}
