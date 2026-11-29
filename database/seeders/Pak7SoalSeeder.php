<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Pendidikan Agama Kristen & Budi Pekerti Kelas VII.
 * Sumber : FORMAT_SOAL_SUMATIF_AKHIR_SEMERTER_GANJIL_2026_2027_PAK_Kelas_VII__Yulita_Huwae__2_.docx
 *
 * PERHATIAN: file kunci jawaban TIDAK dikirim. Semua kunci di seeder ini adalah jawaban yang benar
 * menurut isi soal (hasil analisis, bukan kunci guru). Soal yang kuncinya kurang pasti diberi komentar
 * "TEBAKAN". Mohon cocokkan dengan kunci asli guru sebelum dipakai ujian.
 *
 * Jalankan: php artisan db:seed --class=Pak7SoalSeeder
 */
class Pak7SoalSeeder extends BaseSoalSeeder
{
    // sesuai mapel.nama di database (di dokumen sumber tertulis "PAK Dan Budi Pekerti")
    private const MAPEL = "Pendidikan Agama Kristen & Budi Pekerti";

    // users.username (role guru, aktif). Di dump: Yulita Huwae, S.Pd.K., Gr. (id 34).
    private const GURU  = '1984070720150420011';

    public function run(): void
    {
        $this->simpan(self::MAPEL, array_merge(
            $this->pilihanGanda(),
            $this->pilihanGandaKompleks(),
            $this->benarSalah()
        ), self::GURU);
    }

    private function pilihanGanda(): array
    {
        return [
            // 1
            $this->buatPg("Allah disebut sebagai pembaharu hidup manusia karena Allah ....", [
                "Membiarkan manusia hidup dalam kesalahan",
                "Memberikan kesempatan kepada manusia untuk berubah menjadi lebih baik",
                "Menghukum setiap orang tanpa memberikan pengampunan",
                "Membiarkan manusia melakukan apa saja",
            ], 'B', "Orang Kristen sangat diberkati oleh Allah, sehingga mereka selalu sukses dan berhasil dalam hidupnya. Hidup dalam aman, tenteram dan sukacita. Hal tersebut karena pertolongan Allah saja."),

            // 2
            $this->buatPg("Sebagai orang yang telah mengalami pembaharuan hidup di dalam Kristus, sikap yang seharusnya ditunjukkan ketika menghadapi persoalan adalah ....", [
                "Bersikap sombong dan suka memusuhi orang lain",
                "Bersikap egois dan tidak peduli terhadap sesama",
                "Menunjukkan sikap penuh kasih, sabar dan suka mengampuni",
                "Membiasakan diri berbohong dan menipu orang lain",
            ], 'C', "Dalam kehidupan sehari-hari, setiap orang pasti menghadapi berbagai persoalan dan tantangan hidup."),

            // 3
            $this->buatPg("Setiap orang yang telah mengalami pembaharuan hidup dalam Kristus akan menunjukkan sikap ....", [
                "Sombong dan suka memusuhi orang lain",
                "Egois dan tidak peduli kepada sesama",
                "Penuh kasih, sabar dan suka mengampuni",
                "Suka berbohong dan menipu",
            ], 'C', "Setiap orang tidak terlepas dari persoalan atau masalah hidup."),

            // 4
            $this->buatPg("Peran Roh Kudus dalam pembaharuan hidup manusia adalah ....", [
                "Menuntun manusia hidup sesuai kehendak Allah",
                "Membimbing manusia melakukan kejahatan",
                "Membuat manusia menjadi sombong",
                "Menjauhkan manusia dari kebaikan",
            ], 'A', "Ada beberapa orang yang kecewa kepada Tuhan, sebab ia merasa sudah rajin beribadah tetapi masih saja mendapatkan masalah dan tekanan hidup yang berat."),

            // 5
            $this->buatPg("Perubahan sikap Gabriel menunjukkan bahwa ....", [
                "Gabriel ingin mendapatkan pujian dari guru",
                "Gabriel ingin menjadi siswa paling terkenal",
                "Gabriel takut kepada teman-temannya",
                "Gabriel sedang mengalami pembaruan hidup",
            ], 'D', "Gabriel dahulu dikenal sebagai siswa yang suka berbohong dan menyontek. Setelah mengikuti pembelajaran Agama Kristen, Gabriel mulai menyadari kesalahannya. Ia berusaha berkata jujur dan mengerjakan tugas sendiri."),

            // 6
            $this->buatPg("Perilaku yang mencerminkan iman tersebut adalah ....", [
                "Membantu teman yang mengalami kesulitan",
                "Memusuhi teman yang berbeda pendapat",
                "Mengabaikan tugas sekolah",
                "Menyebarkan berita bohong",
            ], 'A', "Sebagai orang Kristen, iman kepada Tuhan hendaknya diwujudkan melalui sikap dan tindakan dalam kehidupan sehari-hari."),

            // 7
            $this->buatPg("Salah satu buah Roh yang disebutkan dalam Kitab Galatia 5:22-23 adalah ....", [
                "Kesombongan",
                "Kebencian",
                "Kasih",
                "Karma",
            ], 'C', "Setiap orang yang mengalami pembaharuan hidup di dalam Kristus diharapkan menunjukkan buah-buah Roh melalui sikap dan perilakunya sehari-hari."),

            // 8
            $this->buatPg("Berikut ini yang merupakan bukti Pemeliharaan Allah terhadap seluruh ciptaan adalah ....", [
                "Allah membiarkan manusia menjalani hidup sendiri",
                "Allah menjaga serta mencukupkan kebutuhan hidup manusia",
                "Allah hanya memelihara orang yang kaya",
                "Allah hanya menolong manusia yang tidak pernah melakukan kesalahan",
            ], 'B', "Setiap hari manusia menikmati berbagai berkat dari Allah. Allah memberikan kehidupan, kesehatan, makanan, minuman dan lingkungan alam yang dapat dimanfaatkan untuk memenuhi kebutuhan hidup. Walaupun manusia menghadapi berbagai kesulitan, Allah tetap menyertai dan memelihara kehidupan manusia."),

            // 9. TEBAKAN: tidak ada file kunci; "dimulai dari" dibaca sebagai yang paling awal (taman Eden).
            $this->buatPg("Beberapa bukti pemeliharaan Allah terhadap seluruh ciptaan dimulai dari ....", [
                "Setelah peristiwa air bah, Allah menyelamatkan Nuh dan keluarganya",
                "Allah mengutus Yesus Kristus untuk menebus dosa-dosa manusia",
                "Sekarang ini Allah tetap memelihara kehidupan manusia",
                "Allah menempatkan manusia di taman Eden",
            ], 'D'),

            // 10
            $this->buatPg("Berdasarkan cerita tersebut, bukti pemeliharaan Allah yang dialami Gracia adalah ....", [
                "Keberhasilan hanya diperoleh melalui kekayaan",
                "Allah memelihara manusia melalui keluarga dan sesama",
                "Manusia harus menyelesaikan semua masalah sendiri",
                "Pertolongan orang lain tidak memiliki arti",
            ], 'B', "Gracia berasal dari keluarga sederhana. Setiap hari orang tuanya bekerja keras untuk memenuhi kebutuhan keluarga. Gracia juga mendapat dukungan dari guru dan teman-temannya ketika mengalami kesulitan belajar."),

            // 11
            $this->buatPg("Tugas utama manusia sebagai mandataris Allah adalah ....", [
                "Membuat Gereja dan memimpin ibadah sendiri",
                "Menjenguk orang-orang sakit di mana pun dirawat",
                "Membuat penampungan sampah dan drainase",
                "Mengelola dan melestarikan alam semesta",
            ], 'D', "Bekerja juga berarti memperhatikan dan menolong orang lain. Jika manusia tidak mau bekerja maka ia akan mengalami kebosanan hidup, kehilangan harga diri, kehilangan hubungan baik dengan orang lain, akan mengalami depresi dan kemiskinan."),

            // 12
            $this->buatPg("Belajar dari kejadian para tokoh dalam Alkitab tersebut, kita dapat memahami bahwa ....", [
                "Cara Tuhan menolong manusia, tidak mampu kita selami",
                "Tuhan berkuasa menolong orang yang dikasihi-Nya saja",
                "Semua orang yang sakit kanker akan mengalami kesembuhan",
                "Pertolongan Tuhan hanya secara kebetulan saja",
            ], 'A', "Kita belajar dari tokoh-tokoh dalam Alkitab yang hidupnya dipelihara oleh Allah secara ajaib, dahsyat dan tidak dapat dipikir dengan logika. Pertolongan Allah memang kadang tidak dapat dipandang dari sudut ilmu pengetahuan dan logika."),

            // 13
            $this->buatPg("Sebagai ungkapan syukur atas pemeliharaan Allah melalui alam, tindakan yang tepat dilakukan oleh manusia adalah ....", [
                "Menebang pohon secara sembarangan",
                "Membuang sampah ke sungai",
                "Menjaga kebersihan serta melestarikan lingkungan",
                "Menggunakan sumber daya alam secara berlebihan",
            ], 'C'),

            // 14
            $this->buatPg("Memaafkan seseorang dengan tulus hati, membebaskan seseorang dari beban rasa bersalah serta tidak mengungkit-ungkit lagi kesalahannya, merupakan pengertian dari ....", [
                "Mengadili",
                "Mengasihi",
                "Menghiasi",
                "Mengampuni",
            ], 'D'),

            // 15
            $this->buatPg("Berikut ini dampak positif dari pengampunan yang tulus adalah ....", [
                "Membangun permusuhan",
                "Merekatkan hubungan yang rusak",
                "Menumpuk beban",
                "Memperbaiki kesalahan",
            ], 'B', "Mengampuni orang lain harus dilakukan dengan hati yang tulus dan penuh kasih, bukan hanya perkataan."),

            // 16
            $this->buatPg("Selain itu, sikap tersebut juga dapat mengakibatkan ....", [
                "Penderitaan mental serta rohani",
                "Bebas dari segala dosa",
                "Dipuji oleh teman-temannya",
                "Dihormati oleh teman-temannya",
            ], 'A', "Sikap tidak mau mengampuni kesalahan orang lain dapat menimbulkan akar kepahitan dalam diri seseorang."),

            // 17
            $this->buatPg("Berdasarkan cerita tersebut kita dapat memahami bahwa mengampuni bukan berarti menghapuskan peristiwa yang telah terjadi, melainkan menjadikan peristiwa tersebut sebagai ....", [
                "Pelajaran agar tidak jatuh pada peristiwa yang sama",
                "Alat bantu untuk menentukan kesalahan orang lain",
                "Peringatan yang abadi atas kesalahan orang lain",
                "Ancaman bagi diri sendiri agar lebih selektif memilih teman",
            ], 'A', "Aprilia adalah seorang pemain sepak bola putri yang terkenal dan pernah mendapatkan kesempatan bermain untuk tim Nasional. Dalam sebuah pertandingan, Aprilia dipercaya melakukan tendangan penalti, tetapi tendangannya gagal sehingga membuat timnya kehilangan peluang mencetak gol. Meskipun demikian, teman-teman satu timnya tidak menyalahkan atau menghukumnya. Pada pertandingan berikutnya Aprilia kembali diberi kesempatan untuk melakukan tendangan penalti dan berhasil mencetak gol sehingga membawa kemenangan bagi timnya."),

            // 18
            $this->buatPg("Perilaku yang mencerminkan teladan Yesus dalam mengampuni ditunjukkan dengan nomor ....", [
                "1 dan 2",
                "1 dan 3",
                "2 dan 4",
                "3 dan 4",
            ], 'B', "Perhatikan perilaku berikut!\n1. Memaafkan teman yang bersalah\n2. Menyimpan dendam kepada orang lain\n3. Meminta maaf ketika melakukan kesalahan\n4. Membalas kejahatan dengan kejahatan"),

            // 19
            $this->buatPg("Sikap yang sebaiknya dilakukan oleh Joel adalah ....", [
                "Mengambil barang milik temannya sebagai balasan",
                "Memutuskan persahabatan selamanya",
                "Menyebarkan keburukan temannya",
                "Mengampuni serta berbicara baik-baik",
            ], 'D', "Joel merasa sakit hati karena temannya mengambil pensil tanpa izin. Ia kemudian mengingat ajaran Yesus tentang kasih dan pengampunan."),

            // 20
            $this->buatPg("Salah satu ajaran penting yang terkandung dalam doa tersebut adalah mengajarkan manusia untuk ....", [
                "Meminta kekayaan sebanyak-banyaknya",
                "Membalas orang yang menyakiti kita",
                "Mengampuni orang yang bersalah kepada kita",
                "Menjauhi orang yang membutuhkan pertolongan",
            ], 'C', "Dalam Injil Lukas 11:1-13, Tuhan Yesus mengajarkan Doa Bapa Kami kepada murid-murid-Nya."),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 21) -> ABD. TEBAKAN: tidak ada file kunci; menurut cerita A, B, dan D semuanya perubahan yang dilakukan Dani (soal minta 2).
            $this->buatKompleks("Berdasarkan stimulus di atas, pilihlah 2 jawaban yang benar, bentuk perubahan hidup yang dilakukan oleh Dani yaitu ....", [
                "Mengakui kesalahan dan meminta maaf",
                "Menjadi rajin dan bertanggung jawab dalam belajar",
                "Tetap mengejek teman yang dianggap lemah",
                "Mengembangkan kebiasaan berdoa",
            ], 'ABD', "Dani adalah seorang siswa kelas VII yang dahulu sering berbohong, malas belajar dan suka mengejek teman. Suatu hari dalam pelajaran Pendidikan Agama Kristen, Dani belajar bahwa Allah mengasihi manusia dan memberikan kesempatan untuk berubah. Dani mulai berdoa, membaca Alkitab, meminta maaf kepada teman-temannya, serta belajar dengan rajin. Perlahan-lahan, perilaku Dani menjadi lebih baik."),

            // K2 (soal 22) -> AC
            $this->buatKompleks("Berdasarkan cerita tersebut, pilihlah 2 tindakan yang menunjukkan bahwa Zakheus mengalami pembaharuan hidup adalah ....", [
                "Menyadari kesalahan dan bertobat dari perbuatannya",
                "Tetap mengambil uang orang lain demi keuntungan pribadi",
                "Mengembalikan uang kepada orang yang pernah dirugikannya",
                "Menjauhi Yesus karena takut kehilangan kekayaan",
            ], 'AC', "Zakheus adalah seorang pemungut cukai yang dikenal suka mengambil uang lebih banyak dari masyarakat. Banyak orang tidak menyukainya karena perbuatannya. Namun, ketika Yesus datang ke kotanya, Zakheus berusaha melihat-Nya. Yesus kemudian datang ke rumah Zakheus. Pertemuan itu mengubah hidup Zakheus. Ia menyadari kesalahannya dan berjanji memberikan setengah hartanya kepada orang miskin serta mengembalikan empat kali lipat kepada orang yang pernah diperasnya."),

            // K3 (soal 23) -> AD
            $this->buatKompleks("Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang menunjukkan arti pemeliharaan Allah adalah ....", [
                "Allah memberikan kehidupan dan menjaga manusia setiap hari",
                "Pemeliharaan Allah hanya diberikan kepada orang kaya",
                "Manusia dapat hidup tanpa pertolongan Allah",
                "Allah menyertai manusia dalam menjalani kehidupannya",
            ], 'AD', "Setiap pagi, keluarga Almendo bangun dan memulai aktivitas dengan berdoa. Ayahnya bekerja untuk memenuhi kebutuhan keluarga, ibunya menyiapkan makanan, sedangkan Almendo dan adiknya pergi ke sekolah. Mereka menyadari bahwa kesehatan, makanan, keluarga, dan kesempatan untuk belajar merupakan berkat dari Tuhan. Mereka percaya bahwa Allah selalu memelihara kehidupan manusia melalui berbagai cara."),

            // K4 (soal 24) -> BC
            $this->buatKompleks("Berdasarkan cerita tersebut, pilihlah 2 sikap Yesus yang patut diteladani adalah ....", [
                "Membalas kejahatan dengan kejahatan",
                "Mendoakan orang yang melakukan kesalahan",
                "Mengampuni orang yang melakukan kesalahan",
                "Menyimpan dendam terhadap orang lain",
            ], 'BC', "Ketika Yesus disalibkan, Ia mengalami penderitaan yang sangat berat. Meskipun demikian, Yesus tidak membalas kejahatan orang-orang yang menyakiti-Nya. Sebaliknya, Yesus berdoa kepada Bapa agar mengampuni mereka karena mereka tidak mengetahui apa yang mereka perbuat. Sikap Yesus menunjukkan kasih dan pengampunan yang luar biasa kepada manusia."),

            // K5 (soal 25) -> BD
            $this->buatKompleks("Berdasarkan stimulus di atas, pilihlah 2 perilaku Jhony yang menunjukkan sikap hidup dalam pengampunan adalah ....", [
                "Mengulangi perbuatannya karena merasa tidak bersalah",
                "Mengakui kesalahan serta meminta maaf kepada adiknya",
                "Menyadari kesalahan yang telah dilakukan serta mengulanginya lagi",
                "Berusaha memperbaiki hubungan dengan adiknya",
            ], 'BD', "Jhony pernah bertengkar dengan adiknya karena berebut mainan. Dalam pertengkaran tersebut, Jhony mengucapkan kata-kata kasar yang membuat adiknya menangis. Setelah menyadari kesalahannya, Jhony merasa bersalah. Ia kemudian meminta maaf kepada adiknya, berjanji tidak mengulangi perbuatannya, dan berusaha hidup rukun kembali."),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3); hasil analisis isi soal.
        return [
            // BS1 -> BSB
            $this->buatBs(
                "Verensya adalah seorang remaja Kristen yang dahulu mudah marah, suka membalas kejahatan dengan kejahatan dan sulit mengampuni orang lain. Suatu ketika ia membaca Kitab Roma 12:2, yang mengajarkan agar manusia mengalami pembaharuan budi sehingga dapat membedakan kehendak Allah. Verensya mulai memahami bahwa Allah menghendaki manusia memiliki kehidupan yang baik. Ia kemudian belajar mengendalikan emosi, mengampuni orang yang menyakitinya dan membangun hubungan yang baik dengan teman-temannya.",
                [
                    "Keputusan Verensya untuk mengampuni orang lain merupakan salah satu bentuk penerapan pembaharuan hidup dalam kehidupan sehari-hari",
                    "Verensya yang telah diperbaharui Allah harus tetap mempertahankan kebiasaan buruknya karena hal tersebut merupakan bagian dari kepribadian",
                    "Pembaharuan hidup seharusnya menghasilkan sikap yang sesuai dengan kehendak Allah, seperti kasih, kesabaran dan pengampunan",
                ],
                'BSB'
            ),

            // BS2 -> SBB
            $this->buatBs(
                "Gideon merupakan siswa yang sering terlibat dalam perkelahian dan suka mengajak teman-temannya melakukan tindakan yang tidak baik. Setelah mengikuti kegiatan pembinaan rohani di gereja, Gideon mulai memahami bahwa Allah memberikan kesempatan kepada setiap orang untuk mengalami perubahan hidup. Gideon kemudian mengambil keputusan untuk tidak lagi terlibat dalam perkelahian. Ia mulai menggunakan waktunya untuk belajar, mengikuti kegiatan gereja, membantu orang tua dan mengajak teman-temannya melakukan kegiatan positif.",
                [
                    "Gideon yang telah mengalami perubahan hidup seharusnya tetap mengajak teman-temannya melakukan tindakan buruk agar diterima dalam pergaulan",
                    "Pengalaman Gideon menunjukkan bahwa manusia dapat menjadi pribadi yang lebih baik ketika bersedia merespons kasih dan pembaharuan Allah",
                    "Pembaharuan hidup tidak hanya diucapkan, tetapi harus diwujudkan melalui tindakan nyata",
                ],
                'SBB'
            ),

            // BS3 -> BBS
            $this->buatBs(
                "Chello adalah seorang siswa yang memiliki keluarga yang menyayanginya, tubuh yang sehat, kesempatan untuk bersekolah serta teman-teman yang baik. Akan tetapi, Chello sering mengeluh karena tidak memiliki telepon genggam terbaru seperti teman-temannya. Ia merasa hidupnya kurang beruntung dan menganggap bahwa teman-temannya lebih diberkati Allah. Suatu hari, guru PAK mengingatkan Chello bahwa kehidupan, kesehatan, keluarga, pendidikan dan persahabatan merupakan bentuk pemeliharaan Allah yang patut disyukuri.",
                [
                    "Sikap bersyukur dapat diwujudkan dengan menggunakan kesempatan belajar secara bertanggung jawab dan menghargai orang-orang di sekitar",
                    "Chello seharusnya menghargai kesehatan, keluarga, pendidikan dan persahabatan sebagai bentuk pemeliharaan Allah",
                    "Mengeluh dan iri hati terhadap keberhasilan orang lain merupakan sikap yang tepat untuk menunjukkan rasa syukur kepada Allah",
                ],
                'BBS'
            ),

            // BS4 -> BSB
            $this->buatBs(
                "Jeanet memiliki seorang sahabat bernama Chika. Suatu hari, Chika menyebarkan cerita yang tidak benar tentang Jeanet kepada teman-teman sekelasnya. Jeanet merasa sedih dan kecewa. Ia kemudian berencana menjauhi Chika dan mengajak teman-temannya untuk tidak berteman dengannya. Namun, setelah mengikuti pembelajaran PAK tentang pengampunan Yesus, Jeanet menyadari bahwa membalas kejahatan dengan kejahatan bukanlah sikap yang diajarkan Yesus. Jeanet ingin menyelesaikan masalah tersebut dengan cara yang bijaksana.",
                [
                    "Jeanet dapat menunjukkan pengampunan melalui sikap tidak membalas kejahatan, tidak menyimpan dendam dan memberikan kesempatan untuk memperbaiki hubungan",
                    "Mengajak teman-teman untuk membenci Chika merupakan cara terbaik untuk menunjukkan bahwa Jeanet telah mengampuni",
                    "Membuat kesepakatan untuk saling menghargai dan tidak menyebarkan berita bohong merupakan salah satu langkah membangun persahabatan yang lebih baik",
                ],
                'BSB'
            ),

            // BS5 -> BSB
            $this->buatBs(
                "Di kelas VII terjadi perselisihan antara beberapa siswa karena perbedaan pendapat saat mengerjakan tugas kelompok. Mereka saling menyalahkan, mengejek dan tidak mau bekerja sama lagi. Keadaan tersebut membuat suasana kelas menjadi tidak nyaman. Sebagai siswa Kristen, Charleys ingin membantu menyelesaikan masalah tersebut. Ia teringat pada ajaran Yesus tentang mengasihi dan mengampuni sesama. Charleys kemudian berinisiatif membuat kegiatan sederhana yang dapat membantu teman-temannya berdamai, saling meminta maaf dan kembali bekerja sama.",
                [
                    "Membuat kesepakatan untuk tidak saling mengejek dan menghargai pendapat merupakan salah satu hasil tindakan kreatif dalam menerapkan pengampunan",
                    "Charleys sebaiknya membiarkan perselisihan terus terjadi karena mengampuni merupakan tanggung jawab guru bukan siswa",
                    "Charleys dapat menyusun rencana kegiatan kerja sama kelompok agar teman-temannya belajar saling menghargai dan hidup dalam damai",
                ],
                'BSB'
            ),

        ];
    }

    /* ---------- Helper (menghasilkan format yang dibaca BaseSoalSeeder::simpan) ---------- */

    /** Pilihan ganda: 4 opsi (A-D), tepat 1 kunci, poin 1. */
    private function buatPg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        return $this->buatSoal('pg', $stimulus, $pertanyaan, 1, $this->buatOpsi($opsi, [strtoupper($kunci)], [4]));
    }

    /** PG kompleks: 4-5 opsi, minimal 2 kunci (mis. 'AB'), poin 2. */
    private function buatKompleks(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        $daftar = str_split(strtoupper($kunci));
        if (count($daftar) < 2) {
            throw new \InvalidArgumentException("PG kompleks minimal 2 kunci: {$pertanyaan}");
        }

        return $this->buatSoal('pg_kompleks', $stimulus, $pertanyaan, 2, $this->buatOpsi($opsi, $daftar, [4, 5]));
    }

    /** Benar/Salah: $kunci 'BSB' = P1 Benar, P2 Salah, P3 Benar. Poin 3. */
    private function buatBs(string $stimulus, array $pernyataan, string $kunci): array
    {
        $kunci = str_split(strtoupper($kunci));
        if (count($kunci) !== count($pernyataan) || count($pernyataan) !== 3) {
            throw new \InvalidArgumentException("Benar/Salah harus 3 pernyataan dan 3 kunci: {$stimulus}");
        }

        $opsi = [];
        foreach (array_values($pernyataan) as $i => $teks) {
            if (! in_array($kunci[$i], ['B', 'S'], true)) {
                throw new \InvalidArgumentException("Kunci B/S tidak valid: {$stimulus}");
            }
            $opsi[] = ['P' . ($i + 1), $teks, $kunci[$i] === 'B'];
        }

        return $this->buatSoal('benar_salah', $stimulus, 'Tentukan Benar atau Salah untuk setiap pernyataan.', 3, $opsi);
    }

    /**
     * Format yang dibaca BaseSoalSeeder: 'opsi' berindeks kode (A, B, ... / P1, P2, P3)
     * dan 'kunci' berisi daftar kode yang benar.
     */
    private function buatSoal(string $tipe, ?string $stimulus, string $pertanyaan, int $poin, array $opsi): array
    {
        $opsiPerKode = [];
        $kunci = [];
        foreach ($opsi as [$kode, $teks, $benar]) {
            $opsiPerKode[$kode] = $teks;
            if ($benar) {
                $kunci[] = $kode;
            }
        }

        return [
            'tipe'       => $tipe,
            'stimulus'   => $stimulus,
            'gambar'     => null, // gambar diunggah manual lewat aplikasi
            'pertanyaan' => $pertanyaan,
            'poin'       => $poin,
            'opsi'       => $opsiPerKode,
            'kunci'      => $kunci,
        ];
    }

    /** @return array<int, array{0:string,1:string,2:bool}> */
    private function buatOpsi(array $teks, array $kunci, array $jumlahBoleh): array
    {
        if (! in_array(count($teks), $jumlahBoleh, true)) {
            throw new \InvalidArgumentException('Jumlah opsi tidak sesuai: ' . ($teks[0] ?? ''));
        }

        $kode = array_slice(['A', 'B', 'C', 'D', 'E'], 0, count($teks));
        foreach ($kunci as $k) {
            if (! in_array($k, $kode, true)) {
                throw new \InvalidArgumentException("Kunci {$k} tidak ada di opsi: " . ($teks[0] ?? ''));
            }
        }

        $hasil = [];
        foreach (array_values($teks) as $i => $t) {
            $hasil[] = [$kode[$i], $t, in_array($kode[$i], $kunci, true)];
        }

        return $hasil;
    }
}