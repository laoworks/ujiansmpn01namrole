<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Bahasa Indonesia (mapel.nama persis di database)
 * Kelas : VIII (tabel `soal` tidak punya kolom kelas; kelas dipakai saat membuat ujian)
 * Guru  : NIP 199406212023212045
 *
 * Susunan: 17 PG (poin 1) + 3 PG kompleks (poin 2) + 5 Benar/Salah (poin 3) = 25 soal.
 * Soal bergambar dilewati: PG 2, PG 10, PG 15, Kompleks 3, Kompleks 4.
 * Penomoran pada komentar mengikuti nomor di file soal.
 *
 * Jalankan: php artisan db:seed --class=BahasaIndonesiaKelas8SoalSeeder
 * Aman dijalankan berulang (duplikat dicek lewat mapel_id + pertanyaan + stimulus).
 */
class BahasaIndonesiaKelas8SoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Bahasa Indonesia';
    private const GURU  = '199406212023212045';

    public function run(): void
    {
        $soal = [

            // =====================================================
            // A. PILIHAN GANDA (poin 1) - 17 soal (PG 2, 10, 15 dilewati: bergambar)
            // =====================================================

            // PG 1
            $this->pg(
                'Dalam pembelajaran Bahasa Indonesia, terdapat berbagai jenis teks yang memiliki tujuan dan karakteristik masing-masing. Salah satu jenis teks yang digunakan untuk menyampaikan informasi tentang suatu objek yang diperoleh melalui kegiatan pengamatan disebut ....',
                [
                    'A' => 'Teks Laporan Hasil Observasi LHO',
                    'B' => 'Teks Iklan',
                    'C' => 'Teks Slogan',
                    'D' => 'Teks Poster',
                ],
                'A'
            ),

            // PG 3
            $this->pg(
                'Dalam teks laporan hasil observasi, informasi penting yang dapat digali untuk memahami objek pengamatan meliputi ....',
                [
                    'A' => 'Pendapat pribadi penulis dan khayalan tokoh',
                    'B' => 'Klasifikasi objek, bagian-bagian objek, serta manfaat atau keistimewaan objek',
                    'C' => 'Langkah-langkah membuat suatu benda',
                    'D' => 'Dialog antar tokoh dalam pengamatan',
                ],
                'B'
            ),

            // PG 4
            $this->pg(
                'Topik utama kutipan artikel ilmiah populer tersebut adalah ....',
                [
                    'A' => 'Aktivitas istirahat yang dilakukan manusia setiap hari',
                    'B' => 'Pentingnya tidur bagi kesehatan tubuh',
                    'C' => 'Cara menjaga kesehatan tubuh agar tetap bugar',
                    'D' => 'Manfaat aktivitas harian bagi pertumbuhan tubuh.',
                ],
                'B',
                "Bacalah kutipan berikut!\n"
                . "“Pentingnya Tidur bagi Kesehatan Tubuh”. Tidur merupakan salah satu kebutuhan penting bagi manusia. Saat tidur, tubuh melakukan proses pemulihan setelah menjalani berbagai aktivitas. Kebiasaan tidur yang cukup dapat membantu menjaga konsentrasi dan mendukung kesehatan tubuh."
            ),

            // PG 5
            $this->pg(
                'Tujuan utama kegiatan yang dilakukan siswa tersebut adalah ....',
                [
                    'A' => 'Menceritakan pengalaman selama berada di sekolah',
                    'B' => 'Menghibur pembaca melalui cerita tentang lingkungan',
                    'C' => 'Menyampaikan informasi berdasarkan hasil pengamatan',
                    'D' => 'Mengajak pembaca mengikuti kegiatan sekolah',
                ],
                'C',
                'Seorang siswa mendapat tugas mengamati lingkungan sekolah. Ia mencatat jenis tanaman, kondisi halaman, jumlah tempat sampah, dan kebersihan saluran air. Setelah itu, ia menyusun hasil pengamatannya menjadi sebuah teks.'
            ),

            // PG 6
            $this->pg(
                'Dalam struktur teks laporan hasil observasi, kutipan tersebut termasuk bagian dari ....',
                [
                    'A' => 'Deskripsi Umum',
                    'B' => 'Deskripsi Bagian',
                    'C' => 'Deskripsi Manfaat',
                    'D' => 'Deskripsi Akhir',
                ],
                'B',
                "Bacalah paragraf berikut!\n"
                . "Pupuk organik memiliki beberapa jenis dan varian berdasarkan bahan baku, metode pembuatan, dan wujudnya. Dilihat dari bahan baku, pupuk organik dapat berasal dari kotoran hewan, hijauan, atau campuran keduanya. Berdasarkan metode pembuatannya, terdapat beberapa jenis pupuk organik, yaitu kompos aerob dan bokashi. Dilihat dari wujudnya, ada yang berupa serbuk, cair, dan granula atau tablet."
            ),

            // PG 7
            $this->pg(
                'Media publikasi yang memadukan tulisan beserta gambar atau ilustrasi mencolok yang biasanya dipasang di tempat umum dan berisi sebuah informasi disebut ....',
                [
                    'A' => 'Iklan',
                    'B' => 'Slogan',
                    'C' => 'Poster',
                    'D' => 'Brosur',
                ],
                'C'
            ),

            // PG 8
            $this->pg(
                'Berdasarkan pengertian tersebut, alasan artikel ilmiah populer menggunakan bahasa sederhana adalah ....',
                [
                    'A' => 'Agar isi artikel tidak membutuhkan fakta',
                    'B' => 'Agar penulis bebas memasukkan berbagai cerita',
                    'C' => 'Agar pembaca tidak perlu memahami informasi yang disampaikan',
                    'D' => 'Agar informasi ilmiah dapat dipahami oleh berbagai kalangan pembaca',
                ],
                'D',
                'Artikel ilmiah populer merupakan tulisan yang membahas ilmu pengetahuan atau hasil penelitian dengan bahasa yang mudah dipahami masyarakat umum.'
            ),

            // PG 9
            $this->pg(
                'Kalimat atau rangkaian kata yang disusun secara singkat, serta mudah diingat dan menarik perhatian, yang bertujuan untuk menyampaikan pesan dan berisi kalimat ajakan disebut ....',
                [
                    'A' => 'Iklan',
                    'B' => 'Slogan',
                    'C' => 'Poster',
                    'D' => 'Reklame',
                ],
                'B'
            ),

            // PG 11  (KUNCI DIKOREKSI: kunci asli A -> C)
            $this->pg(
                'Kalimat tersebut dalam kaidah kebahasaan teks LHO berfungsi sebagai ....',
                [
                    'A' => 'Kata kerja penggolongan',
                    'B' => 'Istilah ilmiah',
                    'C' => 'Kalimat definisi',
                    'D' => 'Kata benda objek',
                ],
                'C',
                "Perhatikan kalimat berikut:\n"
                . "\"Kedelai adalah tanaman pangan berbentuk biji-bijian.\""
            ),

            // PG 12
            $this->pg(
                'Berdasarkan ciri kebahasaan teks LHO, penggunaan kata "adalah" dalam kalimat tersebut menandakan adanya ....',
                [
                    'A' => 'Kata kerja tindakan',
                    'B' => 'Istilah teknis',
                    'C' => 'Kalimat definisi',
                    'D' => 'Penulisan nama ilmiah',
                ],
                'C',
                "Perhatikan kalimat berikut:\n"
                . "\"Semut adalah serangga yang hidup berkoloni (berkelompok) dalam jumlah yang sangat banyak dan selalu bekerja sama satu sama lain.\""
            ),

            // PG 13
            $this->pg(
                'Kalimat yang menunjukkan deskripsi manfaat dari objek observasi ditunjukkan oleh nomor ....',
                [
                    'A' => '1',
                    'B' => '2',
                    'C' => '3',
                    'D' => '4',
                ],
                'C',
                "Perhatikan kalimat-kalimat berikut!\n"
                . "1. Tanaman kelor memiliki daun kecil berbentuk bulat telur yang tersusun berpasangan pada tangkainya.\n"
                . "2. Batangnya berkayu dan dapat tumbuh dengan tinggi beberapa meter.\n"
                . "3. Daun kelor sering dimanfaatkan sebagai bahan sayuran karena mengandung berbagai zat gizi yang dibutuhkan tubuh.\n"
                . "4. Buah kelor berbentuk panjang dan menggantung pada bagian ranting pohon."
            ),

            // PG 14
            $this->pg(
                'Kata-kata tersebut dalam teks laporan hasil observasi dikategorikan sebagai ....',
                [
                    'A' => 'Kata benda objek',
                    'B' => 'Kalimat definisi',
                    'C' => 'Kata kerja aktif',
                    'D' => 'Istilah teknis atau ilmiah',
                ],
                'D',
                "Perhatikan istilah-istilah berikut:\n"
                . "• Omnivor\n"
                . "• Metamorfosis\n"
                . "• Abdomen\n"
                . "• Koloni"
            ),

            // PG 16
            $this->pg(
                'Ciri utama yang harus dimiliki teks Laporan Hasil Observasi (LHO) adalah ....',
                [
                    'A' => 'Informasi disusun berdasarkan imajinasi penulis.',
                    'B' => 'Bahasa yang digunakan harus penuh majas dan ungkapan kiasan.',
                    'C' => 'Informasi disajikan berdasarkan hasil pengamatan terhadap objek.',
                    'D' => 'Isi teks mengutamakan pengalaman pribadi penulis.',
                ],
                'C'
            ),

            // PG 17
            $this->pg(
                'Bagaimana cara yang paling tepat untuk mengetahui apakah isi teks Laporan Hasil Observasi (LHO) yang kita baca sudah benar dan sesuai fakta?',
                [
                    'A' => 'Memercayai seluruh informasi karena teks tersebut menggunakan bahasa baku.',
                    'B' => 'Menilai kebenaran teks berdasarkan pendapat pribadi dan pengalaman sendiri.',
                    'C' => 'Memeriksa kesesuaian informasi dengan objek yang diamati serta membandingkannya dengan sumber tepercaya.',
                    'D' => 'Menganggap teks benar apabila memiliki banyak paragraf dan menggunakan istilah ilmiah.',
                ],
                'C'
            ),

            // PG 18
            $this->pg(
                'Dalam teks Laporan Hasil Observasi (LHO), deskripsi umum merupakan bagian yang berisi ....',
                [
                    'A' => 'Penjelasan terperinci mengenai ciri-ciri dan bagian-bagian objek yang diamati.',
                    'B' => 'Gambaran umum yang memperkenalkan objek, termasuk pengertian, klasifikasi, atau kelompoknya.',
                    'C' => 'Penjelasan mengenai manfaat objek bagi kehidupan manusia.',
                    'D' => 'Pendapat pribadi penulis mengenai objek yang sedang dibahas.',
                ],
                'B'
            ),

            // PG 19
            $this->pg(
                'Artikel ilmiah populer merupakan tulisan yang membahas suatu pengetahuan atau hasil kajian ilmiah dengan menggunakan bahasa yang ....',
                [
                    'A' => 'Sangat formal dan dipenuhi istilah ilmiah yang sulit dipahami pembaca.',
                    'B' => 'Bebas dan bersifat khayalan untuk menghibur pembaca.',
                    'C' => 'Sederhana, komunikatif, dan mudah dipahami oleh masyarakat umum tanpa menghilangkan dasar keilmiahannya.',
                    'D' => 'Persuasif dan bertujuan utama menawarkan barang atau jasa kepada pembaca.',
                ],
                'C'
            ),

            // PG 20
            $this->pg(
                'Usaha yang tepat untuk dipromosikan melalui iklan jasa ditunjukkan oleh nomor ....',
                [
                    'A' => '1 dan 3',
                    'B' => '2 dan 4',
                    'C' => '1 dan 2',
                    'D' => '3 dan 4',
                ],
                'A',
                "Perhatikan beberapa jenis usaha berikut!\n"
                . "1. Bengkel kendaraan bermotor.\n"
                . "2. Penjualan sepatu sekolah.\n"
                . "3. Kursus bahasa Inggris.\n"
                . "4. Penjualan alat tulis."
            ),

            // =====================================================
            // B. PILIHAN GANDA KOMPLEKS (poin 2) - 3 soal (Kompleks 3 dan 4 dilewati: bergambar)
            // =====================================================

            // Kompleks 1: A, B
            $this->kompleks(
                'Berdasarkan teks tersebut, pernyataan yang tepat mengenai isi dan struktur teks LHO adalah ....',
                [
                    'A' => 'Kalimat pertama merupakan bagian pernyataan umum karena memperkenalkan objek yang diamati.',
                    'B' => 'Kalimat terakhir termasuk deskripsi manfaat karena menjelaskan kegunaan rumput teki.',
                    'C' => 'Teks tersebut termasuk teks narasi karena menceritakan pengalaman seseorang menanam rumput teki.',
                    'D' => 'Informasi dalam teks berisi pendapat pribadi penulis tentang tanaman rumput teki.',
                ],
                ['A', 'B'],
                'Rumput teki merupakan salah satu jenis tumbuhan liar yang banyak ditemukan di halaman, kebun, dan lahan terbuka. Tanaman ini memiliki batang berbentuk segitiga, daun panjang dan sempit, serta akar yang membentuk umbi kecil di dalam tanah. Rumput teki memiliki beberapa manfaat, antara lain umbinya secara tradisional dimanfaatkan sebagai bahan obat herbal dan dapat digunakan sebagai bahan penelitian tanaman obat.'
            ),

            // Kompleks 2: B, C
            $this->kompleks(
                'Berdasarkan stimulus tersebut, tindakan yang menunjukkan kegiatan pengamatan secara tepat adalah ....',
                [
                    'A' => 'Mengubah hasil pengamatan agar tanaman terlihat lebih menarik.',
                    'B' => 'Mencatat ciri-ciri tanaman berdasarkan hasil pengamatan langsung.',
                    'C' => 'Menuliskan informasi sesuai fakta yang ditemukan pada objek.',
                    'D' => 'Menambahkan cerita khayalan tentang tanaman cabai agar laporan lebih panjang.',
                ],
                ['B', 'C'],
                'Bu Rina mengamati tanaman cabai di halaman sekolah. Ia menemukan bahwa tanaman cabai memiliki akar tunggang, batang bercabang, daun berwarna hijau, dan buah yang awalnya berwarna hijau kemudian berubah menjadi merah ketika matang. Hasil pengamatan tersebut dicatat secara teratur untuk dijadikan laporan.'
            ),

            // Kompleks 5: C, D
            $this->kompleks(
                'Berdasarkan teks tersebut, pernyataan yang tepat mengenai isi artikel ilmiah populer adalah ....',
                [
                    'A' => 'Artikel berisi cerita khayalan tentang seseorang yang sedang tidur.',
                    'B' => 'Isi artikel hanya berdasarkan perasaan pribadi penulis tanpa informasi yang jelas.',
                    'C' => 'Artikel membahas hubungan antara tidur dan kesehatan manusia.',
                    'D' => 'Informasi disampaikan menggunakan bahasa yang mudah dipahami masyarakat umum.',
                ],
                ['C', 'D'],
                'Tidur merupakan salah satu kebutuhan penting bagi manusia. Saat tidur, tubuh melakukan proses pemulihan setelah menjalani berbagai aktivitas. Kebiasaan tidur yang cukup dapat membantu menjaga konsentrasi dan mendukung kesehatan tubuh. Sebaliknya, kurang tidur dapat menyebabkan seseorang mudah lelah dan sulit berkonsentrasi saat belajar.'
            ),

            // =====================================================
            // C. BENAR / SALAH (poin 3) - 5 soal
            //    [teks pernyataan, true = Benar | false = Salah]
            // =====================================================

            // BS 1: B, S, B
            $this->bs(
                'Lidah buaya merupakan tanaman yang mampu bertahan di lingkungan dengan ketersediaan air terbatas. Daunnya tebal dan mengandung jaringan penyimpan air. Permukaan daun dilapisi lapisan pelindung yang membantu mengurangi penguapan. Tanaman ini sering dibudidayakan di pekarangan rumah karena perawatannya relatif mudah.',
                [
                    ['Ketebalan daun lidah buaya berkaitan dengan kemampuannya bertahan di lingkungan kering.', true],
                    ['Lidah buaya termasuk tanaman yang membutuhkan genangan air secara terus-menerus untuk bertahan hidup.', false],
                    ['Ciri fisik lidah buaya menunjukkan adanya penyesuaian terhadap kondisi lingkungan tempat tumbuhnya.', true],
                ]
            ),

            // BS 2: S, B, B
            $this->bs(
                'Penggunaan telepon pintar oleh murid semakin meningkat seiring perkembangan teknologi. Perangkat tersebut dapat membantu murid mencari informasi, membaca buku digital, dan mengikuti pembelajaran daring. Namun, penggunaan yang berlebihan dapat mengganggu waktu belajar dan waktu istirahat. Oleh sebab itu, penggunaan telepon pintar perlu diatur agar memberikan manfaat yang lebih besar.',
                [
                    ['Telepon pintar tidak dapat dimanfaatkan untuk kegiatan pembelajaran.', false],
                    ['Telepon pintar dapat membantu murid memperoleh informasi.', true],
                    // kalimat di file soal terpotong ("...mengganggu waktu"); dilengkapi dari isi stimulus
                    ['Penggunaan telepon pintar secara berlebihan dapat mengganggu waktu belajar dan waktu istirahat.', true],
                ]
            ),

            // BS 3 (di file kunci tertulis nomor "2" dua kali; baris ke-3 dibaca sebagai nomor 3): B, S, B
            $this->bs(
                "Dalam rangka meningkatkan semangat belajar, OSIS SMP Nusantara membuat slogan yang dipasang di depan setiap ruang kelas. Slogan tersebut berbunyi:\n"
                . "\"DISIPLIN HARI INI, SUKSES DI MASA DEPAN!\"\n"
                . "Slogan itu dibuat untuk mengingatkan murid agar membiasakan diri datang tepat waktu, mengerjakan tugas, dan bertanggung jawab terhadap kewajibannya di sekolah.",
                [
                    ['Penggunaan kalimat singkat dan menarik membuat pesan slogan lebih mudah diingat oleh pembacanya.', true],
                    ['Slogan tersebut termasuk kalimat penawaran yang bertujuan menjual produk kepada murid.', false],
                    ['Slogan tersebut mengandung pesan bahwa kebiasaan disiplin dapat mendukung keberhasilan seseorang pada masa mendatang.', true],
                ]
            ),

            // BS 4: S, B, B
            $this->bs(
                "Sekelompok murid membuat poster kesehatan dengan tulisan:\n"
                . "\"JAUHI ROKOK, SAYANGI DIRIMU!\"\n"
                . "Poster dilengkapi gambar paru-paru sehat dan paru-paru yang rusak akibat kebiasaan merokok. Poster tersebut dipajang di depan ruang UKS agar dapat dibaca seluruh warga sekolah.",
                [
                    ['Poster mengajak murid mencoba merokok agar terlihat dewasa', false],
                    ['Gambar digunakan untuk memperkuat pesan yang disampaikan.', true],
                    ['Poster bertujuan memberikan informasi tentang bahaya merokok.', true],
                ]
            ),

            // BS 5: B, B, S
            $this->bs(
                'Pada hari Jumat, murid kelas VIII melakukan pengamatan terhadap lingkungan sekolah. Mereka menemukan bahwa beberapa bagian halaman ditumbuhi rumput yang cukup tinggi. Di sekitar ruang kelas terdapat tanaman hias dalam pot, tetapi sebagian daunnya tampak menguning. Selain itu, ditemukan beberapa saluran air yang tertutup daun kering dan sampah plastik. Ketika hujan turun, air pada saluran tersebut mengalir lebih lambat dibandingkan saluran yang tidak tertutup sampah.',
                [
                    ['Kondisi saluran air berpotensi menjadi salah satu penyebab terjadinya genangan ketika hujan.', true],
                    ['Daun tanaman yang menguning dapat menjadi petunjuk bahwa kondisi tanaman perlu diperhatikan lebih lanjut.', true],
                    ['Lingkungan sekolah sudah sepenuhnya terawat karena terdapat tanaman hias di sekitar ruang kelas.', false],
                ]
            ),
        ];

        $this->simpan(self::MAPEL, $soal, self::GURU);
    }
}