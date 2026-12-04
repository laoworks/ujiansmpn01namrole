<?php

namespace Database\Seeders\Susulan;

/**
 * Susulan Pendidikan Agama Islam Kelas VIII - Sesi 6 (5 Des 2026)
 * Soal dari akun guru 1982031420100120251; 19 peserta; 14:40-15:50.
 */
class SusulanKelas8PaiSesi6Seeder extends SusulanSeeder
{
    protected string $judul = 'Susulan Pendidikan Agama Islam Kelas VIII - Sesi 6 (5 Des 2026)';
    protected string $guru = '1982031420100120251';
    protected int $durasi = 60;
    protected string $mulai = '14:40';
    protected string $selesai = '15:50';

    protected array $nisn = [
        '3136645837', // NAZWA NOVYANTI MONY (VIII-A)
        '3131685184', // APRILIA CAHYANI FAJRIN (VIII-C)
        '3135372593', // HAMDANI MALAWAT (VIII-C)
        '3134852804', // LATIPANA WAEL (VIII-C)
        '3128013803', // MEISYA PUTRI (VIII-C)
        '3128909797', // AMMAN RAZAK NASIR MAMULATY (VIII-D)
        '0134969584', // MUHAMAD ISMED LOILATU (VIII-D)
        '0132972909', // ARDIN TITAWAEL (VIII-E)
        '0121278356', // LA NAZRIL ILHAM (VIII-E)
        '0128317492', // Novalbry yesua solissa (VIII-E)
        '3123282078', // ABDUL HIBAN PELLU (VIII-F)
        '0128256047', // BARKAT SALIU (VIII-F)
        '3139958216', // FARHAN AL HASAN MAHU (VIII-F)
        '0131532345', // FARID LAHU KADATUA (VIII-F)
        '3137285105', // M. FAJAR LOLATU (VIII-F)
        '3138182966', // MUHAMMAD IQBAL (VIII-F)
        '3111451164', // Muhammad Zulfikar Loilatu (VIII-F)
        '0133256073', // RIVANO LATBUAL (VIII-F)
        '0126149446', // SEDEK WALLY (VIII-F)
    ];
}
