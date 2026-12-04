<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan PJOK Kelas VIII - Sesi 5 (5 Des 2026)
 * Soal dari akun guru 199402132024212026; 3 peserta; 13:20-14:30.
 */
class SusulanKelas8PjokSesi5Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan PJOK Kelas VIII - Sesi 5 (5 Des 2026)';
    protected string $guru = '199402132024212026';
    protected int $durasi = 60;
    protected string $mulai = '13:20';
    protected string $selesai = '14:30';

    protected array $nisn = [
        '3127154060', // Rizky Ahmad Kelga (VIII-B)
        '0131532345', // FARID LAHU KADATUA (VIII-F)
        '0138511079', // TOFAN PATIEKOM (VIII-F)
    ];
}
