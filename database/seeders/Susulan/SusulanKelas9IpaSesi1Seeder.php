<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPA Kelas IX - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 198611102011011014; 3 peserta; 07:30-08:40.
 */
class SusulanKelas9IpaSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPA Kelas IX - Sesi 1 (5 Des 2026)';
    protected string $guru = '198611102011011014';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '3127792098', // Karsini Buton (IX-C)
        '0115882206', // NUR AQIFA (IX-D)
        '0121471690', // RISDIANA JERNIA BAHTA (IX-D)
    ];
}
