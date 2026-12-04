<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Inggris (F) Kelas IX - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 199806062025212126; 1 peserta; 13:20-14:30.
 */
class SusulanKelas9BahasaInggrisFSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Inggris (F) Kelas IX - Sesi 5 (5 Des 2026)';
    protected string $guru = '199806062025212126';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0123430596', // PRISILYA TASANE (IX-F)
    ];
}
