<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Indonesia Kelas VII - Sesi 4 (5 Des 2026)
 * Soal dari akun guru 198611202011012027; 5 peserta; 11:40-12:50.
 */
class SusulanKelas7BahasaIndonesiaSesi4Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Indonesia Kelas VII - Sesi 4 (5 Des 2026)';
    protected string $guru = '198611202011012027';
    protected int $durasi = 60;
    protected string $mulai = '11:40';
    protected string $selesai = '12:50';

    protected array $nisn = [
        '0137889509', // SULTAN HAFIZ AQIL (VII-B)
        '3144121281', // FAZRAN SYAFI WARHANGAN (VII-C)
        '0128827528', // APRILIA NURLATU (VII-E)
        '0138611288', // KHALVIN IMANUEL SOLISSA (VII-F)
        '3138347235', // YOHANES NURLATU (VII-F)
    ];
}
