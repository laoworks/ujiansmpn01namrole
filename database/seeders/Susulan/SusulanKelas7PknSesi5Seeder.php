<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PKN Kelas VII - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 1991111120232120521; 3 peserta; 13:20-14:30.
 */
class SusulanKelas7PknSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PKN Kelas VII - Sesi 5 (5 Des 2026)';
    protected string $guru = '1991111120232120521';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '0143591830', // MUH. FAZRYANSYAH (VII-A)
        '3134304191', // RHENALD JOSSE TASIDJAWA (VII-C)
        '3130294590', // SOFIA SOFIAN PANIGORO (VII-F)
    ];
}
