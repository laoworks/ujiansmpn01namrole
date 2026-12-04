<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Informatika Kelas IX - Sesi 6 (5 Des 2026)
 * Soal dari akun guru 2754778679230032; 2 peserta; 14:40-15:50.
 */
class SusulanKelas9InformatikaSesi6Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Informatika Kelas IX - Sesi 6 (5 Des 2026)';
    protected string $guru = '2754778679230032';
    protected int $durasi = 50;
    protected string $mulai = '14:40';
    protected string $selesai = '15:50';

    protected array $nisn = [
        '0123420959', // Sahmit Karamoy (IX-D)
        '3127592755', // Arjan Sigmarlatu (IX-F)
    ];
}
