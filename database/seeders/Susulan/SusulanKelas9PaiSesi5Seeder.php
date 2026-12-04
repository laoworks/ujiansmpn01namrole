<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Pendidikan Agama Islam Kelas IX - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 197905072010012019; 9 peserta; 13:20-14:30.
 */
class SusulanKelas9PaiSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Pendidikan Agama Islam Kelas IX - Sesi 5 (5 Des 2026)';
    protected string $guru = '197905072010012019';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0112369630', // AJIS MARSIT PATTIASINA (IX-B)
        '0121929860', // ANGEL SHINE TASANE (IX-B)
        '3121439595', // M. Afgansyah Lesilawang (IX-B)
        '3120717670', // M. ROBY ARMANDAR (IX-B)
        '3129963482', // ABD MUTALIB LESILAWANG (IX-C)
        '3123067950', // MUHAMMAD OZIEL TITAWAEL (IX-C)
        '0125425663', // Muhammad ikram layn (IX-D)
        '0123420959', // Sahmit Karamoy (IX-D)
        '3125504307', // SIFNAH R. KASTURIAN (IX-E)
    ];
}
