<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Indonesia Kelas IX - Sesi 3 (5 Des 2026)
 * Soal dari akun guru 197809202023212010; 7 peserta; 10:20-11:30.
 */
class SusulanKelas9BahasaIndonesiaSesi3Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Indonesia Kelas IX - Sesi 3 (5 Des 2026)';
    protected string $guru = '197809202023212010';
    protected int $durasi = 60;
    protected string $mulai = '10:20';
    protected string $selesai = '11:30';

    protected array $nisn = [
        '3120717670', // M. ROBY ARMANDAR (IX-B)
        '3129963482', // ABD MUTALIB LESILAWANG (IX-C)
        '3126670710', // FERGO QHYGND SELEKY (IX-C)
        '0125425663', // Muhammad ikram layn (IX-D)
        '3133438143', // IMA FADILA SOLISSA (IX-F)
        '0118670681', // Jhendri Axelo Leskona (IX-F)
        '0125421792', // OKYAN TASANE (IX-F)
    ];
}
