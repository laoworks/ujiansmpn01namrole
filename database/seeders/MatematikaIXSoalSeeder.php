<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Matematika | Kelas IX | SMP Negeri 01 Namrole
 *
 * Komposisi: 15 PG, 5 PG kompleks, 5 benar/salah.
 * Sumber : FORMAT_SOAL_MATEMATIKA_KELAS_9_GANJIL_2026_2027.docx
 *
 * Guru  : NIP 198008212008042002
 *
 * KUNCI: file soal sumber TIDAK memuat kunci jawaban. Semua kunci di seeder ini dihitung
 * ulang dari isi soal. Soal yang kuncinya bermasalah diberi tanda "// ?" -> mohon dicek guru.
 *
 * GAMBAR: seeder ini TIDAK mengisi gambar. Soal yang membutuhkan gambar diberi tanda "// GAMBAR":
 *   -> PG no. 3  (prisma tegak segilima)
 *   -> PG no. 4  (limas alas persegi 12 cm x 12 cm, tinggi 10 cm; file: matematika9-no4-gambar-limas.png)
 *   -> PG no. 8  (jaring-jaring balok: p×t / l×t, p×l, l×t, p×l / p×t)
 *   -> PG no. 12 (kerucut r = 7, t = 24)
 *   -> PG no. 13 (tabung d = 8 cm, t = 10 cm)
 *   -> PG no. 15 (limas alas persegi 10 m, tinggi 12 m)
 *   Unggah manual lewat menu edit soal di aplikasi.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=MatematikaIXSoalSeeder
 */
class MatematikaIXSoalSeeder extends Seeder
{
    /** Guru: NIP 198008212008042002. */
    private const USERNAME_GURU = '198008212008042002';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` diasumsikan "Matematika". Sesuaikan jika berbeda.
        $this->simpan('Matematika', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);

        $this->command->warn('Ingat: unggah gambar manual untuk PG no. 3, 4, 8, 12, 13, dan 15.');
        $this->command->warn('Cek juga kunci PG kompleks no. 16, 17, dan 18 (lihat komentar "// ?").');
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
            // 1 (A)
            $this->pg('Manakah pernyataan yang paling tepat mengenai pengertian Sistem Persamaan Linear Dua Variabel (SPLDV)?',
                ['Dua buah persamaan linear yang masing-masing memiliki dua variabel berpangkat satu dan saling berkaitan sehingga memiliki himpunan penyelesaian yang sama.', 'Satu buah persamaan aljabar yang memiliki dua variabel berpangkat dua dengan satu konstanta tetap.', 'Kumpulan dua persamaan kuadrat yang memiliki dua variabel berbeda dan membentuk kurva parabola saat digambarkan.', 'Dua buah pertidaksamaan linear dua variabel yang dihubungkan oleh tanda ketidaksamaan kurang dari atau lebih dari.'], 'A'),
            // 2 (B)  koefisien y = -3, konstanta = 12
            $this->pg('Diketahui bentuk persamaan linear dua variabel 5x − 3y + 12 = 0. Secara berturut-turut, variabel, koefisien dari y, dan konstanta dari persamaan tersebut adalah ....',
                ['x dan y; 3; dan 12', 'x dan y; −3; dan 12', '5 dan −3; y; dan 12', 'x dan y; 5; dan −3'], 'B'),
            // 3 (A)  GAMBAR: prisma tegak segilima. 7 sisi, 15 rusuk, 10 titik sudut
            $this->pg('Perhatikan gambar prisma tegak segilima berikut ini. Banyaknya sisi, rusuk, dan titik sudut pada bangun ruang tersebut secara berturut-turut adalah ....',
                ['7 sisi, 15 rusuk, dan 10 titik sudut', '7 sisi, 10 rusuk, dan 15 titik sudut', '6 sisi, 15 rusuk, dan 10 titik sudut', '8 sisi, 15 rusuk, dan 12 titik sudut'], 'A'),
            // 4 (B)  GAMBAR: limas alas persegi 12 x 12 cm, tinggi 10 cm. V = 1/3 x 144 x 10 = 480
            $this->pg('Perhatikan gambar limas alas persegi berikut! Volume limas tersebut adalah ....',
                ['360 cm³', '480 cm³', '720 cm³', '1.440 cm³'], 'B'),
            // 5 (B)  x = 1 - y; 3 - 3y + 4y = 20 -> y = 17, x = -16
            $this->pg('Diketahui sistem persamaan linear dua variabel 3x + 4y = 20 dan x + y = 1. Nilai x yang dimaksud adalah ....',
                ['−20', '−16', '17', '20'], 'B'),
            // 6 (B)  a - 2 = 6(b - 2); a + 18 = 2(b + 18) -> b = 7, a = 32
            $this->pg('Dua tahun yang lalu seorang laki-laki usianya 6 kali usia anaknya. 18 tahun kemudian usianya menjadi dua kali usia anaknya. Usia laki-laki tersebut adalah .... tahun.',
                ['30', '32', '33', '35'], 'B'),
            // 7 (C)
            $this->pg('Di sebuah koperasi sekolah, harga 3 buku tulis dan 2 pulpen adalah Rp17.000,00. Sementara itu, harga 2 buku tulis dan 5 pulpen yang sama adalah Rp18.500,00. Jika b menyatakan harga satu buku tulis dan p menyatakan harga satu pulpen, model matematika SPLDV yang tepat adalah ....',
                ['3b + 2p = 17.000 dan 5b + 2p = 18.500', '2b + 3p = 17.000 dan 2b + 5p = 18.500', '3b + 2p = 17.000 dan 2b + 5p = 18.500', '3b − 2p = 17.000 dan 2b − 5p = 18.500'], 'C'),
            // 8 (A)  GAMBAR: jaring-jaring balok
            $this->pg('Perhatikan jaring-jaring balok pada gambar di atas. Jika jaring-jaring tersebut dilipat membentuk bangun ruang balok tertutup, luas permukaan balok dapat dijelaskan sebagai ....',
                ['Jumlah luas ketiga pasang sisi persegi panjang yang saling berhadapan dan kongruen, yaitu 2(p × l + p × t + l × t).', 'Hasil kali ketiga ukuran rusuk utama yang bertemu pada satu titik sudut, yaitu p × l × t.', 'Jumlah seluruh panjang rusuk pembentuk kerangka balok, yaitu 4(p + l + t).', 'Dua kali luas sisi alas ditambah keliling sisi tegak, yaitu 2(p × l) + (p + l + t).'], 'A',
                'Perhatikan jaring-jaring balok berikut!'),
            // 9 (A)  3(2y + 3) - 4y = 13 -> y = 2, x = 7
            $this->pg('Dengan menggunakan metode substitusi, himpunan penyelesaian dari sistem persamaan x = 2y + 3 dan 3x − 4y = 13 adalah ....',
                ['{(7, 2)}', '{(2, 7)}', '{(5, 1)}', '{(9, 3)}'], 'A'),
            // 10 (A)  x = 4, y = 3 -> x - y = 1
            $this->pg('Diketahui sistem persamaan 4x + 3y = 25 dan 2x − 3y = −1. Jika variabel y dieliminasi terlebih dahulu, nilai dari x − y adalah ....',
                ['1', '2', '3', '7'], 'A'),
            // 11 (B)  x = 4, y = 2 -> 2x + 3y = 14
            $this->pg('Selesaikan sistem persamaan 3x + 2y = 16 dan 2x − y = 6 menggunakan metode campuran (eliminasi dan substitusi). Nilai dari 2x + 3y adalah ....',
                ['12', '14', '16', '18'], 'B'),
            // 12 (C)  GAMBAR: kerucut r = 7, t = 24. s = 25. L = 22/7 x 7 x (7 + 25) = 704
            $this->pg('Sebuah kerucut memiliki jari-jari alas r = 7 cm dan tinggi t = 24 cm (gunakan π = 22/7). Luas seluruh permukaan kerucut tersebut adalah ....',
                ['550 cm²', '682 cm²', '704 cm²', '1.232 cm²'], 'C'),
            // 13 (A)  GAMBAR: tabung d = 8 cm, t = 10 cm. Selimut = 3,14 x 8 x 10 = 251,2
            $this->pg('Sebuah tabung memiliki diameter sebesar 8 cm dan tinggi 10 cm. Luas selimut tabung tersebut adalah .... cm²',
                ['251,2', '255,2', '301,1', '302'], 'A'),
            // 14 (B)  Luas alas = 24, keliling alas = 24. 48 + 24t = 288 -> t = 10, V = 240
            $this->pg('Sebuah prisma tegak memiliki alas berbentuk segitiga siku-siku dengan panjang sisi siku-siku 6 cm dan 8 cm. Jika luas seluruh permukaan prisma tersebut adalah 288 cm², analisislah tinggi dan volume prisma tersebut!',
                ['Tinggi prisma 8 cm dan volumenya 192 cm³.', 'Tinggi prisma 10 cm dan volumenya 240 cm³.', 'Tinggi prisma 12 cm dan volumenya 288 cm³.', 'Tinggi prisma 10 cm dan volumenya 480 cm³.'], 'B'),
            // 15 (B)  GAMBAR: limas alas 10 m, tinggi 12 m. ts = akar(12² + 5²) = 13; L = 4 x 1/2 x 10 x 13 = 260
            $this->pg('Sebuah tugu peringatan berbentuk limas tegak segiempat beraturan dengan panjang rusuk alas 10 m dan tinggi limas 12 m akan dicat seluruh sisi tegaknya. Seorang pekerja menghitung luas bidang yang dicat menggunakan rumus L = 4 × (1/2 × 10 × 12) = 240 m². Analisis ketepatan penggunaan rumus oleh pekerja tersebut adalah ....',
                ['Sudah tepat, karena tinggi segitiga sisi tegak sama dengan tinggi limas yaitu 12 m.', 'Keliru, karena tinggi segitiga sisi tegak (ts) harus dihitung dengan teorema Pythagoras sehingga diperoleh 13 m, dan luas yang dicat seharusnya 260 m².', 'Keliru, karena pekerja belum menambahkan luas alas persegi sebesar 100 m² sehingga totalnya harus 340 m².', 'Keliru, karena rumus luas sisi tegak limas seharusnya menggunakan 1/3 × keliling alas × tinggi limas.'], 'B'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 16  // ? Dari x − y = 3 dan 3x − 5y = 13 diperoleh x = 1, y = −2. Hanya opsi A yang benar
            //        (x + y = −1). Opsi C dan D salah karena x³ + y³ = 1 + (−8) = −7. Soal meminta dua jawaban,
            //        jadi kunci/opsi perlu diperbaiki guru. Sementara kunci: A.
            $this->kompleks(
                'Di sebuah kelas, jumlah pensil yang dimiliki Andi dan Budi berbeda. Diketahui selisih jumlah pensil Andi dan Budi adalah 3 buah, di mana pensil Andi lebih banyak. Ketika jumlah pensil Andi dikalikan 3 dan jumlah pensil Budi dikalikan 5, kemudian hasilnya dibandingkan, selisihnya menjadi 13 buah. Misalkan jumlah pensil Andi = x dan jumlah pensil Budi = y. Maka dapat dimodelkan dalam bentuk SPLDV: x − y = 3 dan 3x − 5y = 13.',
                'Berdasarkan stimulus di atas, pilihlah dua jawaban yang dianggap benar!',
                ['Nilai x + y = −1', 'Nilai x − y = −3', 'x³ + y³ = 4', 'x³ + y³ = −4'],
                ['A']
            ),
            // 17  // ? p + l = 15 dan p = l + 5 -> l = 5, p = 10, luas = 50. Opsi A, B, dan C semuanya benar
            //        (soal meminta dua jawaban). Perlu diperbaiki guru, mis. ubah luas pada opsi C.
            $this->kompleks(
                'Sebuah kelas akan membuat bingkai pajangan dari karton berbentuk persegi panjang. Diketahui keliling bingkai karton tersebut adalah 30 cm. Panjang bingkai 5 cm lebih besar dari lebarnya. Misalkan panjang = p dan lebar = l.',
                'Berdasarkan stimulus di atas, pilihlah dua jawaban yang dianggap benar!',
                ['Panjang persegi panjang adalah 10 cm', 'Lebar persegi panjang adalah 5 cm', 'Luas persegi panjang adalah 50 cm²', 'Panjang dan lebar tidak dapat ditentukan'],
                ['A', 'B', 'C']
            ),
            // 18  // ? Pernyataan 1, 2, dan 3 semuanya benar (rusuk 8 cm; luas 4x; volume 8x), hanya 4 yang salah.
            //        Soal meminta dua jawaban. Di dokumen, opsi hanya berupa angka 1-4; di sini angka diganti
            //        teks pernyataannya agar jelas.
            $this->kompleks(
                'Seorang siswa membuat sebuah model kubus dari kertas karton dengan panjang rusuk 4 cm. Untuk membuat model yang lebih besar, siswa tersebut memperbesar ukuran kubus dengan skala 2 : 1. Artinya, setiap ukuran linear dari kubus akan menjadi dua kali lebih besar dari ukuran semula. Berdasarkan proses pembesaran skala tersebut, perhatikan pernyataan-pernyataan berikut!',
                'Berdasarkan stimulus di atas, pilihlah dua jawaban yang dianggap benar!',
                ['Panjang rusuk kubus baru adalah 8 cm', 'Luas permukaan kubus baru menjadi 4 kali luas permukaan semula', 'Volume kubus baru menjadi 8 kali volume kubus semula', 'Volume kubus baru menjadi 4 kali volume kubus semula'],
                ['A', 'B', 'C']
            ),
            // 19 (A, B)  LP = 4 x 22/7 x 49 = 616; V = 4/3 x 22/7 x 343 = 1.437,33 (bukan 1.436)
            $this->kompleks(
                'Dalam rangka kegiatan pameran sekolah, siswa kelas IX membuat bola hias berbentuk bola dari bahan plastik. Bola hias tersebut memiliki jari-jari 7 cm. Setiap bola akan dilapisi kertas warna pada seluruh permukaannya. Untuk menghitung kebutuhan bahan, siswa harus mengetahui luas permukaan dan volume bola tersebut. Diketahui: jari-jari bola = 7 cm, diameter bola = 14 cm, π = 22/7.',
                'Berdasarkan stimulus di atas, pilihlah dua jawaban yang dianggap benar!',
                ['Diameter bola adalah 14 cm', 'Luas permukaan bola adalah 616 cm²', 'Volume bola adalah 1.436 cm³', 'Jari-jari bola adalah 14 cm'],
                ['A', 'B']
            ),
            // 20 (A, B)  V = 22/7 x 49 x 20 = 3.080; selimut = 2 x 22/7 x 7 x 20 = 880 (bukan 1.540)
            $this->kompleks(
                'Dalam kegiatan pembelajaran matematika, siswa kelas IX melakukan pengamatan terhadap sebuah kaleng minuman berbentuk tabung. Kaleng tersebut memiliki jari-jari alas 7 cm dan tinggi 20 cm. Kaleng tersebut akan digunakan untuk menghitung luas permukaan dan volume kemasan minuman. Siswa diminta menganalisis informasi yang diperoleh berdasarkan konsep bangun ruang tabung.',
                'Berdasarkan stimulus di atas, pilihlah dua jawaban yang dianggap benar!',
                ['Diameter alas tabung adalah 14 cm', 'Volume tabung adalah 3.080 cm³', 'Luas selimut tabung adalah 1.540 cm²', 'Tinggi tabung adalah 14 cm'],
                ['A', 'B']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 21 : B, S, B   (x = 13.000, y = 12.000)
            $this->bs(
                'Toko bahan kue Sari Rasa menjual dua paket promosi. Paket Hemat berisi 2 kg tepung terigu dan 1 kg gula pasir seharga Rp38.000,00. Paket Keluarga berisi 4 kg tepung terigu dan 3 kg gula pasir seharga Rp88.000,00. Misalkan x menyatakan harga 1 kg tepung terigu dan y menyatakan harga 1 kg gula pasir.',
                [
                    ['Permasalahan di atas dapat dimodelkan ke dalam SPLDV karena memuat dua persamaan linear dengan dua variabel berpangkat satu yang saling berkaitan: 2x + y = 38.000 dan 4x + 3y = 88.000.', true],
                    ['Jika seseorang membeli 2 kg tepung terigu dan 1 kg gula pasir sebanyak dua kali lipat, maka persamaan 4x + 2y = 76.000 merupakan persamaan baru yang tidak ekuivalen dengan Paket Hemat.', false],
                    ['Berdasarkan model SPLDV yang terbentuk, harga 1 kg tepung terigu adalah Rp13.000,00 dan harga 1 kg gula pasir adalah Rp12.000,00.', true],
                ]
            ),
            // 22 : B, B, S   (x = 4, y = 2)
            $this->bs(
                'Diberikan SPLDV: 5x + 2y = 24 dan 3x − 2y = 8. Andi menyelesaikan sistem ini dengan cara menjumlahkan kedua persamaan secara langsung untuk mengeliminasi y, kemudian mensubstitusikan nilai x ke salah satu persamaan. Sementara itu, Budi menggambar kedua garis pada kertas berpetak untuk mencari titik potongnya.',
                [
                    ['Langkah Andi menjumlahkan kedua persamaan sangat efisien karena koefisien variabel y pada kedua persamaan sudah berlawanan tanda dengan nilai mutlak sama (+2 dan −2).', true],
                    ['Himpunan penyelesaian yang diperoleh Andi melalui metode campuran tersebut adalah {(4, 2)}.', true],
                    ['Metode grafik yang dilakukan Budi akan menghasilkan himpunan penyelesaian yang berbeda dari hasil perhitungan aljabar Andi.', false],
                ]
            ),
            // 23 : B, B, S   (V kubus = 12³ = 1.728; V prisma = 1/2 x 12 x 16 x 18 = 1.728; prisma tidak memakai 1/3)
            $this->bs(
                'Sebuah perusahaan makanan memiliki dua prototipe kotak kemasan tertutup. Kotak P berbentuk kubus dengan panjang rusuk 12 cm. Kotak Q berbentuk prisma tegak segitiga siku-siku dengan panjang sisi siku-siku alas 12 cm dan 16 cm, serta tinggi prisma 18 cm.',
                [
                    ['Volume Kotak P dan Kotak Q bernilai sama persis, yaitu 1.728 cm³.', true],
                    ['Luas permukaan Kotak P adalah 864 cm² karena memiliki 6 sisi persegi kongruen berukuran 12 cm × 12 cm.', true],
                    ['Rumus volume Kotak Q dapat dihitung dengan 1/3 × luas alas segitiga × tinggi prisma karena bagian atasnya berbentuk segitiga.', false],
                ]
            ),
            // 24 : B, B, S   (V = 12 m³; sisi miring 2,5 m, atap 2 x 2,5 x 4 = 20 m²;
            //                 total = 2 x 3 + 20 + 3 x 4 = 38 m², bukan 32 m²)
            $this->bs(
                'Regu Pramuka membuat tenda berbentuk prisma segitiga sama kaki tertutup (termasuk alas tenda) dari bahan terpal kedap air. Bagian depan dan belakang tenda berbentuk segitiga dengan panjang alas 3 m dan tinggi segitiga 2 m. Panjang tenda ke belakang adalah 4 m.',
                [
                    ['Volume ruang udara di dalam tenda tersebut adalah 12 m³.', true],
                    ['Panjang sisi miring atap segitiga tenda adalah 2,5 m sehingga luas kedua bidang atap miringnya adalah 20 m².', true],
                    ['Total luas bahan terpal yang dibutuhkan untuk seluruh permukaan tenda tertutup adalah 32 m².', false],
                ]
            ),
            // 25 : B, B, S   (selimut = 2 x 22/7 x 7 x 14 = 616; V bola : V tabung = 2 : 3; sisa = 2.156 - 1.437,33 = 718,67)
            $this->bs(
                'Sebuah bola pejal berjari-jari r = 7 cm dimasukkan tepat ke dalam sebuah tabung tanpa tutup yang memiliki jari-jari alas sama dengan jari-jari bola dan tinggi tabung sama dengan diameter bola (t = 2r = 14 cm). Gunakan π = 22/7.',
                [
                    ['Luas permukaan bola pejal tersebut adalah 616 cm², yang nilainya sama persis dengan luas selimut tabung pembungkusnya.', true],
                    ['Perbandingan antara volume bola pejal dengan volume tabung tersebut adalah 2 : 3.', true],
                    ['Volume sisa ruang kosong di dalam tabung di luar bola adalah 1.437,33 cm³.', false],
                ]
            ),
        ];
    }
}