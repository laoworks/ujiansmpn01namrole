<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan IPA Kelas VII - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 197507072009042002; 3 peserta; 13:20-14:30.
 */
class SusulanKelas7IpaSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan IPA Kelas VII - Sesi 5 (5 Des 2026)';
    protected string $guru = '197507072009042002';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0137889509', // SULTAN HAFIZ AQIL (VII-B)
        '3144382139', // MUHAMMAD RIJAL SOUWAKIL (VII-C)
        '3134754124', // GEBYLA TRESIA SOLISSA (VII-E)
    ];
}
