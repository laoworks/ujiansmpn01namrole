<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Matematika Kelas VII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 199112312019032007; 6 peserta; 07:30-08:40.
 */
class SusulanKelas7MatematikaSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Matematika Kelas VII - Sesi 1 (5 Des 2026)';
    protected string $guru = '199112312019032007';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '0137889509', // SULTAN HAFIZ AQIL (VII-B)
        '3149417901', // NUR SYIFAH (VII-C)
        '0139087330', // Nafisa (VII-C)
        '0135025004', // NAJMI SEKIA ZEEWAN (VII-E)
        '0131561072', // VAN CHRISS SALEKY (VII-E)
        '0148951395', // JEANET WILIA KAKISINA (VII-F)
    ];
}
