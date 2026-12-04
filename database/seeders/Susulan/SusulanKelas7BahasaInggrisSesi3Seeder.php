<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Bahasa Inggris Kelas VII - Sesi 3 (5 Des 2026)
 * Soal dari akun guru 199407252019032004; 3 peserta; 10:20-11:30.
 */
class SusulanKelas7BahasaInggrisSesi3Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Bahasa Inggris Kelas VII - Sesi 3 (5 Des 2026)';
    protected string $guru = '199407252019032004';
    protected int $durasi = 60;
    protected string $mulai = '10:20';
    protected string $selesai = '11:30';

    protected array $nisn = [
        '0137889509', // SULTAN HAFIZ AQIL (VII-B)
        '3144382139', // MUHAMMAD RIJAL SOUWAKIL (VII-C)
        '3134754124', // GEBYLA TRESIA SOLISSA (VII-E)
    ];
}
