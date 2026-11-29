<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : IPA | Kelas VIII | SMP Negeri 01 Namrole
 *
 * Komposisi: 15 PG, 5 PG kompleks, 5 benar/salah (kunci diambil dari bagian bawah file soal).
 *
 * Guru  : Marlina Yunita Leatomu, S.Pd., Gr. (NIP 198406232010012033)
 *
 * GAMBAR: seeder ini TIDAK mengisi gambar. Soal yang membutuhkan gambar diberi tanda "// GAMBAR":
 *   -> PG no. 3 (gambar sel otot: 1 otot polos, 2 otot lurik, 3 otot jantung, 4 struktur otot rangka).
 *      Gambar sumbernya ada di file ipa8-no3-gambar-otot-1.png dan ipa8-no3-gambar-otot-2.jpeg.
 *      Unggah manual lewat menu edit soal di aplikasi.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=IpaVIIISoalSeeder
 */
class IpaVIIISoalSeeder extends Seeder
{
    /** Guru: Marlina Yunita Leatomu, S.Pd., Gr. (NIP 198406232010012033). */
    private const USERNAME_GURU = '198406232010012033';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "IPA" (id 4).
        $this->simpan('IPA', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);

        $this->command->warn('Ingat: unggah gambar manual untuk PG no. 3 (sel otot jantung).');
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
            // 1 (A)  // ? Pilihan jawaban tidak memuat kata "Sel" saja ("Pengertian Sel", "Spesialisasi Sel", ...); kunci guru: A.
            $this->pg('Unit struktural dan fungsional dasar kehidupan adalah ....',
                ['Pengertian Sel', 'Spesialisasi Sel', 'Membran Sel', 'Inti Sel'], 'A'),
            // 2 (C)
            $this->pg('Pernyataan yang benar mengenai membran sel adalah ....',
                ['Membran sel tidak memiliki peran dalam transportasi zat', 'Membran sel bersifat kaku dan tidak fleksibel', 'Membran sel memiliki struktur mosaik', 'Membran sel hanya terdiri dari lipid'], 'C'),
            // 3 (C)  // GAMBAR: sel otot (1 otot polos, 2 otot lurik, 3 otot jantung, 4 struktur otot rangka)
            $this->pg('Gambar di atas yang merupakan sel otot jantung adalah pada nomor ....',
                ['1', '2', '3', '4'], 'C',
                'Perhatikan gambar sel otot berikut!'),
            // 4 (A)
            $this->pg('Perbedaan utama antara sel prokariotik dan sel eukariotik adalah ....',
                ['Eukariotik memiliki organel terbungkus membran sedangkan prokariotik tidak', 'Prokariotik memiliki DNA yang melingkar, sedangkan eukariotik tidak', 'Prokariotik memiliki nukleus, sedangkan eukariotik tidak', 'Eukariotik lebih kecil dibandingkan prokariotik'], 'A'),
            // 5 (C)
            $this->pg('Jenis sel yang telah mengalami spesialisasi dalam tubuh manusia dan berfungsi untuk menghantarkan impuls listrik ke seluruh tubuh, memungkinkan otak untuk berkomunikasi dengan bagian tubuh lainnya adalah ....',
                ['Sel darah merah', 'Sel epitel', 'Sel saraf', 'Sel otot'], 'C'),
            // 6 (B)
            $this->pg('Zat yang dikonsumsi oleh makhluk hidup untuk memperoleh energi, nutrisi, dan bahan-bahan penting lainnya yang diperlukan untuk kelangsungan hidup adalah ....',
                ['Metabolisme', 'Makanan', 'Tumbuhan', 'Mineral'], 'B'),
            // 7 (A)
            $this->pg('Seorang produsen makanan menggunakan zat aditif untuk meningkatkan kualitas dan daya tarik produknya. Agar makanan tetap aman dikonsumsi dan tidak membahayakan kesehatan, hal yang harus diperhatikan dalam penggunaan zat aditif adalah ....',
                ['Jenis dan batas penggunaan yang diizinkan', 'Jumlah sebanyak-banyaknya', 'Harga makanan yang murah', 'Warna yang paling menarik'], 'A'),
            // 8 (B)
            $this->pg('Bagian sistem pencernaan manusia yang berfungsi sebagai tempat penyerapan air dan garam dari sisa-sisa makanan yang tidak dicerna adalah ....',
                ['Usus halus', 'Usus besar', 'Kerongkongan', 'Lambung'], 'B'),
            // 9 (D)
            $this->pg('Pernyataan berikut yang tidak termasuk fungsi darah adalah ....',
                ['Darah sebagai penghalang masuknya kuman penyakit', 'Darah sebagai pembunuh kuman penyakit', 'Darah sebagai penjaga suhu tubuh', 'Darah sebagai tempat fotosintesis'], 'D'),
            // 10 (B)
            $this->pg('Urutan organ pernapasan yang benar dari luar ke dalam adalah ....',
                ['Hidung → Kerongkongan → Paru-paru', 'Hidung → Tenggorokan → Paru-paru', 'Mulut → Kerongkongan → Paru-paru', 'Mulut → Tenggorokan → Paru-paru'], 'B'),
            // 11 (B)
            $this->pg('Upaya yang dilakukan untuk memindahkan suatu benda/beban pada jarak tertentu adalah ....',
                ['Kecepatan', 'Usaha', 'Energi', 'Gaya'], 'B'),
            // 12 (C)  W = 40 x 8 = 320 J
            $this->pg('Seorang anak memindahkan benda yang beratnya 40 N sejauh 8 meter dari posisi awal. Usaha yang dilakukan anak tersebut adalah ....',
                ['32.200 J', '3.200 J', '320 J', '32 J'], 'C'),
            // 13 (C)
            $this->pg('Energi yang dimiliki oleh sebuah benda yang sedang bergerak adalah ....',
                ['Energi potensial', 'Energi mekanik', 'Energi kinetik', 'Energi kimia'], 'C'),
            // 14 (C)
            $this->pg('Manusia memanfaatkan berbagai peralatan listrik untuk membantu melakukan aktivitas sehari-hari. Beberapa peralatan tersebut bekerja dengan mengubah energi listrik menjadi energi kinetik (energi gerak). Pasangan alat yang mengalami perubahan energi listrik menjadi energi kinetik adalah ....',
                ['Dinamo sepeda dan setrika listrik', 'Dinamo sepeda dan motor listrik', 'Kipas angin dan mesin cuci', 'Televisi dan motor listrik'], 'C'),
            // 15 (A)
            $this->pg('Persamaan tentang energi mekanik yang benar adalah ....',
                ['Em = (m × g × h) + (1/2 × m × v²)', 'Em = m × g × h', 'Em = 1/2 × m × v²', 'Em = v × g × h'], 'A'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 16 (A, C)
            $this->kompleks(
                'Sel merupakan unit terkecil penyusun tubuh makhluk hidup yang memiliki fungsi untuk menjalankan proses kehidupan. Sel memiliki beberapa bagian utama, yaitu membran sel, sitoplasma, dan inti sel (nukleus). Membran sel berfungsi mengatur keluar masuknya zat. Sitoplasma merupakan tempat berlangsungnya berbagai reaksi kimia dalam sel, sedangkan inti sel berfungsi mengatur seluruh kegiatan sel. Pada sel tumbuhan terdapat dinding sel dan kloroplas yang tidak dimiliki oleh sel hewan.',
                'Berdasarkan stimulus di atas, pilihlah dua pernyataan yang benar!',
                ['Sel merupakan unit terkecil penyusun tubuh makhluk hidup yang memiliki fungsi untuk menjalankan proses kehidupan', 'Membran sel berfungsi sebagai tempat utama penghasil energi melalui fotosintesis', 'Inti sel berfungsi mengatur seluruh aktivitas yang berlangsung di dalam sel', 'Sel hewan memiliki dinding sel dan kloroplas seperti halnya sel tumbuhan'],
                ['A', 'C']
            ),
            // 17 (A, B)
            $this->kompleks(
                'Tubuh manusia dapat bergerak karena adanya kerja sama antara tulang, sendi, dan otot. Ketiganya membentuk sistem gerak yang membantu manusia melakukan berbagai aktivitas.',
                'Pilihlah dua pernyataan yang benar berdasarkan stimulus tersebut!',
                ['Tulang berfungsi sebagai alat gerak pasif', 'Otot berfungsi sebagai alat gerak aktif', 'Sendi tidak memiliki peran dalam pergerakan tubuh', 'Otot bekerja tanpa berhubungan dengan tulang'],
                ['A', 'B']
            ),
            // 18 (A, C)
            $this->kompleks(
                'Manusia membutuhkan makanan sebagai sumber energi dan bahan pembangun tubuh. Makanan yang masuk ke dalam tubuh akan mengalami proses pencernaan agar zat gizinya dapat diserap.',
                'Berdasarkan stimulus di atas, pilihlah dua pernyataan yang benar!',
                ['Mulut merupakan tempat terjadinya pencernaan mekanis dan kimiawi', 'Kerongkongan menghasilkan enzim untuk mencerna protein', 'Lambung menghasilkan asam klorida yang membantu proses pencernaan', 'Usus besar merupakan tempat utama penyerapan sari-sari makanan'],
                ['A', 'C']
            ),
            // 19 (B, C)  // ? Opsi B di dokumen tertulis "250 N"; satuan usaha adalah Joule, jadi saya tulis "250 J" agar kunci B dan C valid.
            $this->kompleks(
                'Dani mendorong sebuah lemari dengan gaya 50 N sehingga lemari berpindah sejauh 5 meter. Gaya yang diberikan searah dengan perpindahan lemari. Dalam IPA, usaha terjadi apabila gaya menyebabkan benda mengalami perpindahan.',
                'Berdasarkan stimulus di atas, pilihlah dua pernyataan yang benar!',
                ['Usaha tidak dipengaruhi oleh perpindahan benda', 'Besar usaha yang dilakukan Dani adalah 250 J', 'Usaha merupakan hasil perkalian antara gaya dan perpindahan', 'Satuan usaha dalam SI adalah Newton'],
                ['B', 'C']
            ),
            // 20 (B, C)
            $this->kompleks(
                'Pesawat sederhana merupakan alat yang digunakan untuk mempermudah pekerjaan manusia. Contohnya adalah gunting, gerobak dorong, katrol, dan bidang miring. Berdasarkan letak titik tumpu, beban, dan kuasa, tuas dibedakan menjadi tiga jenis.',
                'Berdasarkan stimulus di atas, pilihlah dua pernyataan yang benar!',
                ['Tuas jenis ketiga memiliki titik tumpu di antara beban dan kuasa', 'Gerobak dorong termasuk tuas jenis kedua', 'Gunting termasuk tuas jenis pertama', 'Pinset termasuk tuas jenis pertama'],
                ['B', 'C']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 21 : B, S, B
            $this->bs(
                'Setiap makhluk hidup tersusun atas satu sel atau lebih. Di dalam sel terdapat beberapa bagian yang memiliki fungsi yang berbeda, seperti membran sel, sitoplasma, dan inti sel (nukleus).',
                [
                    ['Sel merupakan unit terkecil penyusun tubuh makhluk hidup.', true],
                    ['Semua makhluk hidup tersusun atas banyak sel.', false],
                    ['Sitoplasma merupakan tempat berlangsungnya berbagai aktivitas kimia sel.', true],
                ]
            ),
            // 22 : B, B, S   // ? Kunci guru tertulis B, S, B; dari isi pernyataan, jawaban yang benar B, B, S (pembelahan sel membantu pertumbuhan = Benar; sel tidak butuh energi = Salah).
            $this->bs(
                'Mitosis merupakan proses pembelahan sel yang menghasilkan dua sel anak dengan jumlah kromosom yang sama seperti sel induknya. Pembelahan mitosis berperan dalam pertumbuhan dan perkembangan jaringan tubuh. Tahapan mitosis terdiri atas profase, metafase, anafase, dan telofase.',
                [
                    ['Mitosis menghasilkan dua sel anak yang secara genetik umumnya identik dengan sel induk.', true],
                    ['Pembelahan sel membantu pertumbuhan makhluk hidup.', true],
                    ['Sel tidak membutuhkan energi untuk melakukan aktivitasnya.', false],
                ]
            ),
            // 23 : B, B, S
            $this->bs(
                'Sistem pernapasan berfungsi mengambil oksigen dari udara dan mengeluarkan karbon dioksida dari tubuh.',
                [
                    ['Paru-paru merupakan organ utama dalam sistem pernapasan.', true],
                    ['Hidung berfungsi menyaring udara yang masuk.', true],
                    ['Kerongkongan merupakan saluran utama masuknya udara menuju paru-paru.', false],
                ]
            ),
            // 24 : B, S, B
            $this->bs(
                'Dalam kehidupan sehari-hari banyak makanan dan minuman yang mengandung zat aditif. Zat aditif adalah bahan yang ditambahkan ke dalam makanan atau minuman untuk memperbaiki rasa, warna, aroma, tekstur, dan memperpanjang masa penyimpanan.',
                [
                    ['Kunyit dapat digunakan sebagai pewarna alami makanan.', true],
                    ['Formalin merupakan bahan pengawet makanan yang aman dikonsumsi.', false],
                    ['Zat aditif adalah bahan yang ditambahkan ke dalam makanan dan minuman untuk tujuan tertentu.', true],
                ]
            ),
            // 25 : B, B, S
            $this->bs(
                'Dalam kehidupan sehari-hari, manusia memanfaatkan berbagai bentuk energi. Lampu menggunakan energi listrik untuk menghasilkan cahaya, sedangkan mobil menggunakan energi kimia dari bahan bakar untuk menghasilkan gerak.',
                [
                    ['Energi kimia pada bahan bakar dapat berubah menjadi energi gerak.', true],
                    ['Lampu mengubah energi listrik menjadi energi cahaya.', true],
                    ['Energi hanya memiliki satu bentuk dan tidak dapat berubah bentuk.', false],
                ]
            ),
        ];
    }
}