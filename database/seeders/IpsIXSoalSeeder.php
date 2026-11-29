<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : IPS | Kelas IX | SMP Negeri 01 Namrole
 * Guru  : Wa Ode Syamsia, S.Pd (users.id = 28)
 *
 * Kunci jawaban sesuai file kunci guru, KECUALI PG no. 15 (lihat catatan di soalnya).
 *
 * Jalankan: php artisan db:seed --class=IpsIXSoalSeeder
 */
class IpsIXSoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '197006192005012008';

    public function run(): void
    {
        $this->simpan('IPS', array_merge(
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
            // 1 (D)
            $this->pg(
                'Sustainable Development Goals (SDGs) atau Tujuan Pembangunan Berkelanjutan merupakan kesepakatan pembangunan global yang diinisiasi oleh Perserikatan Bangsa-Bangsa (PBB). Pengertian yang paling tepat mengenai program global ini adalah ....',
                [
                    'Rencana aliansi militer dunia untuk menjaga perdamaian di wilayah konflik internasional',
                    'Perjanjian perdagangan bebas internasional untuk menghapuskan tarif bea cukai antarnegara anggota PBB.',
                    'Program bantuan dana tunai cuma-cuma dari negara maju khusus untuk pembangunan gedung di negara miskin.',
                    'Agenda aksi global untuk menyeimbangkan pertumbuhan ekonomi, keadilan sosial, dan kelestarian lingkungan hingga tahun 2030.',
                ],
                'D'
            ),
            // 2 (B)
            $this->pg(
                'Manakah yang termasuk dalam pilar/dimensi sosial dari pembangunan berkelanjutan?',
                ['1 dan 2', '1 dan 3', '2 dan 4', '3 dan 4'],
                'B',
                "Perhatikan beberapa tujuan global dunia!\n1) Tanpa Kemiskinan\n2) Penanganan Perubahan Iklim\n3) Tanpa Kelaparan\n4) Pertumbuhan ekonomi yang inklusif"
            ),
            // 3 (D)
            $this->pg(
                'Salah satu pilar Tujuan Pembangunan Berkelanjutan adalah pilar ekonomi. Pilar ini menekankan pertumbuhan ekonomi yang berkelanjutan dan merata. Berikut ini yang bukan upaya yang dapat dilakukan berdasarkan pilar ekonomi adalah ....',
                ['peningkatan produktivitas', 'penyediaan lapangan kerja yang berkualitas', 'mengurangi kesenjangan ekonomi', 'menyediakan pendidikan yang berkualitas dan merata'],
                'D'
            ),
            // 4 (B)
            $this->pg(
                'Tindakan nyata yang mencerminkan penerapan dimensi lingkungan dalam pembangunan berkelanjutan adalah ....',
                [
                    'Membagikan subsidi tunai bagi warga miskin',
                    'Melakukan reboisasi hutan yang gundul dan melindungi keanekaragaman hayati',
                    'Meningkatkan ekspor barang tambang mentah',
                    'Membangun pusat perbelanjaan modern di perkotaan',
                ],
                'B'
            ),
            // 5 (C)
            $this->pg(
                'Sebuah perusahaan tambang berencana membuka lahan baru di area hutan yang menjadi habitat berbagai tumbuhan dan hewan langka. Perusahaan tersebut berkomitmen untuk mempekerjakan 5.000 warga desa sekitar dan membantu pembangunan daerah melalui pembayaran pajak. Namun, studi kelayakan menunjukkan bahwa operasional tambang ini akan melenyapkan 40% tutupan hutan di wilayah tersebut. Berdasarkan prinsip Pembangunan Berkelanjutan (SDGs), bagaimana penilaian yang paling tepat terhadap rencana proyek pertambangan tersebut?',
                [
                    'Rencana tersebut sangat baik karena langsung mengentaskan kemiskinan dengan memberi pekerjaan kepada 5.000 warga desa.',
                    'Rencana tersebut baik karena kontribusi pajak perusahaan akan mempercepat pembangunan fasilitas umum di daerah tersebut.',
                    'Rencana tersebut tidak baik karena hilangnya 40% tutupan hutan dan ancaman terhadap spesies langka menciptakan kerusakan ekologis yang tidak sebanding dengan keuntungan ekonomi jangka pendek.',
                    'Rencana tersebut tidak baik kecuali jika perusahaan bersedia melipatgandakan jumlah pekerja lokal menjadi 10.000 orang agar keuntungan ekonominya lebih tinggi.',
                ],
                'C'
            ),
            // 6 (B)
            $this->pg(
                'Banyak negara berkembang masih menghadapi kendala besar dalam menghapus kelaparan (SDGs/TPB). Tantangan struktural yang paling sering menjadi pemicu utama kegagalan pemenuhan pangan di negara berkembang adalah ....',
                [
                    'Kurangnya minat masyarakat terhadap produk pangan impor',
                    'Infrastruktur pertanian yang buruk dan konflik sosial/politik',
                    'Terlalu banyak lahan industri yang dialihkan menjadi sawah',
                    'Tingginya kesadaran masyarakat terhadap program diet sehat',
                ],
                'B'
            ),
            // 7 (D)
            $this->pg(
                'Upaya mitigasi berupa pembangunan tanggul laut, penanaman mangrove, dan kebijakan penurunan emisi karbon untuk menahan laju pemanasan global tersebut merupakan bentuk implementasi dari target ....',
                ['SDGs Tujuan 1 (Tanpa Kemiskinan)', 'SDGs Tujuan 4 (Pendidikan Berkualitas)', 'SDGs Tujuan 10 (Berkurangnya Kesenjangan)', 'SDGs Tujuan 13 (Penanganan Perubahan Iklim)'],
                'D',
                'Akibat pemanasan global, suhu permukaan air laut meningkat dan menyebabkan mencairnya es abadi di kutub. Hal ini memicu kenaikan permukaan air laut (rob) yang mulai menenggelamkan wilayah pesisir pantai dan pulau-pulau kecil di berbagai negara berkembang.'
            ),
            // 8 (C)
            $this->pg(
                'Sebuah desa wisata pantai mengalami penurunan jumlah pengunjung akibat banyaknya sampah plastik yang berserakan di sepanjang garis pantai. Sampah tersebut berasal dari sisa makanan wisatawan serta limbah rumah tangga warga sekitar yang dibuang sembarangan hingga terbawa arus laut. Sebagai generasi muda yang memahami prinsip SDGs, rancangan gagasan aksi nyata yang paling tepat dan berkelanjutan untuk mengatasi pencemaran di atas adalah ....',
                [
                    'Mengubur seluruh sampah plastik ke dalam pasir pantai agar pemandangan kembali bersih dengan cepat.',
                    'Membakar semua sampah plastik di tepi pantai setiap sore hari agar tidak menumpuk.',
                    'Mendirikan bank sampah desa, menyediakan tempat sampah pilah, dan membuat regulasi larangan plastik sekali pakai.',
                    'Menutup pantai dari seluruh aktivitas pariwisata secara permanen agar tidak ada sampah lagi.',
                ],
                'C'
            ),
            // 9 (C)  -- stimulus di dokumen asli berupa GAMBAR; teksnya saya tulis ulang dari gambar
            $this->pg(
                'Berdasarkan studi kasus tersebut, evaluasi manakah yang paling tepat mengenai hubungan antara Tujuan 1 (Tanpa Kemiskinan) dan Tujuan 4 (Pendidikan Berkualitas)?',
                [
                    'Keberhasilan Tujuan 4 sama sekali tidak dipengaruhi oleh Tujuan 1 karena sekolah sudah digratiskan oleh pemerintah.',
                    'Kebijakan sekolah gratis sudah sepenuhnya menyelesaikan masalah pendidikan, sehingga kegagalan program tersebut murni karena kurangnya motivasi belajar dari siswa.',
                    'Program Tujuan 4 gagal mencapai target optimal karena pemerintah mengabaikan intervensi akar masalah pada Tujuan 1, yaitu kerentanan ekonomi keluarga.',
                    'Fokus pemenuhan Tujuan 1 harus dihentikan sementara agar anggaran negara dapat dialihkan seluruhnya untuk menyokong sarana fisik Tujuan 4.',
                ],
                'C',
                'Di suatu wilayah pinggiran kota Namrole, pemerintah setempat meluncurkan program Sekolah Gratis untuk jenjang SD hingga SMA demi menyukseskan TPB Tujuan 4 (Pendidikan Berkualitas). Namun, setelah tiga tahun berjalan, angka putus sekolah di wilayah tersebut tetap tinggi. Hasil evaluasi lapangan menunjukkan bahwa sebagian besar anak dari keluarga miskin (Tujuan 1) terpaksa berhenti sekolah bukan karena biaya SPP, melainkan karena harus bekerja membantu orang tua mereka mengumpulkan barang bekas untuk memenuhi kebutuhan makan sehari-hari.'
            ),
            // 10 (D)
            $this->pg(
                'Meskipun didukung oleh berbagai negara, lembaga, dan forum, pelaksanaan TPB pada tingkat global tetap menghadapi hambatan dan tantangan. Berikut ini yang tidak termasuk hambatan pelaksanaan TPB pada tingkat global adalah ....',
                [
                    'Minimnya partisipasi dari berbagai negara yang terlibat',
                    'Adanya perubahan iklim dan degradasi ekosistem',
                    'Adanya ketimpangan distribusi sumber daya',
                    'Tingginya laju urbanisasi',
                ],
                'D'
            ),
            // 11 (C)
            $this->pg(
                'Jika Anda menjadi Faiz, argumen berbasis pembangunan berkelanjutan dan keberlanjutan budaya manakah yang paling tepat dan logis untuk meyakinkan pengelola kantin?',
                [
                    'Menjelaskan bahwa hidangan tradisional pasti langsung viral karena semua remaja pada dasarnya lebih menyukai makanan kuno daripada makanan modern.',
                    'Menyarankan pengelola kantin untuk menghapus seluruh jajanan cepat saji secara sepihak tanpa memikirkan kerugian finansial kantin demi memaksakan kelestarian budaya.',
                    'Memaparkan potensi modifikasi penyajian kuliner lokal agar lebih modern, sekaligus menekankan manfaat pengurangan sampah kemasan plastik dan dukungan pada bahan baku lokal.',
                    'Mengusulkan agar harga kuliner tradisional dibuat sangat mahal agar terkesan mewah dan menaikkan gengsi remaja yang membelinya.',
                ],
                'C',
                'Di kantin sekolah, menu yang tersedia didominasi oleh jajanan cepat saji dan berbagai minuman dalam kemasan. Faiz memiliki ide untuk mengajukan kepada pengelola kantin agar menambahkan menu kuliner khas daerah setempat. Akan tetapi, pengelola kantin merasa ragu karena beranggapan bahwa hidangan tradisional tersebut kurang diminati remaja.'
            ),
            // 12 (A)
            $this->pg(
                'Pada pembelajaran IPS, murid bernama Mifta menjelaskan kepada teman-temannya bahwa Teori Yunan merupakan salah satu teori yang menjelaskan asal-usul nenek moyang bangsa Indonesia berasal dari Yunan, Cina Selatan, kemudian melakukan perpindahan menuju wilayah Indonesia. Setelah menyimak video yang ditayangkan, ia menyadari bahwa teori tersebut perlu dipelajari bersama teori-teori lainnya berdasarkan bukti sejarah. Kesimpulan yang paling tepat dari cerita tersebut adalah ....',
                [
                    'Teori Yunnan menjelaskan bahwa nenek moyang bangsa Indonesia berasal dari Yunan',
                    'Teori Yunnan menjelaskan bahwa nenek moyang bangsa Indonesia berasal dari Eropa',
                    'Teori Yunnan menjelaskan bahwa nenek moyang bangsa Indonesia berasal dari Australia',
                    'Teori Yunnan menjelaskan bahwa nenek moyang bangsa Indonesia berasal dari Afrika',
                ],
                'A'
            ),
            // 13 (A)
            $this->pg(
                'Dalam sebuah penelitian, ditemukan adanya kesamaan rumpun bahasa antara masyarakat Taiwan, Filipina, dan Indonesia. Para peneliti menghubungkan kesamaan tersebut dengan perpindahan penutur bahasa Austronesia dari Taiwan menuju wilayah Indonesia. Teori yang menjelaskan peristiwa tersebut adalah ....',
                ['Teori Out of Taiwan', 'Teori Nusantara', 'Teori Yunnan', 'Teori Brahmana'],
                'A'
            ),
            // 14 (A)
            $this->pg(
                'Dalam kegiatan presentasi, kelompok Alya menyimpulkan bahwa jalur migrasi melalui Semenanjung Malaya dan Filipina menunjukkan bahwa nenek moyang bangsa Indonesia melakukan perpindahan secara bertahap. Perjalanan tersebut turut memengaruhi persebaran penduduk dan perkembangan kebudayaan di berbagai wilayah Indonesia. Berdasarkan cerita tersebut, dampak penting dari proses migrasi nenek moyang adalah ....',
                [
                    'Terbentuknya persebaran penduduk dan keragaman budaya di Indonesia',
                    'Hilangnya seluruh kebudayaan lokal masyarakat Indonesia',
                    'Berkurangnya seluruh hubungan antarpulau',
                    'Terhentinya perkembangan kehidupan masyarakat',
                ],
                'A'
            ),
            // 15  // ? Kunci di file guru: A (Deutro Melayu). Menurut materi, kapak persegi dan kapak lonjong
            //           (kebudayaan batu/Neolitikum) dikaitkan dengan PROTO Melayu (opsi B), sedangkan
            //           Deutro Melayu dikaitkan dengan kebudayaan logam (soal no. 16). Dipakai B; konfirmasi guru.
            $this->pg(
                'Sekelompok manusia datang ke wilayah Nusantara pada masa prasejarah. Mereka membawa kebudayaan alat-alat batu yang sudah diasah. Salah satu peninggalan kebudayaan yang berkaitan dengan kelompok tersebut adalah kapak persegi dan kapak lonjong. Kelompok manusia yang dimaksud adalah ....',
                ['Deutro Melayu', 'Proto Melayu', 'Homo erectus', 'Homo sapiens'],
                'B'
            ),
            // 16 (C)
            $this->pg(
                'Dalam sebuah museum, siswa melihat berbagai peninggalan masa prasejarah berupa kapak corong, nekara, dan benda-benda dari perunggu. Peninggalan tersebut berkaitan dengan perkembangan kebudayaan logam di Nusantara. Kelompok yang sering dikaitkan dengan perkembangan kebudayaan tersebut dalam teori migrasi Melayu adalah ....',
                ['Proto Melayu', 'Melanesoid', 'Deutro Melayu', 'Homo erectus'],
                'C'
            ),
            // 17 (A)
            $this->pg(
                'Sebuah keluarga dari suku Bugis melakukan perjalanan menggunakan kapal menuju wilayah Maluku untuk mencari kehidupan yang lebih baik. Setelah menetap, mereka berinteraksi dengan masyarakat setempat dan memperkenalkan kebudayaan daerah asalnya. Peristiwa tersebut menunjukkan bahwa ....',
                [
                    'Perpindahan penduduk dapat menyebabkan persebaran budaya',
                    'Perpindahan penduduk menghilangkan semua budaya daerah',
                    'Masyarakat tidak boleh berpindah tempat',
                    'Semua daerah memiliki kebudayaan yang sama',
                ],
                'A'
            ),
            // 18 (D)
            $this->pg(
                'Di lingkungan SMP Negeri 01 Namrole terdapat siswa yang berasal dari berbagai daerah di Indonesia. Mereka memiliki bahasa dan kebiasaan yang berbeda. Meskipun demikian, mereka tetap bekerja sama dalam kegiatan kelompok dan saling menghargai. Sikap yang tepat untuk menjaga persatuan dalam keberagaman adalah ....',
                [
                    'Memaksakan kebudayaan sendiri kepada orang lain',
                    'Menganggap suku sendiri lebih baik',
                    'Menghindari teman yang berbeda daerah',
                    'Menghormati perbedaan dan bekerja sama',
                ],
                'D'
            ),
            // 19 (B)
            $this->pg(
                'Tanggal 10 November kita memperingati Hari Pahlawan. Sekolah mengadakan kegiatan pameran budaya yang menampilkan keberagaman masyarakat Indonesia, termasuk budaya Papua, Maluku, Jawa, Sulawesi, dan Sumatera. Sebagian siswa menganggap bahwa perbedaan asal-usul penduduk dapat menjadi alasan untuk membatasi pergaulan. Sikap yang sebaiknya dilakukan adalah ....',
                [
                    'Mengelompokkan murid berdasarkan asal-usulnya',
                    'Menghargai perbedaan dan kerja sama tanpa membeda-bedakan latar belakang',
                    'Mengutamakan kelompok yang dianggap lebih unggul',
                    'Menghindari kegiatan bersama kelompok lain',
                ],
                'B'
            ),
            // 20 (B)
            $this->pg(
                'Pada zaman dahulu, sekelompok manusia hidup berpindah-pindah dari satu tempat ke tempat lain. Mereka mencari makanan dengan berburu hewan dan mengumpulkan buah-buahan serta umbi-umbian yang tersedia di alam. Berdasarkan cerita tersebut, pola kehidupan masyarakat pada masa itu disebut ....',
                ['Masa bercocok tanam', 'Masa berburu dan meramu', 'Masa perundagian', 'Masa perdagangan'],
                'B'
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 1 (A, C)
            $this->kompleks(
                'Sebuah perusahaan membuka kegiatan industri di wilayah pesisir. Kegiatan tersebut memberikan lapangan pekerjaan bagi masyarakat, tetapi limbah produksinya mulai mencemari laut dan mengganggu kehidupan nelayan. Masyarakat meminta perusahaan memperbaiki pengelolaan limbah agar kegiatan ekonomi tetap berjalan tanpa merusak lingkungan.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Perusahaan perlu mengelola limbah agar tidak mencemari laut',
                    'Pencemaran laut merupakan dampak yang harus diterima masyarakat demi pembangunan',
                    'Pembangunan ekonomi harus memperhatikan kelestarian lingkungan',
                    'Keuntungan ekonomi lebih penting daripada keselamatan lingkungan',
                ],
                ['A', 'C']
            ),
            // 2 (B, C)
            $this->kompleks(
                'Masyarakat di sebuah wilayah mengalami kesulitan mendapatkan air bersih. Sebagian warga menggunakan air sungai yang tercemar sampah rumah tangga untuk memenuhi kebutuhan sehari-hari. Kondisi tersebut berpotensi menimbulkan gangguan kesehatan. Pemerintah bersama masyarakat melakukan pembangunan sarana air bersih, memperbaiki sanitasi, dan mengadakan kegiatan menjaga kebersihan lingkungan.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Membuang sampah ke sungai merupakan tindakan yang dapat menjaga ketersediaan air bersih',
                    'Penyediaan sarana air bersih dapat meningkatkan kualitas kesehatan masyarakat',
                    'Sanitasi yang layak merupakan salah satu indikator penting pembangunan berkelanjutan',
                    'Air sungai yang tercemar tetap aman digunakan tanpa pengolahan',
                ],
                ['B', 'C']
            ),
            // 3 (A, C)
            $this->kompleks(
                'Dalam beberapa tahun terakhir, masyarakat di suatu daerah mengalami perubahan cuaca yang tidak menentu. Musim kemarau berlangsung lebih panjang, sedangkan hujan lebat dapat menyebabkan banjir. Kondisi tersebut berdampak pada pertanian, ketersediaan air, dan kehidupan masyarakat. Untuk mengurangi dampaknya, masyarakat melakukan penghijauan, menghemat energi, mengurangi pembakaran sampah, dan menjaga kelestarian hutan.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Melakukan penghijauan merupakan salah satu tindakan yang mendukung upaya menghadapi perubahan iklim',
                    'Pembakaran sampah secara terbuka merupakan cara terbaik mengurangi pencemaran udara',
                    'Menghemat penggunaan energi dapat mendukung pengurangan emisi gas rumah kaca',
                    'Kerusakan hutan tidak memiliki hubungan dengan perubahan iklim',
                ],
                ['A', 'C']
            ),
            // 4 (A, B)
            $this->kompleks(
                'Di lingkungan sekolah, murid menemukan banyak sampah plastik yang mencemari halaman dan saluran air. Mereka kemudian mengadakan kegiatan pemilahan sampah, mengurangi penggunaan plastik sekali pakai, dan membuat tempat sampah terpisah.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Mengurangi plastik sekali pakai merupakan bentuk kepedulian terhadap lingkungan',
                    'Pemilahan sampah dapat membantu mengurangi pencemaran lingkungan',
                    'Membuang sampah ke sungai merupakan tindakan yang mendukung SDGs',
                    'Pengelolaan sampah tidak berkaitan dengan pembangunan berkelanjutan',
                ],
                ['A', 'B']
            ),
            // 5 (A, C)
            $this->kompleks(
                'Dalam kegiatan presentasi, kelompok Budi menyampaikan bahwa Teori Yunan merupakan salah satu teori yang menjelaskan asal-usul nenek moyang bangsa Indonesia. Namun, kelompok lain mengingatkan bahwa terdapat teori-teori lain dan perkembangan penelitian sejarah serta arkeologi dapat memberikan pemahaman baru mengenai asal-usul penduduk Indonesia.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                [
                    'Teori Yunan merupakan salah satu teori yang membahas asal-usul nenek moyang bangsa Indonesia',
                    'Teori Yunan merupakan satu-satunya teori yang tidak boleh diperdebatkan',
                    'Pendapat mengenai asal-usul nenek moyang perlu dikaji berdasarkan bukti sejarah dan penelitian ilmiah',
                    'Penelitian sejarah tidak diperlukan untuk memahami asal-usul nenek moyang bangsa Indonesia',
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
                'Desa Jaya Bakti memiliki sejumlah keluarga yang masih mengalami kesulitan ekonomi. Pemerintah desa kemudian mengadakan pelatihan keterampilan, memberikan bantuan modal usaha kepada masyarakat, dan membantu anak-anak dari keluarga kurang mampu agar tetap dapat bersekolah.',
                [
                    ['Memberikan bantuan modal usaha dapat membantu masyarakat mengembangkan kegiatan ekonomi.', true],
                    ['Mengatasi kemiskinan hanya dapat dilakukan dengan memberikan uang tanpa perlu pemberdayaan masyarakat.', false],
                    ['Pelatihan keterampilan merupakan salah satu upaya meningkatkan kemampuan masyarakat untuk memperoleh penghasilan.', true],
                ]
            ),
            // 2 : S, B, B
            $this->bs(
                'SMP Negeri FenakFafa berada di daerah yang memiliki keterbatasan fasilitas pendidikan. Untuk meningkatkan kualitas pembelajaran, sekolah menyediakan buku bacaan serta memberikan kesempatan yang sama kepada seluruh siswa untuk mengikuti pembelajaran.',
                [
                    ['Pendidikan berkualitas hanya diperuntukkan bagi siswa yang memiliki prestasi akademik tinggi.', false],
                    ['Kegiatan literasi data meningkatkan kemampuan membaca dan pengetahuan peserta didik.', true],
                    ['Memberikan kesempatan belajar yang sama merupakan salah satu bentuk dukungan terhadap pendidikan berkualitas.', true],
                ]
            ),
            // 3 : S, B, B
            $this->bs(
                'Pada masa lampau, nenek moyang bangsa Indonesia melakukan perjalanan melalui jalur barat dan jalur timur. Mereka berpindah dari wilayah Asia menuju kepulauan Nusantara dengan memanfaatkan jalur darat maupun laut. Perpindahan tersebut menyebabkan manusia menyebar ke berbagai pulau di Indonesia.',
                [
                    ['Persebaran nenek moyang bangsa Indonesia hanya terjadi di Pulau Jawa.', false],
                    ['Perpindahan nenek moyang menyebabkan penduduk tersebar ke berbagai wilayah Nusantara.', true],
                    ['Jalur migrasi nenek moyang bangsa Indonesia berkaitan dengan wilayah Asia Tenggara.', true],
                ]
            ),
            // 4 : B, S, B
            $this->bs(
                'Indonesia memiliki keberagaman suku bangsa, bahasa daerah, adat istiadat, dan kebudayaan. Salah satu faktor yang memengaruhi keberagaman tersebut adalah proses persebaran dan interaksi antarkelompok masyarakat sejak masa lampau. Keberagaman ini menjadi kekayaan bangsa yang harus dijaga.',
                [
                    ['Keberagaman suku dan budaya Indonesia merupakan salah satu kekayaan bangsa yang perlu dilestarikan.', true],
                    ['Persebaran nenek moyang tidak memiliki hubungan dengan keberagaman masyarakat Indonesia.', false],
                    ['Interaksi antarkelompok masyarakat dapat menyebabkan terjadinya pertukaran budaya dan kebiasaan.', true],
                ]
            ),
            // 5 : B, S, B
            $this->bs(
                'Nenek moyang bangsa Indonesia memiliki berbagai aktivitas kehidupan untuk memenuhi kebutuhan sehari-hari. Mereka melakukan kegiatan berburu, meramu, bercocok tanam, beternak, menangkap ikan, serta membuat berbagai peralatan dari batu dan logam. Perkembangan aktivitas tersebut menunjukkan perubahan pola kehidupan manusia dari masa ke masa.',
                [
                    ['Aktivitas bercocok tanam membantu nenek moyang memenuhi kebutuhan pangan.', true],
                    ['Nenek moyang bangsa Indonesia tidak mengenal kegiatan berburu dan meramu.', false],
                    ['Perkembangan teknologi peralatan membantu meningkatkan kemampuan manusia dalam memenuhi kebutuhan hidup.', true],
                ]
            ),
        ];
    }
}