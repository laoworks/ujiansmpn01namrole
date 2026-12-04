<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PAK Kelas VII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 1984070720150420011; 7 peserta; 07:30-08:40.
 */
class SusulanKelas7PakSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PAK Kelas VII - Sesi 1 (5 Des 2026)';
    protected string $guru = '1984070720150420011';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '0147086658', // CALISTA AUDREY BILORO (VII-A)
        '3132696876', // Gina tasane (VII-C)
        '3123108255', // KARMAN TASANE (VII-C)
        '0128827528', // APRILIA NURLATU (VII-E)
        '0145448605', // VINA PRICILLIA TASANE (VII-E)
        '0137482375', // RIFDHA LABATALA (VII-F)
        '3140460515', // VERENSYA HUKUNALA (VII-F)
    ];
}
