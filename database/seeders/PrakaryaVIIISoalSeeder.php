<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Prakarya | Kelas VIII | SMP Negeri 01 Namrole
 * Guru  : username/NIP 198711242015042002
 *
 * Sumber soal: SOAL_SAS_PRAKARYA_8_GANJIL_2026_2027.docx
 * CATATAN: file docx tidak memuat kunci jawaban. Kunci di bawah ini disusun dari isi soal,
 * mohon dicocokkan dengan kunci guru (soal bertanda "CEK" paling perlu diperiksa).
 *
 * SEBELUM DIJALANKAN:
 *  1. Salin 3 gambar dari folder assets/ ke  database/seeders/assets/ :
 *       - kulit-telur-lem-tembak.jpg   (PG no. 8)
 *       - infografik-3r.jpg            (PG no. 9)
 *       - keranjang-anyam-koran.jpg    (PG no. 18)
 *  2. Pastikan sudah menjalankan:  php artisan storage:link
 *  3. Pastikan nama mapel "Prakarya" ada di tabel `mapel` (sesuaikan string di run() bila berbeda).
 *
 * Jalankan: php artisan db:seed --class=PrakaryaVIIISoalSeeder
 */
class PrakaryaVIIISoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '198711242015042002';

    public function run(): void
    {
        $gambar = [];
        foreach ([
            'telur'    => 'kulit-telur-lem-tembak.jpg',
            'tiga_r'   => 'infografik-3r.jpg',
            'keranjang' => 'keranjang-anyam-koran.jpg',
        ] as $kunci => $file) {
            $path = $this->salinGambar($file);
            if ($path === null) {
                return;
            }
            $gambar[$kunci] = $path;
        }

        $this->simpan('Prakarya', array_merge(
            $this->soalPg($gambar),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);
    }

    /** Menyalin gambar dari database/seeders/assets ke storage/app/public/soal, mengembalikan path-nya. */
    private function salinGambar(string $namaFile): ?string
    {
        $asal = __DIR__ . '/assets/' . $namaFile;
        if (! is_file($asal)) {
            $this->command->error("Gambar tidak ditemukan: database/seeders/assets/{$namaFile}");
            return null;
        }

        $tujuan = 'soal/' . $namaFile;
        Storage::disk('public')->put($tujuan, file_get_contents($asal));

        return $tujuan;
    }

    /* ------------------------------------------------------------------ */
    /* Helper                                                             */
    /* ------------------------------------------------------------------ */

    /** PG: 4 opsi (A-D), $kunci = huruf jawaban benar. */
    private function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null, ?string $gambar = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $kode = chr(65 + $i);
            $hasil[] = [$kode, $teks, $kode === $kunci];
        }

        return [
            'tipe'       => 'pg',
            'gambar'     => $gambar,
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
    private function bs(string $stimulus, array $pernyataan, string $pertanyaan = 'Tentukan Benar atau Salah untuk setiap pernyataan.'): array
    {
        $hasil = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $hasil[] = ['P' . ($i + 1), $teks, $benar];
        }

        return [
            'tipe'       => 'benar_salah',
            'poin'       => 3,
            'gambar'     => null,
            'stimulus'   => $stimulus,
            'pertanyaan' => $pertanyaan,
            'opsi'       => $hasil,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (20 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(array $gambar): array
    {
        return [
            // 1 (C)
            $this->pg(
                'Di daerah pesisir Namrole, Buru Selatan, masyarakat sering memanfaatkan buah kelapa untuk dijadikan kopra dan juga kebutuhan memasak. Tempurung kelapa sisa pemakaian tersebut termasuk dalam kategori ....',
                ['Limbah lunak', 'Limbah residu', 'Limbah organik', 'Limbah anorganik'],
                'C'
            ),
            // 2 (D)
            $this->pg(
                'Kelompok limbah organik basah ditunjukkan pada nomor ....',
                ['1, 3, dan 5', '2, 4, dan 6', '3, 4, dan 5', '1, 2, dan 6'],
                'D',
                "Jenis-jenis limbah:\n1. Ampas kopi\n2. Kulit buah\n3. Ampas kayu\n4. Daun kering\n5. Ranting pohon\n6. Sisa sayuran"
            ),
            // 3 (A)
            $this->pg(
                'Mengolah sampah organik di rumah tidaklah rumit, hal terpenting adalah memisahkannya dari sampah lain, menyimpan, dan segera dibuang jika tidak diperlukan agar tidak membusuk. Berikut ini, material limbah organik yang berasal dari dapur dan sangat potensial untuk diolah menjadi sebuah kerajinan adalah ....',
                ['Kulit telur', 'Kaleng susu', 'Botol saus', 'Plastik kemasan'],
                'A'
            ),
            // 4 (D)
            $this->pg(
                'Di sekitar lapangan sepak bola banyak terdapat limbah kulit jagung selama pertandingan bola berlangsung. Tindakan yang paling tepat untuk memanfaatkan limbah tersebut adalah ....',
                ['Membuangnya ke sungai', 'Membakarnya agar cepat habis', 'Mencampurkannya dengan sampah plastik', 'Mengolahnya menjadi bunga hias atau produk kerajinan yang lain'],
                'D'
            ),
            // 5 (C)
            $this->pg(
                'Sebelum mengolah limbah organik menjadi produk souvenir, perajin harus memperhatikan tahap awal pengolahan bahan mentah. Hal utama yang harus dilakukan adalah ....',
                [
                    'Mengecat langsung permukaan limbah tanpa dibersihkan',
                    'Membakar limbah sampai menjadi abu halus',
                    'Membuang bagian kotoran dan dicuci hingga bebas dari sisa mikroorganisme atau serangga',
                    'Merekatkan limbah dengan lem kayu berdaya rekat tinggi',
                ],
                'C'
            ),
            // 6 (A)
            $this->pg(
                'Bapak Amir merancang sebuah hiasan dinding dengan memanfaatkan cangkang kerang yang diperoleh dari tepi Pantai Waly, Namrole. Alat utama yang digunakan untuk melubangi cangkang kerang keras tersebut tanpa merusaknya adalah ....',
                ['Bor listrik mini', 'Pisau cutter', 'Gunting', 'Pahat'],
                'A'
            ),
            // 7 (C)
            $this->pg(
                'Perajin gantungan kunci menggunakan teknik pahat dan ampelas dalam pengolahan biji pala kering dan tempurung kelapa. Fungsi dari teknik ampelas pada proses finishing kerajinan bahan keras ini adalah ....',
                [
                    'Menambah massa atau berat suatu produk kerajinan',
                    'Memberi warna mencolok pada permukaan produk',
                    'Menghaluskan tekstur permukaan yang kasar agar rapi dan aman disentuh',
                    'Menyatukan dua potong limbah yang terpisah agar mudah dibentuk sesuai pola yang sudah ditentukan',
                ],
                'C'
            ),
            // 8 (B)  CEK: gambar lem tembak (berkabel listrik) -> energi listrik; alternatif guru bisa "energi panas"
            $this->pg(
                'Berdasarkan gambar tersebut, energi yang diperlukan agar limbah kulit telur bisa menempel dengan sempurna adalah ....',
                ['Energi panas', 'Energi listrik', 'Energi kimia', 'Energi manusia'],
                'B',
                null,
                $gambar['telur']
            ),
            // 9 (C)
            $this->pg(
                'Yang tidak termasuk manfaat penerapan konsep 3R dalam pengolahan limbah organik adalah ....',
                [
                    'Mengurangi penumpukan sampah di lingkungan',
                    'Menghasilkan barang baru atau bahan yang bermanfaat',
                    'Meningkatkan pencemaran tanah dan air',
                    'Meningkatkan pendapatan ekonomi masyarakat',
                ],
                'C',
                null,
                $gambar['tiga_r']
            ),
            // 10 (A)
            $this->pg(
                'Sepanjang daerah pesisir pantai Namrole banyak ditemukan limbah tulang ikan dan sisik ikan dalam jumlah besar. Limbah ini memiliki sifat keras, tahan lama, dan permukaan yang mengkilap jika diamplas. Produk kerajinan yang paling tepat dan bernilai jual tinggi untuk dikembangkan dari karakteristik limbah tersebut adalah ....',
                ['Aksesoris perhiasan (gelang dan anting)', 'Topi pantai', 'Vas bunga', 'Keset kaki'],
                'A'
            ),
            // 11 (C)
            $this->pg(
                'Sebelum membuat kerajinan, perajin harus melakukan observasi dan pendataan untuk memilih bahan baku terbaik. Berikut ini, yang tidak termasuk kriteria limbah dapur yang potensial untuk kerajinan adalah ....',
                [
                    'Aman untuk diolah, tidak mengandung racun',
                    'Memiliki nilai estetika alami jika ditata atau dibentuk',
                    'Daya tahan rendah walau sudah dikeringkan',
                    'Ketersediaan melimpah sehingga tidak membutuhkan banyak biaya',
                ],
                'C'
            ),
            // 12 (D)
            $this->pg(
                'Siswa SMP Negeri 01 Namrole merancang desain kotak tisu berbahan pelepah pisang kering. Proses pembuatan sketsa desain sebelum memproduksi kerajinan bertujuan untuk ....',
                [
                    'Menentukan harga jual akhir',
                    'Mempermudah proses pembuangan sampah pelepah pisang',
                    'Memanfaatkan kardus bekas sebagai dasar pola desain',
                    'Memberikan gambaran visual mengenai bentuk, ukuran, dan detail konstruksi produk',
                ],
                'D'
            ),
            // 13 (B)
            $this->pg(
                'Aktivitas rumah tangga setiap harinya menghasilkan sampah dalam jumlah besar, dan lebih dari separuhnya merupakan limbah organik seperti sisa sayuran, kulit buah, nasi basi, dan daun kering. Agar tidak mencemari udara karena bau dan sarang lalat, salah satu solusinya adalah mengolahnya menjadi kompos. Tindakan ini dapat memberikan keuntungan bagi lingkungan karena ....',
                ['Meningkatkan volume sampah', 'Mengurangi timbunan sampah', 'Mengurangi kandungan pH tanah', 'Mempercepat terjadinya pencemaran air sungai'],
                'B'
            ),
            // 14 (D)
            $this->pg(
                'Setelah menyelesaikan produk kerajinan kotak tisu dari pelepah pisang, kelompok siswa melakukan evaluasi sebelum produk dipasarkan. Aspek berikut ini yang tidak termasuk dalam evaluasi produk dan kemasan adalah ....',
                [
                    'Kekuatan dan ketahanan produk',
                    'Kemampuan kemasan dalam melindungi produk',
                    'Kesesuaian kemasan dengan bentuk dan ukuran produk',
                    'Seberapa banyak jumlah bahan yang terbuang',
                ],
                'D'
            ),
            // 15 (C)
            $this->pg(
                'Media promosi adalah sarana komunikasi yang menghubungkan pelaku usaha dengan calon pembeli untuk memperkenalkan produk, membangun kepercayaan, dan mendorong penjualan. Untuk memperkenalkan hasil karya kerajinan limbah organik kepada masyarakat luas, media promosi visual yang efektif dan hemat biaya adalah ....',
                [
                    'Menyebarkan brosur cetak dari rumah ke rumah',
                    'Memasang baliho kayu di depan lokasi atau tempat produksi',
                    'Mengunggah foto dan video proses pembuatan di media sosial',
                    'Menitipkan produk sampel di toko-toko besar dan kios kecil pinggiran jalan',
                ],
                'C'
            ),
            // 16 (A)
            $this->pg(
                'Sebuah bros cantik yang terbuat dari sisik ikan kakap khas pantai Namrole dijual dengan harga jauh lebih tinggi dibanding harga sisik ikan mentah. Perbedaan harga tersebut terjadi karena ....',
                [
                    'Proses pengolahan limbah, keunikan desain dan nilai estetika memerlukan keterampilan khusus',
                    'Produk limbah organik tidak membutuhkan biaya tenaga kerja dan kemasan',
                    'Pemerintah setempat melarang produksi sisik ikan mentah secara berlebihan',
                    'Harga sisik ikan mentah lebih mahal daripada sisik ikan kakap',
                ],
                'A'
            ),
            // 17 (C)
            $this->pg(
                'Berdasarkan data pada tabel di atas, jenis limbah organik yang paling potensial untuk dijadikan bahan baku kerajinan bernilai jual tinggi adalah ....',
                [
                    'Sisa sayur dan nasi karena mudah didapat di warung makan.',
                    'Kulit pisang dan semangka karena memiliki warna yang beragam.',
                    'Jerami dan sekam karena jumlahnya melimpah, kering, dan tidak mudah membusuk.',
                    'Ampas tahu karena jumlah produksinya paling banyak setiap minggu.',
                ],
                'C',
                "Perhatikan tabel hasil pendataan limbah organik dari tempat produksi berikut ini!\n\n"
                . "1. Warung makan | Sisa sayur dan nasi | 50 kg/minggu | Cepat membusuk dan berair\n"
                . "2. Penggilingan padi | Jerami dan sekam | 150 kg/minggu | Kering, ringan, dan mudah dibentuk\n"
                . "3. Toko buah | Kulit pisang dan semangka | 40 kg/minggu | Lunak, basah, dan cepat menghitam\n"
                . "4. Industri tahu | Ampas tahu | 200 kg/minggu | Basah, berbau tajam, dan mudah basi"
            ),
            // 18 (C)
            $this->pg(
                'Gambar di atas merupakan salah satu bentuk kerajinan limbah organik dengan menggunakan teknik ....',
                ['Tempel', 'Pilin', 'Anyam', 'Ukir'],
                'C',
                null,
                $gambar['keranjang']
            ),
            // 19 (D)
            $this->pg(
                'Limbah organik lunak adalah limbah dapur yang memiliki kandungan air yang cukup tinggi dan mudah dibentuk atau diolah. Berikut ini, yang tidak termasuk limbah organik lunak adalah ....',
                ['Kulit bawang', 'Ampas sagu', 'Sisa potongan sayur', 'Kulit telur'],
                'D'
            ),
            // 20 (A)  urutan: 4-7-2-5-1-3-6
            $this->pg(
                'Berdasarkan tahapan tersebut, urutan yang tepat dalam membuat kerajinan tulang ikan adalah ....',
                [
                    '4 – 7 – 2 – 5 – 1 – 3 – 6',
                    '4 – 2 – 5 – 7 – 1 – 6 – 3',
                    '5 – 1 – 3 – 2 – 6 – 7 – 4',
                    '7 – 3 – 4 – 1 – 5 – 2 – 6',
                ],
                'A',
                "Tahapan pembuatan kerajinan gelang dari limbah organik keras:\n"
                . "1. Potongan tulang diamplas hingga tepinya tidak terasa tajam\n"
                . "2. Tulang ikan dijemur sampai benar-benar kering\n"
                . "3. Lapisi permukaan tulang ikan dengan pernis bening\n"
                . "4. Pilih tulang ikan yang bagus, cuci sampai bersih dan direbus\n"
                . "5. Potong tulang ikan sesuai ukuran lingkar pergelangan tangan\n"
                . "6. Rangkai tulang ikan dengan tali kulit dan pengait\n"
                . "7. Sikat hingga tulang ikan bersih dari sisa daging dan lemak"
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 1 (B, C)
            $this->kompleks(
                "Tahapan pengolahan limbah organik basah batang eceng gondok:\n"
                . "1. Potong eceng gondok yang sudah tua, kemudian pisahkan dari akar dan daun\n"
                . "2. Cuci batang dengan air bersih untuk menghilangkan lumpur dan kotoran, kemudian tiriskan\n"
                . "3. Jemur batang eceng gondok di bawah sinar matahari langsung hingga kering sempurna dan berubah menjadi warna cokelat agar tidak berjamur dan kuat\n"
                . "4. Pipihkan batang eceng gondok menggunakan penjepit bambu\n"
                . "5. Belah/iris batang eceng gondok kering menjadi beberapa bagian lebih tipis\n"
                . "6. Batang atau iratan dipelintir, dikepang, atau dipintal sesuai selera membentuk kerajinan seperti keranjang, tas, dan sandal",
                'Berdasarkan tahapan tersebut, pilihlah 2 energi yang diperlukan dalam mengolah batang eceng gondok menjadi suatu produk kerajinan siap pakai!',
                [
                    'Energi listrik pada saat pemotongan batang eceng gondok',
                    'Energi manusia/manual pada saat memotong batang eceng gondok dan memipihkan menggunakan penjepit bambu',
                    'Energi panas dalam proses pengeringan batang eceng gondok',
                    'Energi kimia saat batang eceng gondok berubah warna menjadi cokelat',
                ],
                ['B', 'C']
            ),
            // 2 (A, D)  CEK: opsi D
            $this->kompleks(
                'Kita bisa mendapatkan keuntungan lebih jika berhasil mengolah berbagai macam jenis limbah organik yang ada di sekitar tempat tinggal kita dengan menggunakan teknik yang tepat.',
                'Berdasarkan teks tersebut, pilih 2 pernyataan benar yang menggambarkan karakteristik limbah organik serta teknik yang digunakan dalam membuat produk kerajinan!',
                [
                    'Sabut kelapa memiliki serat yang kuat sehingga cocok diolah menggunakan teknik pilin atau anyam untuk dijadikan keset kaki, sapu, dan pot tanaman.',
                    'Cangkang telur memiliki tekstur yang sangat elastis sehingga mudah dibentuk menggunakan teknik ukir pahat dalam.',
                    'Sisik ikan termasuk limbah organik basah yang dapat langsung dirangkai menjadi bros tanpa harus dicuci terlebih dahulu.',
                    'Bambu merupakan limbah organik keras sehingga harus menggunakan teknik potong untuk mendapatkan pola yang diinginkan.',
                ],
                ['A', 'D']
            ),
            // 3 (B, D)
            $this->kompleks(
                'Bapak Anton berhasil membuat bunga hias dari kulit jagung. Agar produknya lebih menarik dan aman saat dipasarkan, diperlukan kemasan yang sesuai.',
                'Berdasarkan teks tersebut, pilih 2 fungsi dari kemasan produk kerajinan!',
                [
                    'Membuat biaya produksi menjadi tidak terbatas',
                    'Menambah daya tarik dan nilai jual produk',
                    'Mengurangi penilaian konsumen terhadap produk yang dihasilkan',
                    'Melindungi produk dari kerusakan selama dalam penyimpanan dan proses pengiriman',
                ],
                ['B', 'D']
            ),
            // 4 (A, B)
            $this->kompleks(
                'Sekelompok siswa berhasil membuat kerajinan dari limbah kulit bawang. Akan tetapi, hasil kerajinannya mudah terlepas dan di beberapa bagian kulit bawang masih terlalu lembab sehingga sulit untuk dibentuk.',
                'Pilih 2 tindakan yang tepat untuk mengatasi permasalahan tersebut!',
                [
                    'Menggunakan lem yang sesuai agar kulit bawang bisa menempel dengan sempurna',
                    'Memanfaatkan energi panas matahari untuk mengeringkan kulit bawang',
                    'Mengganti kulit bawang yang rusak dengan bahan yang lain agar tertutup sempurna',
                    'Memilih kemasan produk yang tepat agar kulit bawang yang terlepas tidak terlihat',
                ],
                ['A', 'B']
            ),
            // 5 (A, C)  CEK: opsi B/D (aksesoris & gantungan kunci = fungsi pakai)
            $this->kompleks(
                'Dalam merancang desain produk kerajinan limbah organik, salah satu faktor yang harus diperhatikan adalah fungsi produk. Dalam hal ini, produk yang dihasilkan memiliki fungsi pakai atau fungsi hias.',
                'Berdasarkan teks tersebut, tentukan 2 produk yang memiliki fungsi hias!',
                [
                    'Lukisan dinding dari mozaik potongan cangkang telur',
                    'Aksesoris atau perhiasan dari tulang ikan dan sisik ikan',
                    'Miniatur rumah adat yang diletakkan di dalam lemari hias',
                    'Gantungan kunci dari tempurung kelapa',
                ],
                ['A', 'C']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 1 : B, S, B
            $this->bs(
                'Salah satu rumah makan yang berada di pusat kota Namrole memiliki kebiasaan memilah sisa bahan buangan berupa kulit buah, sisa-sisa potongan sayur, sisa-sisa makanan serta kaleng dan botol minuman kemasan. Seorang karyawan mengatakan bahwa seluruh bahan yang berasal dari tumbuhan dan hewan tergolong limbah organik, sedangkan kaleng dan botol minuman kemasan tidak termasuk limbah organik meskipun ada sisa makanan di dalamnya.',
                [
                    ['Limbah organik adalah semua bahan yang berasal dari alam baik itu tumbuhan maupun hewan yang mudah terurai oleh organisme.', true],
                    ['Limbah organik adalah semua sampah rumah tangga yang bisa didaur ulang kembali.', false],
                    ['Limbah organik yang memiliki sifat basah bisa dijadikan sebagai pupuk kompos.', true],
                ],
                'Berdasarkan pengertian limbah organik, tentukan Benar atau Salah untuk setiap kesimpulan berikut.'
            ),
            // 2 : B, B, S
            $this->bs(
                'Kelompok UMKM akan membuat lampu hias dari pecahan cangkang telur. Sebelum melakukan proses produksi, segala sesuatu harus dipersiapkan terlebih dahulu.',
                [
                    ['Mengumpulkan dan memilah limbah kulit telur sebanyak yang diperlukan.', true],
                    ['Menyiapkan alat dan bahan sesuai desain yang telah dibuat.', true],
                    ['Produk harus langsung dipasarkan sebelum proses produksi/pembuatan selesai.', false],
                ]
            ),
            // 3 : S, B, B
            $this->bs(
                'Diketahui sebuah sentra pengrajin mebel bisa menghasilkan rata-rata 500 kg limbah serbuk kayu setiap minggunya. Karena dianggap tidak memiliki nilai jual, serbuk kayu hanya ditumpuk di lahan terbuka. Saat musim hujan tiba, serbuk kayu yang basah membusuk secara perlahan dan mengeluarkan bau menyengat. Di sisi lain, pembakaran serbuk kayu secara terbuka memicu keluhan gangguan pernapasan akibat asap tebal dan partikel debu halus yang beterbangan. Berdasarkan karakteristiknya, serbuk kayu tergolong limbah organik kering yang kaya akan selulosa dan lignin sehingga berpotensi diolah menjadi media tanam jamur tiram, briket arang, maupun campuran kompos.',
                [
                    ['Serbuk kayu termasuk limbah organik lunak yang dapat terurai sempurna oleh mikroorganisme tanah hanya dalam waktu beberapa hari tanpa proses pengolahan khusus.', false],
                    ['Kebiasaan membakar tumpukan serbuk kayu bertentangan dengan prinsip kelestarian lingkungan karena memicu pencemaran udara dan gangguan kesehatan warga sekitar.', true],
                    ['Mengolah serbuk kayu menjadi briket arang atau media tanam merupakan penerapan prinsip recycle yang dapat menambah pendapatan ekonomi.', true],
                ]
            ),
            // 4 : B, B, S
            $this->bs(
                'Pak Martin selalu mengumpulkan limbah cangkang kerang di pesisir pantai Masnana. Sebelum merangkainya menjadi hiasan dinding, cangkang kerang itu direndam kemudian dibersihkan sampai hilang bau amisnya, lalu ditempelkan secara simetris mengikuti pola desain modern agar lebih diminati pembeli perkotaan.',
                [
                    ['Memiliki ketelatenan dan memperhatikan kebersihan bahan baku sebelum proses perakitan produk.', true],
                    ['Peka dalam memanfaatkan potensi sumber daya alam yang terbuang.', true],
                    ['Mengandalkan mesin pabrik untuk mempercepat pengerjaan kerajinan.', false],
                ],
                'Tentukan Benar atau Salah untuk setiap pernyataan yang menggambarkan ciri-ciri Pak Martin sebagai perajin kerajinan limbah organik.'
            ),
            // 5 : B, S, B
            $this->bs(
                'Dalam membuat kerajinan limbah organik, siswa kelas VIII terlebih dahulu melakukan pencarian ide, membuat sketsa desain, dan memilih bahan yang sesuai. Setelah produk selesai dibentuk, para siswa juga melakukan proses finishing agar tampilannya lebih menarik. Selain itu, mereka juga merancang kemasan dengan tujuan melindungi produk sekaligus meningkatkan nilai jualnya.',
                [
                    ['Tahap awal pengolahan kerajinan dimulai dari pencarian ide, pembuatan sketsa desain, dan pemilihan bahan baku.', true],
                    ['Proses finishing produk kerajinan dilakukan sebelum bahan baku limbah dibersihkan atau dipotong.', false],
                    ['Nilai estetika suatu produk kerajinan dapat ditingkatkan dengan pemberian warna dan vernis.', true],
                ],
                'Tentukan Benar atau Salah untuk setiap pernyataan yang sesuai dengan konsep perancangan desain, kemasan, dan proses produksi kerajinan limbah organik.'
            ),
        ];
    }
}