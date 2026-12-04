<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Prakarya Kelas IX - Sesi 4 (5 Des 2026)
 * Soal dari akun guru 198602082025212029; 2 peserta; 11:40-12:50.
 */
class SusulanKelas9PrakaryaSesi4Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Prakarya Kelas IX - Sesi 4 (5 Des 2026)';
    protected string $guru = '198602082025212029';
    protected int $durasi = 50;
    protected string $mulai = '11:40';
    protected string $selesai = '12:50';

    protected array $nisn = [
        '0123420959', // Sahmit Karamoy (IX-D)
        '3127592755', // Arjan Sigmarlatu (IX-F)
    ];
}
