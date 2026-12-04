<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Informatika Kelas VIII - Sesi 3 (5 Des 2026)
 * Soal dari akun guru 199003232025211153; 14 peserta; 10:20-11:30.
 */
class SusulanKelas8InformatikaSesi3Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Informatika Kelas VIII - Sesi 3 (5 Des 2026)';
    protected string $guru = '199003232025211153';
    protected int $durasi = 50;
    protected string $mulai = '10:20';
    protected string $selesai = '11:30';

    protected array $nisn = [
        '3133124690', // ELLYSHEA RAMADHANI BOOY (VIII-A)
        '0139461839', // JUNITA SIGMARLATU (VIII-A)
        '0125014182', // AL BUKHARI (VIII-B)
        '3120930988', // ASIFA FLORES (VIII-B)
        '3133045575', // Faqih Khairi Rahman Fatah (VIII-B)
        '3120195215', // RAMADAN AL MADAN (VIII-B)
        '3127154060', // Rizky Ahmad Kelga (VIII-B)
        '0133365869', // ALFIAN YASIN (VIII-C)
        '0136260291', // DHANY RAFAEL MURSID (VIII-C)
        '3137374370', // ANGGELINA NATASIA NURLATU (VIII-E)
        '3140519294', // BIBINYA SALIU (VIII-E)
        '3138615306', // Syifa Azahra Booy (VIII-E)
        '3134104313', // Alfin (VIII-F)
        '3131383703', // Reyfan Solissa (VIII-F)
    ];
}
