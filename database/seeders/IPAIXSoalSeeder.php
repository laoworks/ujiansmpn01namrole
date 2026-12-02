<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

/**
 * Asesmen Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : IPA | Kelas IX (Fase D) | SMP Negeri 01 Namrole
 * Guru  : Yusdar La Abu, S.Pd
 *
 * Komposisi (25 soal, skor maksimum 100):
 *   A. Pilihan Ganda          no. 1-15  : 15 soal x 3 poin = 45
 *   B. Pilihan Ganda Kompleks no. 16-20 :  5 soal x 6 poin = 30
 *   C. Benar/Salah            no. 21-25 :  5 soal x 5 poin = 25
 *
 * SOAL BERGAMBAR (ditandai "GAMBAR" pada komentar di bawah): no. 1, 3, 5, 7, 9, 10, 14, 18.
 * Gambar diunggah manual. Ada dua cara:
 *   a) Taruh file di database/seeders/assets/ dengan nama dasar seperti di tiap soal
 *      (ekstensi bebas: .png / .jpg / .jpeg / .webp), lalu jalankan seeder; ATAU
 *   b) Jalankan seeder tanpa gambar, lalu unggah gambar lewat aplikasi pada soal terkait.
 * Seeder tetap berjalan bila gambar belum ada dan menampilkan daftar soal yang masih butuh gambar.
 *
 * SEBELUM DIJALANKAN:
 *  1. Pastikan NAMA_MAPEL sama persis dengan isi tabel `mapel`.
 *  2. Pastikan sudah menjalankan:  php artisan storage:link
 *
 * Jalankan: php artisan db:seed --class=IPAIXSoalSeeder
 */
class IPAIXSoalSeeder extends BaseSoalSeeder
{
    /** Username (NIP) guru Yusdar La Abu, S.Pd. */
    private const USERNAME_GURU = '198611102011011014';

    /** TODO: sesuaikan dengan kolom nama di tabel `mapel` (mis. "IPA" atau "Ilmu Pengetahuan Alam"). */
    private const NAMA_MAPEL = 'IPA';

    private const POIN_PG = 3;
    private const POIN_PGK = 6;
    private const POIN_BS = 5;

    /** Daftar gambar yang belum ditemukan di database/seeders/assets/. */
    private array $gambarKosong = [];

    public function run(): void
    {
        if (self::USERNAME_GURU === '') {
            $this->command->error('Isi dulu konstanta USERNAME_GURU dengan username guru.');
            return;
        }

        $this->simpan(self::NAMA_MAPEL, array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);

        if ($this->gambarKosong !== []) {
            $this->command->warn('Soal berikut masih membutuhkan gambar (unggah manual):');
            foreach ($this->gambarKosong as $info) {
                $this->command->warn('  - ' . $info);
            }
        }
    }

    /* ------------------------------------------------------------------ */
    /* Helper                                                             */
    /* ------------------------------------------------------------------ */

    /**
     * Mencari gambar di database/seeders/assets/{$namaDasar}.(png|jpg|jpeg|webp),
     * menyalinnya ke storage/app/public/soal, dan mengembalikan path relatifnya.
     * Jika belum ada, dicatat dan mengembalikan null (soal tetap disimpan tanpa gambar).
     */
    private function ambilGambar(string $namaDasar, string $keterangan): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $asal = __DIR__ . "/assets/{$namaDasar}.{$ext}";
            if (is_file($asal)) {
                $tujuan = "soal/{$namaDasar}.{$ext}";
                Storage::disk('public')->put($tujuan, file_get_contents($asal));

                return $tujuan;
            }
        }

        $this->gambarKosong[] = "{$keterangan} (nama dasar file: {$namaDasar})";

        return null;
    }

    /** PG: 4 opsi (A-D), $kunci = huruf jawaban benar. */
    private function buatPg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null, ?string $gambar = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $hasil[chr(65 + $i)] = $teks; // A, B, C, D
        }

        return [
            'tipe'       => 'pg',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => $pertanyaan,
            'poin'       => self::POIN_PG,
            'opsi'       => $hasil,
            'kunci'      => [$kunci],
        ];
    }

    /** PG kompleks: $kunci = array huruf jawaban benar, mis. ['A', 'D']. */
    private function buatKompleks(?string $stimulus, string $pertanyaan, array $opsi, array $kunci, ?string $gambar = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $hasil[chr(65 + $i)] = $teks;
        }

        return [
            'tipe'       => 'pg_kompleks',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => $pertanyaan,
            'poin'       => self::POIN_PGK,
            'opsi'       => $hasil,
            'kunci'      => $kunci,
        ];
    }

    /** Benar/Salah: $pernyataan = [[teks, true|false], ...]. Kode opsi P1, P2, P3. */
    private function buatBs(?string $stimulus, array $pernyataan, ?string $gambar = null): array
    {
        $hasil = [];
        $kunci = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $kode = 'P' . ($i + 1);
            $hasil[$kode] = $teks;
            if ($benar) {
                $kunci[] = $kode;
            }
        }

        return [
            'tipe'       => 'benar_salah',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => 'Tentukan benar atau salah setiap pernyataan berikut!',
            'poin'       => self::POIN_BS,
            'opsi'       => $hasil,
            'kunci'      => $kunci,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (15 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (C)  >>> GAMBAR: diagram organ reproduksi laki-laki (huruf P, Q, R, ...)
            $this->buatPg(
                'Organ yang ditunjukkan huruf Q berfungsi untuk ....',
                [
                    'menyimpan sperma sementara hingga sperma matang',
                    'menyalurkan sperma menuju uretra',
                    'menghasilkan sperma dan hormon testosteron',
                    'menghasilkan cairan yang menjadi nutrisi bagi sperma',
                ],
                'C',
                'Perhatikan gambar organ reproduksi laki-laki berikut!',
                $this->ambilGambar('ipa-01-reproduksi-laki-laki', 'IPA no. 1: diagram organ reproduksi laki-laki')
            ),
            // 2 (B)
            $this->buatPg(
                'Berdasarkan bacaan tersebut, pada tanggal berapa dan peristiwa apa yang terjadi pada tubuh Dina saat ovulasi?',
                [
                    '13 Oktober, folikel mulai berkembang di ovarium',
                    '16 Oktober, sel telur dilepaskan dari ovarium',
                    '20 Oktober, dinding rahim meluruh',
                    '31 Oktober, dinding rahim kembali meluruh dan haid berikutnya dimulai',
                ],
                'B',
                'Dina memiliki siklus menstruasi teratur selama 28 hari. Hari pertama haid pada bulan ini jatuh pada tanggal 3 Oktober. Pada siklus 28 hari, ovulasi terjadi pada hari ke-14 siklus.'
            ),
            // 3 (A)  >>> GAMBAR: diagram penampang bunga (bagian bernomor 1-... ; no. 3 = bakal buah, no. 4 = bakal biji)
            $this->buatPg(
                'Setelah terjadi pembuahan, bagian bernomor 3 dan 4 secara berurutan akan berkembang menjadi ....',
                ['buah dan biji', 'biji dan buah', 'kulit biji dan embrio', 'embrio dan endosperma'],
                'A',
                'Perhatikan diagram bunga berikut!',
                $this->ambilGambar('ipa-03-diagram-bunga', 'IPA no. 3: diagram penampang bunga bernomor')
            ),
            // 4 (D)
            $this->buatPg(
                'Kesimpulan yang paling tepat berdasarkan data percobaan tersebut adalah ....',
                [
                    'cahaya mutlak diperlukan biji kacang hijau untuk berkecambah',
                    'suhu rendah mempercepat perkecambahan asalkan air cukup',
                    'air tidak diperlukan jika biji berada di tempat terang',
                    'air dan suhu yang sesuai diperlukan untuk berkecambah, sedangkan cahaya bukan faktor penentu pada percobaan ini',
                ],
                'D',
                "Seorang siswa menanam biji kacang hijau pada empat gelas dengan perlakuan berbeda dan mengamati hasilnya pada hari ke-5 seperti pada tabel berikut!\n\n"
                . "Gelas | Cahaya | Air | Suhu | Hasil\n"
                . "P | Terang | Cukup | 28 °C | Berkecambah\n"
                . "Q | Gelap | Cukup | 28 °C | Berkecambah\n"
                . "R | Terang | Tanpa air | 28 °C | Tidak berkecambah\n"
                . "S | Terang | Cukup | 4 °C | Tidak berkecambah"
            ),
            // 5 (B)  >>> GAMBAR: Hydra (bertunas)
            $this->buatPg(
                'Hewan tersebut berkembang biak secara aseksual dengan cara ....',
                ['fragmentasi', 'tunas', 'partenogenesis', 'pembelahan biner'],
                'B',
                'Perhatikan gambar hewan berikut!',
                $this->ambilGambar('ipa-05-hydra', 'IPA no. 5: gambar Hydra')
            ),
            // 6 (C)
            $this->buatPg(
                'Kesimpulan yang tepat mengenai strategi reproduksi kedua hewan tersebut adalah ....',
                [
                    'kedua hewan sama-sama mengandalkan jumlah keturunan yang banyak agar spesies bertahan',
                    'penyu mengandalkan perawatan induk yang lama, sedangkan gajah mengandalkan jumlah anak yang banyak',
                    'penyu mengimbangi peluang hidup tukik yang rendah dengan jumlah telur yang banyak, sedangkan gajah dengan perawatan induk yang intensif',
                    'kedua hewan sama-sama mengandalkan perawatan induk karena peluang hidup keturunannya tinggi',
                ],
                'C',
                'Seekor penyu hijau betina dapat bertelur sekitar 100 butir sekali bertelur. Telur ditimbun di pasir dan ditinggalkan. Tukik harus berjuang sendiri menuju laut dan hanya sedikit yang mencapai dewasa. Sebaliknya, gajah betina biasanya melahirkan satu anak setelah kehamilan sekitar 22 bulan dan merawat anaknya selama bertahun-tahun.'
            ),
            // 7 (A)  >>> GAMBAR: skema sel -> inti sel -> kromosom -> DNA -> gen (berlabel P, Q, R, S)
            $this->buatPg(
                'Urutan struktur dari tingkat terbesar ke terkecil adalah ....',
                ['P - S - R - Q', 'P - R - S - Q', 'S - P - Q - R', 'Q - R - S - P'],
                'A',
                'Perhatikan skema berikut!',
                $this->ambilGambar('ipa-07-skema-sel-gen', 'IPA no. 7: skema inti sel, kromosom, DNA, gen (label P, Q, R, S)')
            ),
            // 8 (D)
            $this->buatPg(
                'Pernyataan yang tepat tentang tanaman tersebut adalah ....',
                [
                    'Bb adalah fenotipe dan bulat adalah genotipe',
                    'Bb adalah genotipe homozigot dominan dan bulat adalah fenotipe',
                    'Bb dan bulat sama-sama merupakan genotipe',
                    'Bb adalah genotipe heterozigot dan bulat adalah fenotipe',
                ],
                'D',
                'Pada tanaman ercis, bentuk biji bulat (B) dominan terhadap biji keriput (b). Seorang petani menemukan tanaman ercis berbiji bulat dengan susunan gen Bb.'
            ),
            // 9 (B)  >>> GAMBAR: Punnett square Uu x Uu
            $this->buatPg(
                'Berdasarkan diagram persilangan, jumlah tanaman berbunga putih yang diharapkan adalah ....',
                ['25 tanaman', '50 tanaman', '100 tanaman', '150 tanaman'],
                'B',
                'Pada ercis, bunga ungu (U) dominan terhadap bunga putih (u). Dua tanaman ercis berbunga ungu heterozigot disilangkan dan menghasilkan 200 tanaman.',
                $this->ambilGambar('ipa-09-punnett-monohibrid', 'IPA no. 9: diagram persilangan monohibrid Uu x Uu')
            ),
            // 10 (C)  >>> GAMBAR: Punnett square dihibrid BbKk x BbKk
            $this->buatPg(
                'Jumlah biji berfenotipe bulat hijau yang diharapkan adalah ....',
                ['20 biji', '40 biji', '60 biji', '180 biji'],
                'C',
                'Pada ercis, biji bulat (B) dominan terhadap keriput (b), dan warna kuning (K) dominan terhadap hijau (k). Tanaman berbiji bulat kuning heterozigot (BbKk) disilangkan dengan sesamanya dan menghasilkan 320 biji.',
                $this->ambilGambar('ipa-10-punnett-dihibrid', 'IPA no. 10: diagram persilangan dihibrid BbKk x BbKk')
            ),
            // 11 (D)
            $this->buatPg(
                'Genotipe marmut jantan berbulu hitam tersebut dan alasannya adalah ....',
                [
                    'BB, karena sebagian keturunannya berbulu hitam',
                    'bb, karena betina pasangannya berbulu cokelat',
                    'Bb, karena seluruh keturunannya berbulu hitam',
                    'Bb, karena sebagian keturunannya berbulu cokelat sehingga ia pasti membawa alel resesif b',
                ],
                'D',
                "Seorang peternak ingin mengetahui genotipe seekor marmut jantan berbulu hitam. Warna hitam (B) dominan terhadap cokelat (b). Marmut jantan tersebut disilangkan dengan marmut betina berbulu cokelat. Hasilnya:\n\n"
                . "Persilangan | Anak hitam | Anak cokelat\n"
                . "Jantan hitam x betina cokelat | 4 ekor | 4 ekor"
            ),
            // 12 (A)
            $this->buatPg(
                'Produk yang dihasilkan melalui bioteknologi modern ditunjukkan oleh kode ....',
                ['Q dan S', 'P dan Q', 'P dan R', 'R dan S'],
                'A',
                "Perhatikan tabel berikut ini!\n\n"
                . "Kode | Produk | Keterangan proses\n"
                . "P | Tempe | Kedelai difermentasi oleh jamur Rhizopus\n"
                . "Q | Insulin | Gen insulin manusia disisipkan ke bakteri\n"
                . "R | Yoghurt | Susu difermentasi oleh bakteri asam laktat\n"
                . "S | Padi tahan hama | Gen tahan hama disisipkan ke tanaman padi"
            ),
            // 13 (B)
            $this->buatPg(
                'Teknik yang digunakan dan keunggulannya adalah ....',
                [
                    'hibridisasi, menghasilkan tanaman dengan sifat gabungan dua induk',
                    'kultur jaringan, menghasilkan bibit seragam yang sama dengan induk dalam jumlah banyak',
                    'rekayasa genetika, menyisipkan gen asing untuk sifat baru',
                    'stek, menanam potongan batang langsung di tanah',
                ],
                'B',
                'Sebuah laboratorium ingin memperbanyak anggrek bulan unggul dalam jumlah besar dan waktu singkat dari sedikit jaringan induk. Potongan kecil jaringan induk (eksplan) ditanam pada media agar bernutrisi dalam wadah steril.'
            ),
            // 14 (C)  >>> GAMBAR: model atom Bohr (11 proton, 12 neutron, 11 elektron)
            $this->buatPg(
                'Berdasarkan model atom tersebut, nomor atom dan nomor massa atom adalah ....',
                [
                    'nomor atom 12, nomor massa 23',
                    'nomor atom 11, nomor massa 12',
                    'nomor atom 11, nomor massa 23',
                    'nomor atom 12, nomor massa 11',
                ],
                'C',
                'Perhatikan gambar model atom berikut ini!',
                $this->ambilGambar('ipa-14-model-atom', 'IPA no. 14: model atom Bohr (11 proton, 12 neutron)')
            ),
            // 15 (A)
            $this->buatPg(
                'Pasangan atom yang merupakan isotop, isobar, dan isoton secara berurutan adalah ....',
                [
                    'P dan Q; Q dan R; Q dan S',
                    'P dan R; Q dan R; P dan S',
                    'Q dan R; P dan Q; Q dan S',
                    'P dan Q; R dan S; P dan R',
                ],
                'A',
                "Disajikan tabel berikut ini!\n\n"
                . "Atom | Nomor atom | Nomor massa\n"
                . "P | 6 | 12\n"
                . "Q | 6 | 14\n"
                . "R | 7 | 14\n"
                . "S | 8 | 16"
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 16 (A, D)
            $this->buatKompleks(
                'Setelah ovulasi, sel telur yang bertemu sperma akan dibuahi dan membentuk zigot. Zigot membelah dan berkembang menjadi embrio yang menempel pada dinding rahim. Selama kehamilan, janin mendapat kebutuhan hidup dari ibu.',
                'Pilihlah dua pernyataan yang benar tentang kehamilan!',
                [
                    'Pembuahan sel telur oleh sperma terjadi di tuba falopi.',
                    'Embrio menempel dan tumbuh pada ovarium (implantasi).',
                    'Darah ibu dan darah janin bercampur langsung di plasenta.',
                    'Plasenta berfungsi sebagai tempat pertukaran oksigen, nutrisi, dan zat sisa antara ibu dan janin.',
                ],
                ['A', 'D']
            ),
            // 17 (A, C)
            $this->buatKompleks(
                "Perhatikan tabel berikut ini!\n\n"
                . "Hewan | Pembuahan | Perkembangan embrio\n"
                . "Ikan mas | Eksternal | Dalam telur di luar tubuh induk\n"
                . "Ayam | Internal | Dalam telur di luar tubuh induk\n"
                . "Kelinci | Internal | Dalam rahim, makanan dari induk melalui plasenta\n"
                . "Ikan Kerapu | Internal | Dalam telur di dalam tubuh induk, anak dilahirkan",
                'Pilihlah 2 pernyataan yang benar berdasarkan tabel!',
                [
                    'Ikan mas mengalami pembuahan eksternal dan termasuk ovipar.',
                    'Ayam termasuk ovovivipar karena pembuahannya internal.',
                    'Kelinci termasuk vivipar karena embrio berkembang di rahim.',
                    'Ikan Kerapu termasuk ovovivipar karena embrio berkembang dalam telur di dalam tubuh induk.',
                ],
                ['A', 'C']
            ),
            // 18 (B, C)  >>> GAMBAR: grafik hasil panen padi (varietas A, B, hasil persilangan = 6,2 ton/ha)
            $this->buatKompleks(
                'Varietas padi A tahan wereng tetapi hasil panennya rendah, sedangkan varietas B hasil panennya tinggi tetapi rentan wereng. Kedua varietas disilangkan dan keturunannya diuji. Hasil panen ditunjukkan pada grafik.',
                'Pilihlah dua pernyataan yang benar!',
                [
                    'Pemuliaan tanaman hanya memperhatikan fenotipe tanpa memerlukan pengetahuan tentang pewarisan sifat.',
                    'Persilangan varietas tahan wereng dengan varietas hasil tinggi dapat menghasilkan varietas unggul seperti pada grafik.',
                    'Uji silang pada hewan ternak dapat dipakai untuk menentukan genotipe individu berfenotipe dominan.',
                    'Pola pewarisan penyakit keturunan pada manusia tidak dapat dipelajari dengan prinsip Mendel.',
                ],
                ['B', 'C'],
                $this->ambilGambar('ipa-18-grafik-hasil-panen', 'IPA no. 18: grafik hasil panen padi (perbandingan varietas)')
            ),
            // 19 (A, C)
            $this->buatKompleks(
                'Fermentasi adalah proses penguraian bahan organik oleh mikroorganisme sehingga menghasilkan produk baru, misalnya tempe, yoghurt, nata de coco, dan roti.',
                'Pilihlah 2 jawaban yang benar tentang pasangan produk dan mikroorganisme yang benar!',
                [
                    'Tempe - Rhizopus oligosporus',
                    'Nata de coco - Saccharomyces cerevisiae',
                    'Yoghurt - Lactobacillus bulgaricus',
                    'Roti - Lactobacillus (menghasilkan gas CO2 pengembang adonan)',
                ],
                ['A', 'C']
            ),
            // 20 (A, B)
            $this->buatKompleks(
                'Sebuah peternakan sapi perah ingin meningkatkan produksi susu dan mempercepat penyebaran bibit unggul. Peternak mempertimbangkan beberapa teknologi: inseminasi buatan, transfer embrio, kloning, dan penggunaan hormon pertumbuhan hasil rekayasa genetika.',
                'Pilihlah dua pernyataan yang benar tentang teknologi tersebut!',
                [
                    'Inseminasi buatan memungkinkan semen satu pejantan unggul dipakai untuk membuahi banyak betina tanpa kawin alami.',
                    'Transfer embrio memindahkan embrio induk unggul ke induk pengganti sehingga induk unggul menghasilkan lebih banyak keturunan.',
                    'Kloning menghasilkan hewan yang secara genetik berbeda dari induk donor.',
                    'Hormon pertumbuhan rekombinan hasil rekayasa genetika tidak dapat dipakai untuk meningkatkan produktivitas ternak.',
                ],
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
            // 21 : B, S, B
            $this->buatBs(
                'Di dalam inti sel terdapat kromosom. Kromosom tersusun atas DNA, dan pada DNA terdapat gen.',
                [
                    ['Gen adalah potongan DNA yang membawa informasi untuk membentuk suatu sifat.', true],
                    ['Kromosom terdapat di dalam sitoplasma sel.', false],
                    ['Sel tubuh manusia yang normal memiliki 46 kromosom.', true],
                ]
            ),
            // 22 : S, B, B
            $this->buatBs(
                "Disajikan tabel berikut ini!\n\n"
                . "Partikel | Muatan | Letak\n"
                . "P | Positif (+1) | Di dalam inti atom\n"
                . "Q | Netral (0) | Di dalam inti atom\n"
                . "R | Negatif (-1) | Di kulit atom, mengelilingi inti",
                [
                    ['Partikel Q adalah elektron.', false],
                    ['Partikel P adalah proton.', true],
                    ['Partikel R bergerak mengelilingi inti atom.', true],
                ]
            ),
            // 23 : B, B, S
            $this->buatBs(
                'Pak Rudi memperbanyak pohon jambu air dengan cara mencangkok. Di kebun yang sama, kacang tanah tumbuh dari biji yang terbentuk setelah bunganya mengalami penyerbukan.',
                [
                    ['Mencangkok termasuk reproduksi vegetatif buatan.', true],
                    ['Pembentukan biji kacang tanah diawali penyerbukan, kemudian pembuahan.', true],
                    ['Reproduksi vegetatif selalu menghasilkan keturunan dengan sifat berbeda dari induk.', false],
                ]
            ),
            // 24 : B, S, B
            $this->buatBs(
                'Bu Sari membuat tempe dari kedelai menggunakan ragi tempe (jamur Rhizopus). Sebuah perusahaan farmasi memproduksi insulin dengan menyisipkan gen insulin manusia ke dalam bakteri.',
                [
                    ['Pembuatan tempe termasuk bioteknologi konvensional.', true],
                    ['Kedua proses tersebut tidak melibatkan mikroorganisme.', false],
                    ['Produksi insulin oleh bakteri termasuk bioteknologi modern.', true],
                ]
            ),
            // 25 : B, B, S
            $this->buatBs(
                "Disajikan tabel berikut ini!\n\n"
                . "Atom | Nomor atom | Nomor massa\n"
                . "X | 19 | 39\n"
                . "Y | 20 | 40\n"
                . "Z | 19 | 41",
                [
                    ['Atom X dan atom Z merupakan isotop.', true],
                    ['Atom X dan atom Y merupakan isoton.', true],
                    ['Atom Y dan atom Z merupakan isobar.', false],
                ]
            ),
        ];
    }
}