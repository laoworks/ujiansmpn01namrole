<?php

namespace Database\Seeders\Susulan;

use Illuminate\Database\Seeder;

/**
 * Menjalankan semua seeder ujian susulan 5 Des 2026 sekaligus.
 * Tiap ujian juga bisa dijalankan sendiri:
 *   php artisan db:seed --class="Database\Seeders\Susulan\<NamaSeeder>"
 */
class UjianSusulanSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SusulanKelas7IpsSesi1Seeder::class,
            SusulanKelas7MatematikaSesi1Seeder::class,
            SusulanKelas7PaiSesi1Seeder::class,
            SusulanKelas7PakSesi1Seeder::class,
            SusulanKelas8IpaSesi1Seeder::class,
            SusulanKelas8IpsSesi1Seeder::class,
            SusulanKelas9IpaSesi1Seeder::class,
            SusulanKelas9PjokSesi1Seeder::class,
            SusulanKelas8BahasaInggrisSesi2Seeder::class,
            SusulanKelas8MatematikaSesi2Seeder::class,
            SusulanKelas7BahasaInggrisSesi3Seeder::class,
            SusulanKelas7PrakaryaSesi3Seeder::class,
            SusulanKelas8InformatikaSesi3Seeder::class,
            SusulanKelas8PknSesi3Seeder::class,
            SusulanKelas9BahasaIndonesiaSesi3Seeder::class,
            SusulanKelas7BahasaIndonesiaSesi4Seeder::class,
            SusulanKelas7PjokSesi4Seeder::class,
            SusulanKelas8BahasaIndonesiaSesi4Seeder::class,
            SusulanKelas8PrakaryaSesi4Seeder::class,
            SusulanKelas9MatematikaSesi4Seeder::class,
            SusulanKelas9PrakaryaSesi4Seeder::class,
            SusulanKelas7IpaSesi5Seeder::class,
            SusulanKelas7InformatikaSesi5Seeder::class,
            SusulanKelas7PknSesi5Seeder::class,
            SusulanKelas8PjokSesi5Seeder::class,
            SusulanKelas9BahasaInggrisAESesi5Seeder::class,
            SusulanKelas9BahasaInggrisFSesi5Seeder::class,
            SusulanKelas9IpsSesi5Seeder::class,
            SusulanKelas9PaiSesi5Seeder::class,
            SusulanKelas9PakSesi5Seeder::class,
            SusulanKelas8PaiSesi6Seeder::class,
            SusulanKelas8PakSesi6Seeder::class,
            SusulanKelas9InformatikaSesi6Seeder::class,
            SusulanKelas9PknSesi6Seeder::class,
        ]);
    }
}
