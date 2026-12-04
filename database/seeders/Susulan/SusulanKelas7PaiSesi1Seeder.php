<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Pendidikan Agama Islam Kelas VII - Sesi 1 (5 Des 2026)
 * Soal dari akun guru 198203142010012025; 8 peserta; 07:30-08:40.
 */
class SusulanKelas7PaiSesi1Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Pendidikan Agama Islam Kelas VII - Sesi 1 (5 Des 2026)';
    protected string $guru = '198203142010012025';
    protected int $durasi = 60;
    protected string $mulai = '07:30';
    protected string $selesai = '08:40';

    protected array $nisn = [
        '3149169400', // RAFFA ALGHIFARI DJALUDIN SANAKY (VII-A)
        '3132696876', // Gina tasane (VII-C)
        '3123108255', // KARMAN TASANE (VII-C)
        '0147542744', // MUHAMMAD IDRIS BIN HASAN (VII-C)
        '3144382139', // MUHAMMAD RIJAL SOUWAKIL (VII-C)
        '0128827528', // APRILIA NURLATU (VII-E)
        '0137482375', // RIFDHA LABATALA (VII-F)
        '3146267634', // ZULFADHLI BANSA PUTRA TOMAGOLA (VII-F)
    ];
}
