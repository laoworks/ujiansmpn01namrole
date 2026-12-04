<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Informatika Kelas VII - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 2163776677230203; 3 peserta; 13:20-14:30.
 */
class SusulanKelas7InformatikaSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Informatika Kelas VII - Sesi 5 (5 Des 2026)';
    protected string $guru = '2163776677230203';
    protected int $durasi = 30;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '3132405737', // RAHMAN ALIF SELLA (VII-A)
        '0137147719', // MUTIA TOMIA (VII-D)
        '0145162317', // PUTRI SALSABILA LALIHUN (VII-E)
    ];
}
