<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Matematika | Kelas VII | SMP Negeri 01 Namrole
 * Guru  : Ningsi Luter, S.Pd., Gr. (users.id = 26, NIP 199112312019032007)
 *
 * Komposisi soal: 15 PG, 5 PG kompleks, 5 benar/salah (sesuai file kunci guru).
 * Semua kunci jawaban sudah dihitung ulang dan dicocokkan dengan file kunci guru.
 *
 * GAMBAR: seeder ini TIDAK mengisi gambar. Soal yang membutuhkan gambar diberi tanda "// GAMBAR".
 *   -> PG no. 9 (segitiga). Gambarnya ada di file matematika7-no9-segitiga.png; unggah manual
 *      lewat menu edit soal di aplikasi.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=MatematikaVIISoalSeeder
 */
class MatematikaVIISoalSeeder extends Seeder
{
    private const USERNAME_GURU = '199112312019032007';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "Matematika" (id 3).
        $this->simpan('Matematika', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);
    }

    /* ------------------------------------------------------------------ */
    /* Fungsi bantu (simpan ke database dan pembuat soal)                  */
    /* ------------------------------------------------------------------ */

    /**
     * Menyimpan daftar soal untuk satu mapel dan satu guru.
     * Aman dijalankan ulang: soal dengan pertanyaan + stimulus yang sama dilewati.
     */
    private function simpan(string $namaMapel, array $daftarSoal, ?string $usernameGuru = null): void
    {
        $mapel = DB::table('mapel')->where('nama', $namaMapel)->first();

        $guru = DB::table('users')
            ->where('role', 'guru')
            ->where('is_active', true)
            ->when($usernameGuru, fn ($q) => $q->where('username', $usernameGuru))
            ->first();

        if (! $mapel || ! $guru) {
            $this->command->error("Mapel '{$namaMapel}' atau user guru ({$usernameGuru}) belum ada / tidak aktif.");
            return;
        }

        $baru = 0;

        DB::transaction(function () use ($mapel, $guru, $daftarSoal, &$baru) {
            foreach ($daftarSoal as $s) {
                $sudahAda = DB::table('soal')
                    ->where('mapel_id', $mapel->id)
                    ->where('guru_id', $guru->id)
                    ->where('pertanyaan', $s['pertanyaan'])
                    ->where('stimulus', $s['stimulus'] ?? null)
                    ->exists();
                if ($sudahAda) {
                    continue;
                }

                $soalId = DB::table('soal')->insertGetId([
                    'mapel_id'   => $mapel->id,
                    'guru_id'    => $guru->id,
                    'tipe'       => $s['tipe'],
                    'stimulus'   => $s['stimulus'] ?? null,
                    'pertanyaan' => $s['pertanyaan'],
                    'gambar'     => $s['gambar'] ?? null,
                    'poin'       => $s['poin'] ?? 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($s['opsi'] as [$kode, $teks, $benar]) {
                    DB::table('opsi_jawaban')->insert([
                        'soal_id'    => $soalId,
                        'kode'       => $kode,
                        'teks'       => $teks,
                        'is_benar'   => $benar,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $baru++;
            }
        });

        $this->command->info("Soal {$namaMapel}: {$baru} soal baru disimpan dari " . count($daftarSoal) . " soal.");
    }

    /** PG: 4 opsi (A-D), $kunci = huruf jawaban benar. */
    private function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $kode = chr(65 + $i); // A, B, C, D
            $hasil[] = [$kode, $teks, $kode === $kunci];
        }

        return [
            'tipe'       => 'pg',
            'stimulus'   => $stimulus,
            'pertanyaan' => $pertanyaan,
            'opsi'       => $hasil,
        ];
    }

    /** PG kompleks: $kunci = array huruf jawaban benar, mis. ['A', 'C']. */
    private function kompleks(string $stimulus, string $pertanyaan, array $opsi, array $kunci): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $kode = chr(65 + $i);
            $hasil[] = [$kode, $teks, in_array($kode, $kunci, true)];
        }

        return [
            'tipe'       => 'pg_kompleks',
            'poin'       => 2,
            'stimulus'   => $stimulus,
            'pertanyaan' => $pertanyaan,
            'opsi'       => $hasil,
        ];
    }

    /** Benar/Salah: $pernyataan = [[teks, true|false], ...]. Kode opsi P1, P2, P3. */
    private function bs(string $stimulus, array $pernyataan, ?string $gambar = null): array
    {
        $hasil = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $hasil[] = ['P' . ($i + 1), $teks, $benar];
        }

        return [
            'tipe'       => 'benar_salah',
            'poin'       => 3,
            'gambar'     => $gambar,
            'stimulus'   => $stimulus,
            'pertanyaan' => 'Tentukan Benar atau Salah untuk setiap pernyataan.',
            'opsi'       => $hasil,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (15 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (D)  -15 + 27 - (-13) = 25
            $this->pg('Nilai t pada kalimat matematika -15 + 27 – (-13) = t adalah ....',
                ['-29', '-25', '1', '25'], 'D'),
            // 2 (C)  -19 + 30 - t = 6  ->  t = 5
            $this->pg('Nilai t pada kalimat matematika -19 + 30 – t = 6 adalah ....',
                ['-17', '-5', '5', '17'], 'C'),
            // 3 (A)  -75 + 3.800 - 1.200 + 450 = 2.975
            $this->pg('Ketinggian balon udara dari permukaan laut adalah ....',
                ['2.975 meter', '3.050 meter', '3.125 meter', '3.875 meter'], 'A',
                'Sebuah peluru kendali (rudal) ditembakkan dari sebuah kapal selam yang berada pada kedalaman 75 meter di bawah permukaan laut. Rudal kemudian melesat ke udara naik setinggi 3.800 meter, selanjutnya terbang menurun 1.200 meter, dan naik lagi setinggi 450 meter hingga mengenai sasaran berupa sebuah balon udara.'),
            // 4 (B)  2^10 x 4^4 : 8^5 = 2^3 = 8
            $this->pg('Hasil dari 2¹⁰ × 4⁴ : 8⁵ = ....',
                ['4', '8', '16', '32'], 'B'),
            // 5 (C)  5 x 2^10 + 3 x 2^10 = 8 x 2^10 = 2^13
            $this->pg('Hasil dari 5 × 2¹⁰ + 3 × 2¹⁰ = ....',
                ['2¹⁰', '2¹²', '2¹³', '2¹⁵'], 'C'),
            // 6 (D)  25 - (-15 + 4) = 36
            $this->pg('Selisih suhu awal dengan suhu air sekarang adalah ....',
                ['2°C', '12°C', '32°C', '36°C'], 'D',
                'Air dalam kemasan plastik bersuhu 25°C dimasukkan ke lemari es hingga suhunya menjadi -15°C. Beberapa saat kemudian, air yang telah membeku ini dikeluarkan dari lemari es sehingga suhunya naik 4°C.'),
            // 7 (B)  360 = 2^3 x 3^2 x 5
            $this->pg('Bentuk faktorisasi prima dari bilangan 360 adalah ....',
                ['2² × 3² × 5', '2³ × 3² × 5', '2³ × 3 × 5', '2⁴ × 3 × 5'], 'B'),
            // 8 (C)  faktor persekutuan 36 dan 48
            $this->pg('Himpunan faktor persekutuan dari bilangan 36 dan 48 adalah ....',
                ['{1, 2, 3, 4, 6, 8}', '{1, 2, 3, 4, 6, 9}', '{1, 2, 3, 4, 6, 12}', '{1, 2, 3, 6, 12, 18}'], 'C'),
            // 9 (B)  // GAMBAR: segitiga dengan 9 bagian kecil (6 diarsir, 3 tidak diarsir) -> 3/9 = 1/3
            $this->pg('Nilai pecahan yang ditunjukkan oleh daerah yang tidak diarsir adalah ....',
                ['1/4', '1/3', '1/2', '2/3'], 'B',
                'Perhatikan gambar berikut!'),
            // 10 (B)  2 1/3 + 1 1/2 x 2 2/5 = 5 14/15
            $this->pg('Hasil dari 2 1/3 + 1 1/2 × 2 2/5 = ....',
                ['5 1/15', '5 14/15', '6 1/15', '9 1/15'], 'B'),
            // 11 (A)  135% = 1,35 ; 1 2/5 = 1,4 ; 1,45 ; 7/4 = 1,75
            $this->pg('Urutan pecahan tersebut dari yang nilainya terkecil adalah ....',
                ['135% ; 1 2/5 ; 1,45 ; 7/4', '135% ; 1,45 ; 1 2/5 ; 7/4', '1 2/5 ; 135% ; 1,45 ; 7/4', '7/4 ; 1,45 ; 1 2/5 ; 135%'], 'A',
                'Diketahui kumpulan bilangan pecahan berikut:' . "\n" . '1 2/5 ; 135% ; 7/4 ; 1,45'),
            // 12 (C)  3,6 : 1 1/5 + 0,4 x 2 1/2 = 3 + 1 = 4
            $this->pg('Nilai dari 3,6 : 1 1/5 + 0,4 × 2 1/2 = ....',
                ['2', '3', '4', '5'], 'C'),
            // 13 (A)  (2/3 - 3/5) / (2/4 + 1/3) = 2/25
            $this->pg('Hasil dari bentuk (2/3 − 3/5) / (2/4 + 1/3) adalah ....',
                ['2/25', '3/25', '2/15', '3/15'], 'A'),
            // 14 (B)  144/216 = 2/3
            $this->pg('Bentuk paling sederhana dari pecahan 144/216 adalah ....',
                ['3/4', '2/3', '4/9', '3/8'], 'B'),
            // 15 (B)  1,208 < 1,28
            $this->pg('Perbandingan dua bilangan desimal berikut yang benar adalah ....',
                ['0,45 > 0,5', '1,208 < 1,28', '2,35 < 2,305', '0,09 > 0,1'], 'B'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 16 (B, D)  -8 + 25 - 11 = 6
            $this->kompleks(
                'Es lilin dalam kemasan plastik bersuhu 8°C di bawah titik beku (0°C) dan diletakkan di atas meja dengan suhu ruangan. Setelah beberapa saat, es lilin tersebut mencair hingga suhunya naik 25°C. Es lilin kemudian dimasukkan ke dalam lemari es selama beberapa menit hingga suhunya turun 11°C.',
                'Pilihlah 2 jawaban yang benar! Kalimat matematika yang sesuai dengan suhu es lilin tersebut adalah ....',
                ['-8 - 25 + 11 = -22', '-8 + 25 - 11 = 6', '8 + 25 - 11 = 22', '-8 + 25 + (-11) = 6'],
                ['B', 'D']
            ),
            // 17 (B, D)  KPK(8,10,15) = 120 menit = 2 jam; 09.20 + 2 jam = 11.20 (dan 13.20 pada kelipatan berikutnya)
            $this->kompleks(
                'Tiga buah lampu warna-warni memiliki waktu menyala yang berbeda-beda. Lampu merah menyala setiap 8 menit, lampu kuning setiap 10 menit, dan lampu hijau setiap 15 menit. Pada pukul 09.20 ketiga lampu menyala bersamaan.',
                'Pilihlah 2 jawaban yang benar! Ketiga lampu akan menyala bersama lagi pada pukul ....',
                ['10.40', '11.20', '12.20', '13.20'],
                ['B', 'D']
            ),
            // 18 (A, C)  FPB(48, 72, 96) = 24 ; tiap bingkisan: 2 dus, 3 botol, 4 bungkus
            $this->kompleks(
                'Dalam rangka kegiatan bakti sosial, panitia mengumpulkan donasi berupa 48 dus mi instan, 72 botol minyak goreng, dan 96 bungkus gula pasir. Semua barang tersebut akan dikemas ke dalam beberapa bingkisan dengan jumlah dan jenis yang sama banyak untuk dibagikan kepada warga sekitar.',
                'Berdasarkan ilustrasi tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Bingkisan terbanyak yang dapat dibuat oleh panitia adalah 24 bingkisan.',
                    'Setiap bingkisan berisi 3 dus mi instan dan 4 botol minyak goreng.',
                    'Banyak gula pasir dalam setiap bingkisan adalah 4 bungkus.',
                    'Selisih banyak mi instan dan gula pasir dalam setiap bingkisan adalah 3 buah.',
                ],
                ['A', 'C']
            ),
            // 19 (A, C)  // ? Opsi D (3 1/2 + 3/4 = 4 1/4) juga benar secara hitungan; kunci guru: A dan C.
            $this->kompleks(
                'Seorang penjahit memiliki pita sepanjang 3 1/2 meter. Ia menggunakan 1 1/4 meter pita untuk menghias baju, lalu membeli lagi pita sepanjang 3/4 meter di toko alat jahit.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Sisa pita penjahit setelah digunakan menghias baju adalah 2 1/4 meter.',
                    'Panjang pita yang dibeli di toko lebih panjang daripada pita yang digunakan menghias baju.',
                    'Panjang pita yang dimiliki penjahit sekarang adalah 3 meter.',
                    'Total panjang pita mula-mula dan pita yang baru dibeli adalah 4 1/4 meter.',
                ],
                ['A', 'C']
            ),
            // 20 (A, D)
            $this->kompleks(
                'Dayu membeli 1 1/4 kg apel dan 3/4 kg jeruk di pasar. Setelah sampai di rumah, ia menggunakan 1/2 kg apel untuk membuat jus bersama adiknya.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Jumlah apel yang masih tersisa setelah dibuat jus adalah 3/4 kg.',
                    'Berat jeruk yang dibeli Dayu lebih berat daripada berat apel mula-mula.',
                    'Jumlah seluruh buah yang dibeli Dayu di pasar mula-mula adalah 2 1/4 kg.',
                    'Total berat seluruh buah yang dimiliki Dayu sekarang adalah 1 1/2 kg.',
                ],
                ['A', 'D']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 1 : B, B, S   // ? Pernyataan 3: dari informasi soal, Merak pasti kalah dari Elang, tetapi hasil lawan Jalak tidak disebutkan; kunci guru: Salah.
            $this->bs(
                "Dalam menyambut HUT RI, warga Dusun Sukabola mengadakan turnamen sepak bola Piala Merdeka sebagai ajang untuk mempererat silaturahmi antarwarga. Tim pada turnamen tersebut dibagi menjadi 4 grup, dengan setiap grup terdiri atas 4 tim yang saling bertanding sekali. Aturan poin setiap pertandingan yaitu menang diberikan 3 poin, seri diberikan 1 poin, dan kalah diberikan 0 poin. Diketahui Grup A dalam turnamen tersebut terdiri atas tim Garuda, tim Merak, tim Elang, dan tim Jalak. Pada akhir fase grup, diperoleh hasil sebagai berikut:\n- Tim Garuda tidak pernah menang dan tidak pernah kalah (selalu seri).\n- Tim Elang menjadi satu-satunya tim yang meraih hasil menang, seri, dan kalah.\n- Tim Jalak tidak pernah kalah (meraih menang dan seri).\n\nTentukan apakah setiap pernyataan berikut Benar atau Salah berdasarkan informasi hasil turnamen Grup A di atas!",
                [
                    ['Total poin yang dikumpulkan oleh tim Garuda di akhir fase grup adalah 3 poin.', true],
                    ['Tim Jalak memperoleh poin akhir lebih banyak dibandingkan tim Elang.', true],
                    ['Tim Merak mengalami 1 kali kekalahan pada fase grup.', false],
                ]
            ),
            // 2 : B, B, S   (25 soal: benar +4, salah -2, kosong 0)
            $this->bs(
                "Seleksi OSN SMP Pancasila di Tingkat Provinsi\nSMP Pancasila melakukan tes seleksi untuk memilih wakil sekolah pada Olimpiade Sains Nasional (OSN) tingkat kota. Dari puluhan peserta, nantinya akan dipilih lima siswa terbaik sebagai wakil sekolah. Pada tes seleksi tersebut, diberikan 25 soal dengan ketentuan skor untuk jawaban benar mendapat skor 4, jawaban salah mendapat skor -2, dan tidak dijawab mendapat skor 0.\n\nTentukan apakah setiap pernyataan berikut Benar atau Salah berdasarkan informasi tes seleksi di atas!",
                [
                    ['Skor maksimal tertinggi yang mungkin diperoleh peserta jika menjawab seluruh soal dengan benar adalah 100.', true],
                    ['Jika seorang peserta menjawab 18 soal benar, 4 soal salah, dan sisanya tidak dijawab, maka total skor yang diperoleh adalah 64.', true],
                    ['Seorang peserta yang menjawab 15 soal benar dan 10 soal salah akan memperoleh skor akhir sebesar 45.', false],
                ]
            ),
            // 3 : B, S, B   (total semua = 1.300 watt)
            $this->bs(
                "Penggunaan Peralatan Rumah Tangga\nAlesa memiliki rumah baru untuk ditempati bersama kedua orang tuanya. Rumah baru Alesa memakai daya listrik berkapasitas 1.300 VA. Peralatan elektronik rumah tangga yang digunakan di rumah tersebut disajikan pada tabel berikut.\n1. Lampu ruang utama: 4 buah, daya 40 watt\n2. Lampu penerang: 8 buah, daya 25 watt\n3. Televisi: 1 buah, daya 75 watt\n4. Kulkas: 1 buah, daya 125 watt\n5. Mesin cuci: 1 buah, daya 240 watt\n6. Rice cooker: 1 buah, daya 300 watt\n7. Dispenser: 1 buah, daya 90 watt\n8. Setrika: 1 buah, daya 110 watt\n\nJika total daya listrik peralatan elektronik yang digunakan melebihi kapasitas daya listrik rumah, listrik di rumah tersebut akan padam. Berdasarkan ilustrasi penggunaan peralatan elektronik di rumah Alesa (dengan kapasitas daya listrik 1.300 VA atau setara 1.300 watt), tentukan Benar atau Salah untuk setiap pernyataan berikut!",
                [
                    ['Total daya listrik dari seluruh lampu ruang utama dan lampu penerang yang digunakan adalah 360 watt.', true],
                    ['Jika seluruh peralatan elektronik pada tabel dinyalakan secara bersamaan, selisih daya listrik yang digunakan terhadap kapasitas daya listrik rumah (1.300 watt) adalah -100 watt, sehingga listrik tidak akan padam.', false],
                    ['Jika kulkas (125 watt), rice cooker (300 watt), dan setrika (110 watt) dinyalakan bersamaan, lalu mesin cuci (240 watt) ikut dinyalakan, total daya listrik yang terpakai adalah 775 watt.', true],
                ]
            ),
            // 4 : B, B, S   (1/3 + 1/6 + 1/4 + 1/8 = 7/8 ; ditabung 1/8 = Rp600.000 ; total Rp4.800.000)
            $this->bs(
                "Keluarga Bu Susi membagi penghasilan bulanannya untuk beberapa keperluan: 1/3 bagian untuk cicilan rumah, 1/6 bagian untuk cicilan motor, 1/4 bagian untuk makan, dan 1/8 bagian untuk biaya sekolah. Sisanya sebesar Rp600.000,00 ditabung.\n\nTentukan apakah pernyataan berikut Benar atau Salah berdasarkan informasi pada teks!",
                [
                    ['Bagian penghasilan keluarga Bu Susi yang dialokasikan untuk ditabung adalah 1/8 bagian.', true],
                    ['Total penghasilan bulanan keluarga Bu Susi adalah Rp4.800.000,00.', true],
                    ['Biaya yang dikeluarkan keluarga Bu Susi untuk makan lebih besar daripada biaya untuk cicilan rumah.', false],
                ]
            ),
            // 5 : S, B, B   (Deni 1,25 < Aqila 1,375 < Ratih 1,6 < Naura 1 2/3)
            $this->bs(
                "Dalam sebuah kelas terdapat 4 siswa yang membawa papan bilangan rasional. Ratih membawa papan bertuliskan 1,6. Deni membawa papan bertuliskan 125%. Naura membawa papan bertuliskan 1 2/3. Aqila membawa papan bertuliskan 11/8.\n\nKeempat siswa diminta berbaris diawali dengan siswa yang membawa papan bilangan rasional terkecil. Berilah penilaian Benar atau Salah untuk setiap pernyataan berikut!",
                [
                    ['Siswa yang berada di urutan paling belakang adalah Ratih.', false],
                    ['Aqila berdiri tepat di depan Ratih.', true],
                    ['Deni berada pada urutan barisan paling depan.', true],
                ]
            ),
        ];
    }
}