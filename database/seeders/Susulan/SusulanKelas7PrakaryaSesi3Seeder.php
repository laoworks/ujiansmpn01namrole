<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Prakarya Kelas VII - Sesi 3 (5 Des 2026)
 * Soal dari akun guru 199512262023212018; 1 peserta; 10:20-11:30.
 */
class SusulanKelas7PrakaryaSesi3Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Prakarya Kelas VII - Sesi 3 (5 Des 2026)';
    protected string $guru = '199512262023212018';
    protected int $durasi = 50;
    protected string $mulai = '10:20';
    protected string $selesai = '11:30';

    protected array $nisn = [
        '0137147719', // MUTIA TOMIA (VII-D)
    ];
}
