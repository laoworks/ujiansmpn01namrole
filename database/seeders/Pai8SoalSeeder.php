<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Pendidikan Agama Islam Kelas VIII.
 * Sumber : SOAL_SUMATIF_PAI_kelas_8.docx
 * Kunci  : KUNCI_JAWABAN_PAI_KELAS_VIII.docx (semua kunci sudah diperiksa dan cocok dengan isi soal)
 *
 * Jalankan: php artisan db:seed --class=Pai8SoalSeeder
 */
class Pai8SoalSeeder extends BaseSoalSeeder
{
    // sesuai mapel.nama di database (di dokumen sumber tertulis "Pendidika Agama Islam"/"PAI")
    private const MAPEL = 'Pendidikan Agama Islam & Budi Pekerti';

    // users.username (role guru, aktif): Ittihad Ren'el, S.Pd.I., Gr. (id 36).
    // Catatan: username yang diketik pengguna 1982031420100120251 (19 digit) tidak ada di database;
    // yang ada 198203142010012025 (18 digit). Ubah di sini bila ternyata bukan guru yang dimaksud.
    private const GURU  = '198203142010012025';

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
            $this->pg("Berdasarkan ilustrasi tersebut, perilaku toleransi ditunjukkan dengan sikap ....", [
                "Menganggap budaya sendiri paling baik",
                "Menghargai perbedaan dan tidak merendahkan orang lain",
                "Memilih teman yang memiliki kesamaan saja",
                "Memaksakan kebiasaan sendiri kepada orang lain",
            ], 'B', "Di sekolah, terdapat siswa yang memiliki perbedaan suku, budaya, dan kebiasaan. Meskipun berbeda, mereka tetap belajar dan bekerja sama dengan baik."),

            // 2
            $this->pg("Sikap Ahmad mencerminkan nilai toleransi karena ....", [
                "Mengutamakan pendapat pribadi",
                "Menghindari semua perbedaan pendapat",
                "Menghormati pendapat orang lain",
                "Mengikuti semua pendapat teman",
            ], 'C', "Dalam kegiatan diskusi kelompok, Ahmad memiliki pendapat yang berbeda dengan teman-temannya. Ia tetap mendengarkan pendapat orang lain dan tidak memaksakan kehendaknya."),

            // 3
            $this->pg("Makna toleransi yang tepat dalam kehidupan beragama adalah ....", [
                "Mencampuradukkan semua ajaran agama",
                "Menghormati pemeluk agama lain dalam menjalankan ibadah",
                "Menganggap semua tata cara ibadah harus sama",
                "Memaksa orang lain mengikuti keyakinan kita",
            ], 'B', "Toleransi bukan berarti harus mengikuti semua keyakinan dan kepercayaan orang lain."),

            // 4
            $this->pg("Ayat tersebut menerangkan bahwa manusia diciptakan berbangsa-bangsa dan bersuku-suku agar ....", [
                "Saling bersaing untuk menjadi paling kuat",
                "Saling mengenal dan menghargai",
                "Saling membanggakan sukunya",
                "Saling menunjukkan kelebihan kelompoknya",
            ], 'B', "Allah Swt. menjelaskan tentang keberagaman manusia dalam QS. Al-Hujurat ayat 13."),

            // 5
            $this->pg("Berdasarkan ayat tersebut, ukuran kemuliaan seseorang di hadapan Allah Swt. adalah ....", [
                "Kekayaan dan kedudukan",
                "Keturunan dan suku bangsa",
                "Ketakwaan kepada Allah Swt.",
                "Kepandaian dan popularitas",
            ], 'C', "Perhatikan terjemahan potongan ayat QS. Al-Hujurat ayat 13 berikut!\n\"Sesungguhnya yang paling mulia di antara kamu di sisi Allah ialah orang yang paling bertakwa.\""),

            // 6
            $this->pg("Penerapan kandungan ayat tersebut dalam kehidupan sehari-hari adalah ....", [
                "Memaksa teman mengikuti agama kita",
                "Menghormati orang lain dalam menentukan keyakinannya",
                "Melarang orang lain melaksanakan ibadah",
                "Menganggap perbedaan agama sebagai permusuhan",
            ], 'B', "QS. Al-Baqarah ayat 256 menjelaskan bahwa tidak ada paksaan dalam agama."),

            // 7
            $this->pg("Berdasarkan ilustrasi tersebut, perilaku Ahmad menunjukkan bahwa iman kepada kitab-kitab Allah berarti ....", [
                "Meyakini bahwa semua kitab ditulis oleh para rasul",
                "Mempercayai kitab Allah hanya sebagai bahan bacaan sejarah",
                "Meyakini bahwa Allah menurunkan kitab kepada para rasul sebagai pedoman hidup manusia",
                "Menganggap semua kitab memiliki isi dan aturan yang sama",
            ], 'C', "Ahmad meyakini bahwa Allah Swt. telah menurunkan kitab-kitab-Nya kepada para rasul sebagai pedoman hidup manusia. Ia juga berusaha menjadikan Al-Qur'an sebagai petunjuk dalam kehidupan sehari-hari."),

            // 8
            $this->pg("Kesimpulan yang tepat berdasarkan pernyataan tersebut adalah ....", [
                "Hanya nomor 1 dan 2 yang benar",
                "Hanya nomor 2 dan 3 yang benar",
                "Nomor 1, 2, dan 3 benar",
                "Semua pasangan benar",
            ], 'D', "Perhatikan pasangan nama kitab dan rasul berikut!\n(1) Taurat - Nabi Musa a.s.\n(2) Zabur - Nabi Daud a.s.\n(3) Injil - Nabi Isa a.s.\n(4) Al-Qur'an - Nabi Muhammad Saw."),

            // 9
            $this->pg("Sikap Rina menunjukkan fungsi Al-Qur'an sebagai ....", [
                "Sumber cerita masa lalu",
                "Pedoman hidup manusia",
                "Buku pengetahuan umum saja",
                "Bacaan yang hanya digunakan ketika beribadah",
            ], 'B', "Dalam kehidupan sekolah, Rina selalu berusaha berkata jujur, menghormati guru, menyayangi teman, dan menghindari perbuatan curang. Ia memahami bahwa Al-Qur'an memberikan petunjuk tentang perilaku terpuji."),

            // 10
            $this->pg("Makna pernyataan tersebut adalah ....", [
                "Kitab-kitab sebelumnya tidak pernah diturunkan Allah Swt.",
                "Al-Qur'an hanya berlaku bagi bangsa Arab",
                "Al-Qur'an menjadi pedoman hidup yang berlaku bagi seluruh umat manusia",
                "Manusia tidak perlu mempelajari ajaran kebaikan",
            ], 'C', "Al-Qur'an diturunkan kepada Nabi Muhammad Saw. sebagai petunjuk bagi seluruh umat manusia. Al-Qur'an juga menjadi penyempurna kitab-kitab sebelumnya."),

            // 11
            $this->pg("Pernyataan yang paling tepat untuk membedakan kitab dan suhuf adalah ....", [
                "Kitab merupakan wahyu Allah yang dibukukan, sedangkan suhuf berupa lembaran-lembaran wahyu",
                "Kitab berasal dari manusia, sedangkan suhuf berasal dari malaikat",
                "Kitab diberikan kepada Nabi Muhammad Saw., sedangkan suhuf kepada semua manusia",
                "Kitab dan suhuf merupakan karangan para nabi",
            ], 'A', "Dalam pelajaran PAI, guru menjelaskan bahwa Allah Swt. menurunkan wahyu kepada para nabi dan rasul dalam bentuk kitab dan suhuf."),

            // 12
            $this->pg("Hikmah yang diperoleh Fahmi dari perilaku tersebut adalah ....", [
                "Merasa paling benar dibandingkan orang lain",
                "Memiliki pedoman dalam menjalani kehidupan",
                "Menghindari semua bentuk pergaulan",
                "Menganggap dirinya tidak pernah melakukan kesalahan",
            ], 'B', "Fahmi selalu membaca Al-Qur'an dan berusaha memahami maknanya. Ketika menghadapi masalah, ia berusaha mencari penyelesaian berdasarkan petunjuk Al-Qur'an."),

            // 13
            $this->pg("Ketika terjadi perselisihan antarteman, sikap yang paling sesuai dengan ajaran tersebut adalah ....", [
                "Membela teman dekat meskipun bersalah",
                "Membalas perlakuan buruk dengan keburukan",
                "Mendengarkan kedua pihak dan membantu menyelesaikan masalah secara adil",
                "Menyebarkan masalah tersebut kepada orang lain",
            ], 'C', "Al-Qur'an mengajarkan manusia untuk berlaku adil dan saling menjaga hubungan baik dengan sesama."),

            // 14
            $this->pg("Kesimpulan yang tepat dari kegiatan tersebut adalah ....", [
                "Membaca Al-Qur'an cukup untuk mendapatkan ilmu tanpa perlu diamalkan",
                "Mengimani Al-Qur'an harus disertai usaha memahami dan mengamalkan ajarannya",
                "Al-Qur'an hanya dipelajari oleh siswa yang pandai membaca",
                "Memahami Al-Qur'an tidak berhubungan dengan perilaku sehari-hari",
            ], 'B', "Setiap hari, kelompok belajar kelas VIII mengadakan kegiatan membaca Al-Qur'an. Mereka tidak hanya membaca, tetapi juga mempelajari arti dan menerapkan ajarannya dalam kehidupan."),

            // 15
            $this->pg("Sikap Ahmad menunjukkan perilaku amanah karena ....", [
                "Ingin mendapatkan pujian dari guru",
                "Melaksanakan tanggung jawab yang telah dipercayakan kepadanya",
                "Ingin dianggap sebagai siswa paling pintar",
                "Mengerjakan semua tugas agar anggota lain tidak bekerja",
            ], 'B', "Ahmad ditunjuk sebagai ketua kelompok untuk mengerjakan tugas PAI. Namun, dua orang anggota kelompok tidak menjalankan tugasnya. Ahmad tetap berusaha menyelesaikan tugas dan membagi pekerjaan secara adil."),

            // 16
            $this->pg("Perilaku tersebut merupakan contoh amanah kepada ....", [
                "Sesama manusia",
                "Diri sendiri",
                "Allah Swt.",
                "Lingkungan sekolah",
            ], 'C', "Allah Swt. memerintahkan manusia untuk melaksanakan salat lima waktu. Seorang siswa tetap melaksanakan salat meskipun sedang sibuk belajar dan bermain."),

            // 17
            $this->pg("Perilaku yang mencerminkan sikap amanah ditunjukkan oleh nomor ....", [
                "1, 2, dan 3",
                "1, 2, dan 4",
                "1, 3, dan 4",
                "2, 3, dan 4",
            ], 'B', "Perhatikan perilaku berikut!\n(1) Menjaga barang titipan teman\n(2) Melaksanakan tugas piket sesuai jadwal\n(3) Menggunakan uang kas untuk kepentingan pribadi\n(4) Menepati janji kepada orang lain"),

            // 18
            $this->pg("Berdasarkan cerita tersebut, perilaku Ahmad menunjukkan bahwa kejujuran harus diterapkan karena ....", [
                "Ingin mendapatkan pujian dari guru",
                "Takut mendapatkan hukuman dari sekolah",
                "Menyadari bahwa Allah Swt. selalu mengawasi setiap perbuatan manusia",
                "Ingin memperoleh nilai lebih tinggi daripada temannya",
            ], 'C', "Ketika ulangan PAI berlangsung, Ahmad melihat temannya membuka buku secara diam-diam untuk mendapatkan jawaban. Ahmad sebenarnya mengetahui perbuatan tersebut, tetapi ia memilih mengerjakan soal sesuai kemampuannya sendiri."),

            // 19
            $this->pg("Jika dikaitkan dengan ajaran Islam, tindakan Rudi menunjukkan bahwa ....", [
                "Kejujuran hanya diperlukan ketika berhadapan dengan guru",
                "Seseorang boleh berbohong demi menjaga nama baik",
                "Ketidakjujuran dapat merugikan orang lain dan merusak kepercayaan",
                "Menyelesaikan tugas kelompok bukan tanggung jawab pribadi",
            ], 'C', "Dalam kegiatan kelompok, setiap anggota diminta menyelesaikan tugas masing-masing. Rudi belum menyelesaikan bagiannya, tetapi ia mengatakan kepada kelompok bahwa tugasnya sudah selesai."),

            // 20
            $this->pg("Mengapa tindakan siswa tersebut patut dicontoh?", [
                "Karena mengakui kesalahan merupakan bagian dari perilaku jujur dan bertanggung jawab",
                "Karena guru pasti memberikan hadiah",
                "Karena kerusakan fasilitas sekolah tidak perlu dipertanggungjawabkan",
                "Karena hal yang tidak perlu untuk diberitahukan",
            ], 'A', "Seorang siswa tidak sengaja merusak fasilitas sekolah. Ia memiliki kesempatan untuk menyembunyikan kejadian tersebut, tetapi memilih mengakui kesalahannya kepada guru."),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 21) -> AC
            $this->kompleks("Berdasarkan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis ketentuan pelaksanaan salat kusuf yang harus diterapkan oleh imam dan jamaah Masjid Al-Ikhlas adalah ....", [
                "Pelaksanaan salat dilakukan sebelum pukul 13.45 karena waktu salat gerhana berakhir saat matahari kembali terang sempurna",
                "Imam mengeraskan bacaan surah Al-Fatihah dan surah pendek karena salat dilaksanakan secara berjamaah",
                "Setiap rakaat dilaksanakan dengan dua kali berdiri, dua kali membaca Al-Fatihah, dan dua kali rukuk",
                "Muazin mengumandangkan azan dan iqamah terlebih dahulu untuk memanggil warga sekitar masjid.",
            ], 'AC', "Fenomena Gerhana Matahari Cincin (GMC)\n\nBadan Meteorologi, Klimatologi, dan Geofisika (BMKG) mengumumkan bahwa pukul 10.15 hingga 13.45 waktu setempat akan terjadi Gerhana Matahari Cincin. Momen puncak gerhana diprediksi berlangsung pada pukul 12.05. Menanggapi fenomena alam tersebut, pengurus Masjid Al-Ikhlas mengimbau warga untuk hadir ke masjid guna melaksanakan salat kusuf secara berjamaah sebelum fase gerhana berakhir."),

            // K2 (soal 22) -> AB
            $this->kompleks("Dari pernyataan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang amalan yang tepat dianjurkan oleh ulama kepada warga sebelum hari pelaksanaan salat istisqa adalah ....", [
                "Mengajak seluruh warga berpuasa sunnah selama tiga hari berturut-turut sebelum hari pelaksanaan",
                "Menganjurkan warga saling memaafkan, bertaubat dari maksiat, dan menghentikan kezaliman sesama",
                "Mengimbau warga memakai pakaian terbaik, perhiasan, dan wewangian saat menuju lapangan sebagai bentuk penghormatan",
                "Melarang warga membawa anak-anak kecil dan hewan ternak ke lapangan agar tidak mengganggu kekhusyukan",
            ], 'AB', "Laporan Krisis Air Bersih\n\nSelama enam bulan terakhir, wilayah Kecamatan Mekarjaya mengalami kekeringan ekstrem. Debit air waduk menyusut hingga 80%, lahan pertanian gagal panen, dan warga mulai kesulitan mendapatkan air bersih. Majelis Ulama setempat memutuskan akan menggelar salat Istisqa di lapangan kecamatan pada hari Jumat pagi pekan depan."),

            // K3 (soal 23) -> AC
            $this->kompleks("Berdasarkan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang perbedaan tata cara yang harus diterapkan Ustadz Farhan saat menyalatkan kedua jenazah adalah ....", [
                "Saat menyalatkan jenazah Pak Budi, imam berdiri sejajar dengan arah kepala jenazah; sedangkan untuk jenazah Anisa, imam berdiri sejajar bagian tengah/perut jenazah",
                "Jumlah takbir untuk jenazah Pak Budi adalah empat kali, sedangkan untuk jenazah Anisa adalah lima kali",
                "Pada takbir ketiga, bacaan doa untuk Pak Budi menggunakan kata ganti \"hu\" (Allahummaghfir lahu), sedangkan untuk Anisa menggunakan \"ha\" (Allahummaghfir laha).",
                "Jenazah Pak Budi disalatkan secara berjamaah, sedangkan jenazah perempuan lebih utama disalatkan oleh jamaah perempuan saja",
            ], 'AC', "Akibat kecelakaan lalu lintas yang menimpa satu keluarga, warga Kampung Harapan harus menyalatkan dua jenazah sekaligus di masjid setempat, yaitu jenazah Pak Budi dan jenazah putrinya yang bernama Anisa. Ustadz Farhan ditunjuk warga untuk menjadi imam salat jenazah bagi keduanya secara bergantian."),

            // K4 (soal 24) -> AC
            $this->kompleks("Berdasarkan stimulus ayat dan konteks diskusi di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis sikap beriman kepada kitab-kitab Allah Swt. yang tepat ditunjukkan oleh Rina adalah ....", [
                "Meyakini bahwa Taurat, Zabur, dan Injil yang asli berasal dari Allah Swt. dan diturunkan untuk umat pada zamannya masing-masing",
                "Mengamalkan seluruh isi kandungan kitab terdahulu yang beredar saat ini karena semuanya bersumber dari Tuhan yang sama",
                "Menjadikan Al-Qur'an sebagai tolok ukur kebenaran (muhaimin) dan pedoman hidup utama yang menyempurnakan syariat kitab-kitab sebelumnya",
                "Mengingkari keberadaan nabi dan kitab sebelum Nabi Muhammad Saw. agar kemurnian akidah Islam tetap terjaga",
            ], 'AC', "\"Dan Kami telah menurunkan kitab (Al-Qur'an) kepada (Muhammad) dengan membawa kebenaran, yang membenarkan kitab-kitab yang diturunkan sebelumnya dan menjaganya (muhaimin), maka putuskanlah perkara mereka menurut apa yang diturunkan Allah.\"\n\nDalam sebuah diskusi lintas agama di sekolah, Rina diminta menjelaskan bagaimana sikap seorang muslim terhadap keberadaan kitab Taurat, Zabur, dan Injil yang ada saat ini dibandingkan dengan Al-Qur'an."),

            // K5 (soal 25) -> BC
            $this->kompleks("Berdasarkan stimulus ayat dan ilustrasi tersebut di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis sikap toleransi yang ditunjukkan oleh siswa muslim saat menghadiri undangan tersebut adalah ....", [
                "Ikut memimpin atau mengikuti prosesi doa sesuai tata cara agama tuan rumah sebagai wujud solidaritas pertemanan",
                "Hadir untuk menjaga silaturahmi serta mengonsumsi makanan dan minuman yang terjamin kehalalannya",
                "Memberikan ucapan selamat ulang tahun secara santun dan menghormati tuan rumah tanpa mencampuri ritual ibadahnya.",
                "Menolak datang secara kasar karena menganggap berteman dengan pemeluk agama lain dilarang oleh syariat Islam.",
            ], 'BC', "\"Untukmu agamamu, dan untukku agamaku.\" (Q.S. Al-Kafirun: 6)\n\"Wahai manusia, sesungguhnya Kami telah menciptakan kamu dari seorang laki-laki dan seorang perempuan, kemudian Kami menjadikan kamu berbangsa-bangsa dan bersuku-suku agar kamu saling mengenal...\" (Q.S. Al-Hujurat: 13)\n\nDi kelas 8B terdapat siswa dari berbagai suku dan agama. Saat ketua kelas yang beragama nonmuslim mengadakan acara syukuran ulang tahun di rumahnya, teman-temannya yang muslim diundang untuk hadir."),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3)
        return [
            // BS1 -> BBS
            $this->bs(
                "Rasulullah saw. bersabda: \"Sesungguhnya matahari dan bulan adalah dua tanda di antara tanda-tanda kekuasaan Allah. Keduanya tidak mengalami gerhana karena kematian atau kelahiran seseorang. Jika kalian melihat keduanya (gerhana), maka berdoalah kepada Allah, bertakbirlah, salatlah, dan bersedekahlah.\" (HR. Bukhari dan Muslim)\n\nDi beberapa daerah terpencil, sebagian warga masih mempercayai bahwa gerhana bulan terjadi karena bulan dimakan makhluk gaib, sehingga ibu hamil dilarang keluar rumah dan warga memukul benda-benda keras untuk mengusir makhluk tersebut.",
                [
                    "Mitos ibu hamil yang dikaitkan dengan gerhana bertentangan dengan akidah Islam karena mengaitkan fenomena alam dengan nasib manusia.",
                    "Amalan yang dianjurkan saat gerhana tidak hanya terbatas pada salat, tetapi juga mencakup dimensi sosial berupa sedekah.",
                    "Salat gerhana tetap sah dilaksanakan secara berjamaah meskipun matahari atau bulan sudah kembali bersinar normal.",
                ],
                'BBS'
            ),

            // BS2 -> BSB
            $this->bs(
                "Desa Suka Makmur terletak di kaki gunung yang dulunya dikenal subur dan kaya mata air. Namun, dalam tiga tahun terakhir, desa ini selalu dilanda krisis air setiap musim kemarau. Hasil investigasi menunjukkan bahwa hutan lindung di bagian hulu telah beralih fungsi menjadi area penebangan liar dan pertambangan ilegal, sehingga tanah kehilangan kemampuan menyerap air.",
                [
                    "Istigfar dalam salat Istisqa tidak bermakna jika masyarakat tidak bertaubat dari perbuatan merusak alam dan menebang hutan secara liar.",
                    "Umat Islam cukup mengandalkan salat Istisqa tanpa perlu melakukan reboisasi karena turunnya hujan sepenuhnya urusan takdir Allah Swt.",
                    "Bencana kekeringan dalam Islam dipahami sebagai peringatan agar manusia menyeimbangkan ikhtiar batin (doa) dan ikhtiar lahir (menjaga ekosistem).",
                ],
                'BSB'
            ),

            // BS3 -> BBS
            $this->bs(
                "H. Rahmat, seorang jamaah haji asal Indonesia, dinyatakan wafat di Rumah Sakit Arab Saudi karena serangan jantung. Sesuai aturan otoritas setempat, jenazah beliau langsung dimandikan, dikafani, disalatkan, dan dimakamkan di pemakaman Syara'i, Makkah. Keluarga besar di Indonesia ingin menggelar salat gaib bersama tetangga di masjid dekat rumah.",
                [
                    "Keluarga di Indonesia tetap sah melaksanakan salat gaib meskipun jenazah almarhum sudah disalatkan dan dimakamkan di Makkah.",
                    "Niat salat gaib berbeda dengan salat jenazah biasa, namun seluruh rukun dan bacaan dari takbir pertama hingga salam adalah sama.",
                    "Hukum salat jenazah dan salat gaib adalah fardu 'ain, sehingga berdosa besar bagi muslim yang tidak menyalatkannya.",
                ],
                'BBS'
            ),

            // BS4 -> BBS
            $this->bs(
                "Dalam sejarah kenabian, wahyu Allah Swt. disampaikan kepada para rasul dalam dua bentuk utama, yakni kitab (Taurat, Zabur, Injil, Al-Qur'an) dan suhuf (lembaran-lembaran wahyu yang diterima oleh Nabi Ibrahim a.s. sebanyak 10 suhuf dan Nabi Musa a.s. sebanyak 10 suhuf, serta beberapa nabi lainnya).",
                [
                    "Kitab memiliki isi ajaran yang lebih lengkap dan dibukukan secara sistematis, sedangkan suhuf berupa lembaran-lembaran wahyu yang terpisah.",
                    "Nabi Musa a.s. menjadi salah satu rasul istimewa karena menerima wahyu dalam bentuk suhuf sekaligus menerima kitab suci Taurat.",
                    "Umat Islam hanya wajib mengimani wahyu yang berbentuk kitab, sedangkan wahyu berbentuk suhuf tidak wajib diimani karena tidak dibukukan.",
                ],
                'BBS'
            ),

            // BS5 -> BSB
            $this->bs(
                "Menjelang bulan suci Ramadan, terjadi perbedaan penetapan 1 Ramadan di tengah warga Kampung Damai. Kelompok warga pertama mulai berpuasa pada hari Senin berdasarkan metode hisab, sedangkan kelompok warga kedua mulai berpuasa pada hari Selasa mengikuti sidang isbat pemerintah. Kedua kelompok memiliki dasar dalil fikih yang sama-sama kuat.",
                [
                    "Perbedaan dalam cabang ilmu fikih merupakan rahmat dan kekayaan khazanah Islam yang harus disikapi dengan saling menghormati.",
                    "Kelompok yang berpuasa lebih dulu berhak menyalahkan kelompok lain di media sosial agar seluruh warga mengikuti pendapat mereka.",
                    "Menjaga persatuan ukhuwah Islamiyah jauh lebih utama daripada memperdebatkan perbedaan metode penetapan awal bulan yang sah secara syariat.",
                ],
                'BSB'
            ),

        ];
    }

    /* ---------- Helper (menghasilkan format yang dibaca BaseSoalSeeder::simpan) ---------- */

    /** Pilihan ganda: 4 opsi (A-D), tepat 1 kunci, poin 1. */
    private function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        return $this->soal('pg', $stimulus, $pertanyaan, 1, $this->opsi($opsi, [strtoupper($kunci)], [4]));
    }

    /** PG kompleks: 4-5 opsi, minimal 2 kunci (mis. 'AB'), poin 2. */
    private function kompleks(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        $daftar = str_split(strtoupper($kunci));
        if (count($daftar) < 2) {
            throw new \InvalidArgumentException("PG kompleks minimal 2 kunci: {$pertanyaan}");
        }

        return $this->soal('pg_kompleks', $stimulus, $pertanyaan, 2, $this->opsi($opsi, $daftar, [4, 5]));
    }

    /** Benar/Salah: $kunci 'BSB' = P1 Benar, P2 Salah, P3 Benar. Poin 3. */
    private function bs(string $stimulus, array $pernyataan, string $kunci): array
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

        return $this->soal('benar_salah', $stimulus, 'Tentukan Benar atau Salah untuk setiap pernyataan.', 3, $opsi);
    }

    private function soal(string $tipe, ?string $stimulus, string $pertanyaan, int $poin, array $opsi): array
    {
        return compact('tipe', 'stimulus', 'pertanyaan', 'poin', 'opsi');
    }

    /** @return array<int, array{0:string,1:string,2:bool}> */
    private function opsi(array $teks, array $kunci, array $jumlahBoleh): array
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