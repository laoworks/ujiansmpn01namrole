<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Bahasa Indonesia | Kelas VII (Fase D) | SMP Negeri 01 Namrole
 * Guru  : Nyaun Elly, S.Pd., Gr. (users.id = 42)
 *
 * Semua kunci jawaban sudah dicocokkan dengan isi soal dan sesuai dengan file kunci guru.
 *
 * GAMBAR: seeder ini TIDAK mengisi gambar. Soal yang membutuhkan gambar diberi tanda "// GAMBAR".
 *   -> PG no. 12 (gambar taman). Unggah manual lewat menu edit soal di aplikasi.
 *
 * Jalankan: php artisan db:seed --class=BahasaIndonesiaVIISoalSeeder
 */
class BahasaIndonesiaVIISoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '198611202011012027';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "Bahasa Indonesia" (id 1).
        $this->simpan('Bahasa Indonesia', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);
    }

    /* ------------------------------------------------------------------ */
    /* Helper                                                             */
    /* ------------------------------------------------------------------ */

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
    private function bs(string $stimulus, array $pernyataan): array
    {
        $hasil = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $hasil[] = ['P' . ($i + 1), $teks, $benar];
        }

        return [
            'tipe'       => 'benar_salah',
            'poin'       => 3,
            'stimulus'   => $stimulus,
            'pertanyaan' => 'Tentukan Benar atau Salah untuk setiap pernyataan.',
            'opsi'       => $hasil,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (20 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (B)
            $this->pg(
                'Berdasarkan teks yang kamu simak, teks deskripsi di atas bertujuan untuk ....',
                ['Menyajikan langkah-langkah membuat sesuatu', 'Menggambarkan suatu objek secara jelas', 'Menjelaskan pendapat pribadi penulis', 'Mengajak pembaca melakukan sesuatu'],
                'B',
                'Simaklah teks berikut ini!' . "\n" . '"Setiap pagi, halaman sekolah kami tampak begitu asri. Pohon-pohon ketapang berjajar rapi di tepi jalan, memberikan keteduhan bagi siapa saja yang lewat. Di tengah taman, bunga bougenvil bermekaran dengan warna ungu cerah yang memanjakan mata. Udara pagi terasa segar dan membuat siapa pun betah berlama-lama di sana."'
            ),
            // 2 (A)
            $this->pg(
                'Teks di atas termasuk teks deskripsi. Agar teks seperti itu tersusun dengan baik, penulis perlu mengikuti struktur teks deskripsi yang benar, yaitu ....',
                ['Pernyataan umum – deskripsi bagian – penutup', 'Tujuan – langkah-langkah – penutup', 'Orientasi – komplikasi – resolusi', 'Mengajak pembaca melakukan sesuatu'],
                'A',
                'Sekolahku memiliki taman yang luas di bagian tengah. Di taman itu tumbuh berbagai jenis bunga seperti mawar, melati, dan anggrek. Setiap pagi, udara di taman terasa sejuk dengan aroma bunga yang semerbak. Tempat ini menjadi favorit siswa untuk beristirahat saat jam istirahat tiba.'
            ),
            // 3 (C)
            $this->pg(
                'Cerita di atas digolongkan sebagai cerita khayalan. Hal yang menjadi ciri utamanya adalah ....',
                ['Berdasarkan fakta nyata', 'Mengandung langkah-langkah kerja', 'Mengandung unsur imajinasi atau rekaan', 'Berisi pendapat ahli'],
                'C',
                'Di sebuah desa kecil yang tersembunyi di balik bukit, hiduplah seorang anak bernama Lira. Suatu pagi, ia menemukan sebuah batu kecil yang bersinar lembut di dekat sungai. Saat disentuh, batu itu bergetar dan memancarkan cahaya biru yang membentuk bayangan seekor naga kecil. Lira terkejut, tetapi naga itu justru mengibaskan ekornya seolah meminta bantuan. Dari sinilah petualangan ajaib Lira dimulai.'
            ),
            // 4 (D)
            $this->pg(
                'Tokoh protagonis dalam cerita biasanya digambarkan sebagai ....',
                ['Tokoh yang jahat', 'Tokoh pembantu', 'Tokoh yang tidak penting', 'Tokoh utama yang baik'],
                'D'
            ),
            // 5 (B)
            $this->pg(
                'Berdasarkan isi teks di atas, teks prosedur yang berjudul "Cara Menghemat Air di Rumah" termasuk jenis teks prosedur ....',
                ['Membuat sesuatu', 'Melakukan sesuatu', 'Menggunakan sesuatu', 'Menjaga lingkungan'],
                'B',
                "Perhatikan teks berikut!\nCara Menghemat Air di Rumah\nAir merupakan sumber daya penting yang harus dijaga penggunaannya. Untuk menghemat air, kita dapat melakukan beberapa langkah sederhana, seperti menutup keran saat tidak digunakan, memanfaatkan air cucian beras untuk menyiram tanaman, dan memperbaiki kebocoran pipa secepatnya."
            ),
            // 6 (B)
            $this->pg(
                'Bagian cerita tersebut menunjukkan adanya unsur ....',
                ['Fakta sejarah', 'Imajinasi atau fantasi', 'Kritik sosial', 'Nasihat moral'],
                'B',
                'Perhatikan cuplikan berikut!' . "\n" . '"Ketika Rafi menggosok cincin warisan kakeknya, tiba-tiba muncul asap tebal dan sesosok makhluk berwarna biru keluar sambil berkata, \'Aku akan mengabulkan tiga permintaanmu!\'"'
            ),
            // 7 (A)  // ? Kalimat tanya soal ini tidak ada di dokumen (tertukar dengan kutipan cerita Rafi). Saya tuliskan: "Isi atau pesan pantun di atas ...."
            $this->pg(
                'Isi atau pesan yang terkandung dalam pantun di atas adalah ....',
                ['Pentingnya berbuat baik agar disukai banyak orang', 'Hasil hutan bisa dimanfaatkan untuk hidup', 'Teman sejati sulit ditemukan', 'Pergi ke hutan merupakan kegiatan menyenangkan'],
                'A',
                "Bacalah pantun berikut!\nPergi ke hutan mencari rotan,\nDapat satu bersama daun.\nJika kamu ingin teman,\nJadilah orang yang menyenangkan."
            ),
            // 8 (C)
            $this->pg(
                'Pantun memiliki ciri khas yang membedakannya dari jenis puisi lama lainnya. Berdasarkan struktur dan bentuknya, ciri khas pantun yang benar adalah ....',
                [
                    'Setiap bait terdiri atas 2 baris dan bersajak a-a',
                    'Setiap bait terdiri atas 4 baris dan bersajak a-a-a-a',
                    'Setiap bait terdiri atas 4 baris dan bersajak a-b-a-b',
                    'Baris pertama selalu berisi nasihat',
                ],
                'C'
            ),
            // 9 (D)
            $this->pg(
                'Gurindam di atas mengandung pesan moral yang berhubungan dengan kehidupan manusia. Nilai moral dalam gurindam tersebut adalah ....',
                ['Orang beriman harus banyak teman', 'Iman tumbuh karena kekayaan', 'Mengenal Tuhan itu sulit dilakukan', 'Keimanan muncul dari mengenal Tuhan'],
                'D',
                "Bacalah gurindam berikut!\nBarang siapa mengenal Tuhan,\nMaka dirinyalah yang beriman."
            ),
            // 10 (A)
            $this->pg(
                'Urutan langkah yang tepat untuk membuat teh hangat adalah ....',
                ['3 – 2 – 4 – 5 – 1', '2 – 3 – 4 – 1 – 5', '3 – 4 – 2 – 5 – 1', '4 – 3 – 2 – 5 – 1'],
                'A',
                "Teks prosedur: \"Cara Membuat Teh Hangat yang Nikmat\" (langkah diacak)\n1. Aduk perlahan hingga gula larut dan warna teh merata.\n2. Masukkan satu kantong teh celup ke dalam cangkir.\n3. Siapkan air panas secukupnya.\n4. Tuangkan air panas ke dalam cangkir berisi teh.\n5. Tambahkan gula sesuai selera."
            ),
            // 11 (B)
            $this->pg(
                'Kalimat yang menggunakan tanda koma dengan benar adalah ....',
                [
                    'Ani membeli apel, jeruk dan, pisang di pasar.',
                    'Ani membeli apel, jeruk, dan pisang di pasar.',
                    'Ani membeli apel jeruk, dan pisang, di pasar.',
                    'Ani membeli apel jeruk dan pisang di pasar.',
                ],
                'B'
            ),
            // 12 (C)  // GAMBAR: soal ini memakai gambar taman, unggah manual lewat aplikasi.
            $this->pg(
                'Kalimat yang tepat untuk mendeskripsikan gambar tersebut di atas adalah ....',
                [
                    'Anak-anak suka bermain di mana saja',
                    'Taman itu berada di tengah kota dan sering dikunjungi wisatawan asing.',
                    'Di taman itu, anak-anak sedang berlari dan bermain dengan riang di bawah pohon yang rindang.',
                    'Di taman itu banyak orang bekerja setiap pagi.',
                ],
                'C'
            ),
            // 13 (B)
            $this->pg(
                'Informasi utama yang disampaikan dalam teks lisan tersebut adalah ....',
                [
                    'Pengumuman lomba menulis cerita pendek di perpustakaan',
                    'Kegiatan membaca bersama dan tukar buku antarkelas',
                    'Jadwal kunjungan kelas 7 ke perpustakaan',
                    'Pengumuman siswa teladan di sekolah',
                ],
                'B',
                '"Perpustakaan sekolah akan mengadakan kegiatan Gerakan Membaca Bersama pada hari Kamis, 21 November, pukul 09.00 sampai 10.30 pagi. Kegiatan ini wajib diikuti oleh seluruh siswa kelas 7 dan 8. Setiap kelas harus membawa satu kotak buku sumbangan untuk ditukar antarkelas. Setelah kegiatan membaca selesai, akan diumumkan tiga siswa dengan catatan membaca terbanyak bulan ini. Diharapkan seluruh peserta hadir tepat waktu dan mengenakan seragam batik sekolah."'
            ),
            // 14 (C)
            $this->pg(
                'Tema utama cerita di atas adalah ....',
                ['Persahabatan dan kejujuran', 'Keberanian menghadapi masalah', 'Keajaiban dan rahasia diri', 'Petualangan di kota besar'],
                'C',
                'Suatu pagi, Dira terbangun dan terkejut melihat sayap transparan tumbuh di punggungnya. Ia mencoba mengepakkan sayap itu, dan tiba-tiba tubuhnya melayang ke udara! Dari atas langit, ia melihat kota kecilnya begitu indah. Namun, Dira sadar, jika orang lain tahu, mereka bisa panik. Maka, Dira memutuskan hanya terbang saat malam tiba untuk menjaga rahasianya.'
            ),
            // 15 (D)
            $this->pg(
                'Tujuan utama dari pamflet tersebut adalah ....',
                [
                    'Memberi informasi tentang kegiatan OSIS',
                    'Menyampaikan aturan kebersihan di rumah',
                    'Menjelaskan fungsi sampah',
                    'Mengajak warga sekolah menjaga kebersihan',
                ],
                'D',
                "Ayo Jaga Kebersihan Sekolah!\nSekolah yang bersih mencerminkan warga sekolah yang peduli.\nMari biasakan:\n- Membuang sampah pada tempatnya\n- Membersihkan meja dan kelas setiap hari\n- Menjaga kebersihan toilet sekolah\n\"Kebersihan adalah sebagian dari iman.\""
            ),
            // 16 (D)
            $this->pg(
                'Teks yang menunjukkan dan menjelaskan proses dalam membuat atau mengoperasikan sesuatu yang dikerjakan melalui langkah-langkah yang sistematis dan teratur disebut ....',
                ['Teks berita fantasi', 'Teks deskripsi', 'Fabel', 'Teks prosedur'],
                'D'
            ),
            // 17 (A)
            $this->pg(
                'Berikut ciri-ciri kalimat yang digunakan dalam teks prosedur, kecuali ....',
                ['Berbelit-belit', 'Singkat', 'Logis', 'Jelas'],
                'A'
            ),
            // 18 (D)
            $this->pg(
                'Kalimat saran ditunjukkan oleh nomor ....',
                ['1', '2', '3', '4'],
                'D',
                "Perhatikan langkah-langkah dalam teks prosedur berikut!\n1) Didihkan air, masukkan nasi merah, singkong, ubi, jagung pipil, dan sereh.\n2) Aduk hingga bubur mengental.\n3) Tambahkan kangkung dan bayam, aduk beberapa saat.\n4) Sebaiknya sayuran dimasak tidak terlalu layu.\n5) Angkat dan hidangkan saat panas."
            ),
            // 19 (C)
            $this->pg(
                'Urutan langkah-langkah membuat jus mangga yang tepat adalah ....',
                ['1), 2), 5), 3), 4), 6)', '4), 6), 2), 1), 3), 5)', '4), 1), 6), 2), 3), 5)', '4), 2), 3), 1), 6), 5)'],
                'C',
                "Cermatilah kalimat-kalimat acak berikut!\n1) Masukkan buah mangga ke dalam blender.\n2) Nyalakan blender dan tunggu hingga tercampur rata.\n3) Setelah selesai, matikan blender dan tuangkan jus ke dalam gelas.\n4) Siapkan blender.\n5) Jus mangga siap dihidangkan.\n6) Masukkan air, es batu, dan gula secukupnya."
            ),
            // 20 (D)
            $this->pg(
                'Kalimat berikut yang menunjukkan pernyataan saran adalah ....',
                ['Rebus air sampai mendidih', 'Masukkan mi', 'Tambahkan dengan bumbu', 'Akan lebih nikmat bila disajikan dalam keadaan hangat'],
                'D'
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 1 (1, 4)  // ? Opsi 2 ("menolong tanpa pamrih") juga bisa dianggap benar; kunci guru: 1 dan 4.
            $this->kompleks(
                'Bacalah kutipan teks berikut!' . "\n" . 'Di pagi hari, Sinta bangun lebih awal dari biasanya. Ia segera menyiapkan sarapan hangat untuk keluarganya. Sinta tidak ingin terlambat berangkat ke sekolah. Setelah semuanya siap, ia berpamitan kepada ibunya. Ia berjalan cepat menuju halte bus langganannya. Di tengah perjalanan, ia melihat seorang nenek renta. Nenek itu tampak kesulitan menyeberang jalan yang ramai. Tanpa ragu, Sinta segera membantu nenek tersebut menyeberang dengan aman.',
                'Pilihlah 2 jawaban yang benar sesuai teks di atas!',
                [
                    'Sinta anak yang rajin dan peduli.',
                    'Sinta menolong nenek tanpa pamrih.',
                    'Sinta berangkat ke sekolah bersama nenek.',
                    'Sinta menunjukkan sikap baik terhadap sesama.',
                ],
                ['A', 'D']
            ),
            // 2 (1, 3)
            $this->kompleks(
                "Teks berikut merupakan bagian dari teks prosedur.\n1. Siapkan bahan-bahan seperti tepung, telur, dan gula.\n2. Pecahkan telur, lalu dicampur dengan gula.\n3. Kocok telur dan gula hingga mengembang.\n4. Masukkan tepung sedikit demi sedikit sambil diaduk rata.\n5. Tambahkan sedikit vanili atau perasa sesuai selera, lalu aduk kembali.\n6. Olesi loyang dengan mentega dan taburi sedikit tepung agar adonan tidak lengket.\n7. Tuang adonan ke dalam loyang yang sudah disiapkan.\n8. Panggang adonan selama 30 menit hingga matang.\n9. Setelah matang, keluarkan dari oven dan biarkan dingin sebelum disajikan.",
                'Berdasarkan isinya, teks di atas termasuk jenis teks prosedur yang bertujuan untuk .... (pilih 2 jawaban yang benar)',
                [
                    'Menjelaskan cara membuat sesuatu.',
                    'Mengajak pembaca mencoba resep baru.',
                    'Menguraikan langkah-langkah pembuatan kue.',
                    'Menceritakan pengalaman pribadi penulis.',
                ],
                ['A', 'C']
            ),
            // 3 (2, 4)
            $this->kompleks(
                'Cermati teks deskripsi berikut!' . "\n" . 'Pantai Namrole sangat indah dengan suasana yang menenangkan. Hamparan pasir putih membentang luas sejauh mata memandang. Air lautnya tampak jernih berwarna kebiruan. Cahaya matahari pagi membuat permukaannya berkilau indah. Di tepi pantai, deretan pohon kelapa berdiri tegak berjejer rapi.' . "\n\n" . 'Daun-daunnya melambai lembut ketika angin laut bertiup. Ombak datang silih berganti membawa suara yang menenangkan. Siapa pun yang mendengarnya akan merasakan kedamaian.',
                'Pilihlah 2 jawaban yang benar tentang teks tersebut!',
                [
                    'Menyajikan langkah-langkah membuat sesuatu.',
                    'Menggambarkan suasana pantai secara jelas.',
                    'Termasuk teks prosedur karena ada langkah-langkahnya.',
                    'Mengandung kalimat deskriptif yang memunculkan pancaindra.',
                ],
                ['B', 'D']
            ),
            // 4 (1, 3)
            $this->kompleks(
                "Simak cuplikan-cuplikan teks berikut ini!\n1. \"Nina berbicara dengan kucingnya, dan kucing itu menjawab dengan suara lembut.\"\n2. \"Budi menulis pengalaman liburannya ke pantai bersama keluarga.\"\n3. \"Seekor burung kecil membantu seorang anak menemukan jalan pulang.\"\n4. \"Sinta membuat laporan hasil pengamatan tentang tumbuhan di kebun sekolah.\"",
                'Berdasarkan cuplikan di atas, pilihlah 2 cuplikan yang termasuk cerita khayalan (fiksi)!',
                ['Cuplikan nomor 1', 'Cuplikan nomor 2', 'Cuplikan nomor 3', 'Cuplikan nomor 4'],
                ['A', 'C']
            ),
            // 5 (1, 4)
            $this->kompleks(
                'Perhatikan kalimat berikut!' . "\n" . '"Wah, hebat sekali kamu! Datang terlambat dua jam, ya?"',
                'Pilihlah 2 jawaban yang benar mengenai makna dari kalimat di atas!',
                [
                    'Penutur menyindir karena temannya datang terlambat.',
                    'Penutur benar-benar memuji temannya.',
                    'Kalimat tersebut merupakan ungkapan pujian tulus.',
                    'Kalimat tersebut termasuk sindiran yang kasar atau pedas.',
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
            // 1 : B, B, S   // ? Kalimat "berada di Jl. Kenanga..." di dokumen tidak punya subjek; saya tulis "Rumah Rani berada di ...".
            $this->bs(
                'Teks bacaan: "Pagi yang Disiplin"' . "\n" . 'Setiap pagi, Rani selalu bangun tepat pukul 05.30. Ia segera membereskan tempat tidurnya dengan rapi. Setelah itu, ia membantu ibunya menyiapkan makanan di dapur. Selesai membantu, Rani mandi dan mengenakan seragam sekolah. Ia kemudian memeriksa kembali perlengkapannya sebelum berangkat. Tepat pukul 06.45, Rani keluar rumah menuju sekolah. Rumah Rani berada di Jl. Kenanga No. 12 yang cukup dekat dari sekolah. Ayah Rani bekerja di PT. Maju Bersama, sedangkan ibunya seorang perawat. Kedua orang tuanya selalu mengingatkan Rani untuk disiplin waktu dan rapi dalam menulis.' . "\n\n" . 'Fungsi tanda titik dalam teks "Pagi yang Disiplin" adalah ....',
                [
                    ['Mengakhiri kalimat pernyataan.', true],
                    ['Menunjukkan penulisan waktu.', true],
                    ['Menghubungkan dua kalimat menjadi satu.', false],
                ]
            ),
            // 2 : S, B, B   // ? Baris kedua gurindam tidak ada di dokumen (baris pertama tertulis dua kali); saya lengkapi dengan baris aslinya (Gurindam Dua Belas, Raja Ali Haji).
            $this->bs(
                "Perhatikan gurindam berikut!\nBarang siapa tiada memegang agama,\nSekali-kali tiada boleh dibilangkan nama.\n\nIsi nasihat dalam gurindam di atas adalah ....",
                [
                    ['Orang yang taat agama akan mendapat banyak harta.', false],
                    ['Seseorang harus berpegang pada agama.', true],
                    ['Orang yang tidak beragama tidak memiliki arti.', true],
                ]
            ),
            // 3 : B, S, B
            $this->bs(
                'Simaklah dengan saksama teks cerita khayalan di bawah ini!' . "\n" . 'Di hutan ajaib yang tenang, seekor kelinci bernama Lilo menemukan sebuah batu bercahaya di bawah pohon besar. Batu itu memiliki kemampuan membuat siapa pun berlari secepat angin.' . "\n\n" . 'Lilo sangat senang dan sempat berpikir untuk menyimpannya sendiri.' . "\n\n" . 'Namun ketika ia berlari keliling hutan, ia melihat seekor kura-kura tua yang kesulitan mencari makanan.' . "\n\n" . 'Kura-kura itu berjalan sangat lambat dan tampak kelelahan.' . "\n\n" . 'Melihat hal itu, Lilo merasa iba dan ingin membantu.' . "\n\n" . 'Ia lalu memberikan batu bercahaya tersebut kepada kura-kura tua.' . "\n\n" . 'Dengan batu itu, kura-kura dapat bergerak lebih cepat dan sangat berterima kasih kepada Lilo.' . "\n\n" . 'Berdasarkan teks cerita imajinasi di atas, tentukan apakah setiap pernyataan di bawah ini sesuai dengan isi cerita (Benar) atau tidak (Salah).',
                [
                    ['Lilo menunjukkan sikap peduli terhadap sesama.', true],
                    ['Kura-kura tua digambarkan sebagai tokoh jahat.', false],
                    ['Batu bercahaya memberi kekuatan luar biasa.', true],
                ]
            ),
            // 4 : B, S, B
            $this->bs(
                'Di suatu pagi, Timo menemukan sebuah kunci emas di bawah pohon di halaman rumahnya. Ketika ia memasukkan kunci itu ke sebuah kotak misterius, tiba-tiba kotak itu terbuka dan memunculkan sayap yang bisa membuat Timo terbang. Timo pun menjelajahi langit, melihat awan berbentuk hewan, dan membantu seekor naga kecil yang tersesat kembali ke guanya. Saat malam tiba, sayap itu hilang, dan Timo kembali ke rumah dengan hati gembira.' . "\n\n" . 'Berdasarkan cerita fantasi di atas, tentukan apakah setiap pernyataan di bawah ini sesuai dengan isi cerita (Benar) atau tidak (Salah).',
                [
                    ['Timo menemukan kunci emas di halaman rumahnya.', true],
                    ['Sayap ajaib Timo tetap menempel hingga keesokan harinya.', false],
                    ['Timo menggunakan sayapnya untuk menolong seekor naga yang tersesat.', true],
                ]
            ),
            // 5 : S, S, B
            $this->bs(
                "Berikut cara membuat telur dadar sederhana.\n1. Siapkan dua butir telur dan sedikit garam.\n2. Pecahkan telur ke dalam mangkuk.\n3. Kocok telur hingga rata.\n4. Tambahkan garam dan sedikit air.\n5. Panaskan wajan dan tuangkan telur.\n6. Goreng hingga matang dan sajikan.\n\nBerdasarkan teks prosedur \"Cara Membuat Telur Dadar Sederhana\" di atas, berikan penilaian Benar atau Salah pada setiap pernyataan berikut.",
                [
                    ['Garam ditambahkan sebelum telur dikocok.', false],
                    ['Wajan dipanaskan setelah telur matang.', false],
                    ['Telur digoreng setelah dikocok.', true],
                ]
            ),
        ];
    }
}