<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Pendidikan Agama Islam (PAI) | Kelas VIII | SMP Negeri 01 Namrole
 *
 * Komposisi: 20 PG, 5 PG kompleks, 5 benar/salah (kunci diambil dari file
 * KUNCI_JAWABAN_PAI_KELAS_VIII__1_.docx).
 *
 * Guru  : NIP 1982031420100120251
 *
 * GAMBAR: tidak ada soal yang membutuhkan gambar.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=PaiVIIISoalSeeder
 */
class PaiVIIISoalSeeder extends Seeder
{
    /** Guru: NIP 1982031420100120251 (sesuai yang diberikan; NIP standar 18 digit, mohon dicek). */
    private const USERNAME_GURU = '1982031420100120251';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` diasumsikan "Pendidikan Agama Islam". Sesuaikan jika berbeda (mis. "PAI").
        $this->simpan('Pendidikan Agama Islam', array_merge(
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
    /* A. Pilihan Ganda (20 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (B)
            $this->pg('Di sekolah, terdapat siswa yang memiliki perbedaan suku, budaya, dan kebiasaan. Meskipun berbeda, mereka tetap belajar dan bekerja sama dengan baik. Berdasarkan ilustrasi tersebut, perilaku toleransi ditunjukkan dengan sikap ....',
                ['Menganggap budaya sendiri paling baik', 'Menghargai perbedaan dan tidak merendahkan orang lain', 'Memilih teman yang memiliki kesamaan saja', 'Memaksakan kebiasaan sendiri kepada orang lain'], 'B'),
            // 2 (C)
            $this->pg('Dalam kegiatan diskusi kelompok, Ahmad memiliki pendapat yang berbeda dengan teman-temannya. Ia tetap mendengarkan pendapat orang lain dan tidak memaksakan kehendaknya. Sikap Ahmad mencerminkan nilai toleransi karena ....',
                ['Mengutamakan pendapat pribadi', 'Menghindari semua perbedaan pendapat', 'Menghormati pendapat orang lain', 'Mengikuti semua pendapat teman'], 'C'),
            // 3 (B)
            $this->pg('Toleransi bukan berarti harus mengikuti semua keyakinan dan kepercayaan orang lain. Makna toleransi yang tepat dalam kehidupan beragama adalah ....',
                ['Mencampuradukkan semua ajaran agama', 'Menghormati pemeluk agama lain dalam menjalankan ibadah', 'Menganggap semua tata cara ibadah harus sama', 'Memaksa orang lain mengikuti keyakinan kita'], 'B'),
            // 4 (B)
            $this->pg('Allah Swt. menjelaskan tentang keberagaman manusia dalam QS. Al-Hujurat ayat 13. Ayat tersebut menerangkan bahwa manusia diciptakan berbangsa-bangsa dan bersuku-suku agar ....',
                ['Saling bersaing untuk menjadi paling kuat', 'Saling mengenal dan menghargai', 'Saling membanggakan sukunya', 'Saling menunjukkan kelebihan kelompoknya'], 'B'),
            // 5 (C)
            $this->pg('Perhatikan terjemahan potongan ayat QS. Al-Hujurat ayat 13 berikut! "Sesungguhnya yang paling mulia di antara kamu di sisi Allah ialah orang yang paling bertakwa." Berdasarkan ayat tersebut, ukuran kemuliaan seseorang di hadapan Allah Swt. adalah ....',
                ['Kekayaan dan kedudukan', 'Keturunan dan suku bangsa', 'Ketakwaan kepada Allah Swt.', 'Kepandaian dan popularitas'], 'C'),
            // 6 (B)
            $this->pg('QS. Al-Baqarah ayat 256 menjelaskan bahwa tidak ada paksaan dalam agama. Penerapan kandungan ayat tersebut dalam kehidupan sehari-hari adalah ....',
                ['Memaksa teman mengikuti agama kita', 'Menghormati orang lain dalam menentukan keyakinannya', 'Melarang orang lain melaksanakan ibadah', 'Menganggap perbedaan agama sebagai permusuhan'], 'B'),
            // 7 (C)
            $this->pg('Ahmad meyakini bahwa Allah Swt. telah menurunkan kitab-kitab-Nya kepada para rasul sebagai pedoman hidup manusia. Ia juga berusaha menjadikan Al-Qur\'an sebagai petunjuk dalam kehidupan sehari-hari. Berdasarkan ilustrasi tersebut, perilaku Ahmad menunjukkan bahwa iman kepada kitab-kitab Allah berarti ....',
                ['Meyakini bahwa semua kitab ditulis oleh para rasul', 'Mempercayai kitab Allah hanya sebagai bahan bacaan sejarah', 'Meyakini bahwa Allah menurunkan kitab kepada para rasul sebagai pedoman hidup manusia', 'Menganggap semua kitab memiliki isi dan aturan yang sama'], 'C'),
            // 8 (D)
            $this->pg('Perhatikan pasangan nama kitab dan rasul berikut! (1) Taurat - Nabi Musa a.s. (2) Zabur - Nabi Daud a.s. (3) Injil - Nabi Isa a.s. (4) Al-Qur\'an - Nabi Muhammad Saw. Kesimpulan yang tepat berdasarkan pernyataan tersebut adalah ....',
                ['Hanya nomor 1 dan 2 yang benar', 'Hanya nomor 2 dan 3 yang benar', 'Nomor 1, 2, dan 3 benar', 'Semua pasangan benar'], 'D'),
            // 9 (B)
            $this->pg('Dalam kehidupan sekolah, Rina selalu berusaha berkata jujur, menghormati guru, menyayangi teman, dan menghindari perbuatan curang. Ia memahami bahwa Al-Qur\'an memberikan petunjuk tentang perilaku terpuji. Sikap Rina menunjukkan fungsi Al-Qur\'an sebagai ....',
                ['Sumber cerita masa lalu', 'Pedoman hidup manusia', 'Buku pengetahuan umum saja', 'Bacaan yang hanya digunakan ketika beribadah'], 'B'),
            // 10 (C)
            $this->pg('Al-Qur\'an diturunkan kepada Nabi Muhammad Saw. sebagai petunjuk bagi seluruh umat manusia. Al-Qur\'an juga menjadi penyempurna kitab-kitab sebelumnya. Makna pernyataan tersebut adalah ....',
                ['Kitab-kitab sebelumnya tidak pernah diturunkan Allah Swt.', 'Al-Qur\'an hanya berlaku bagi bangsa Arab', 'Al-Qur\'an menjadi pedoman hidup yang berlaku bagi seluruh umat manusia', 'Manusia tidak perlu mempelajari ajaran kebaikan'], 'C'),
            // 11 (A)
            $this->pg('Dalam pelajaran PAI, guru menjelaskan bahwa Allah Swt. menurunkan wahyu kepada para nabi dan rasul dalam bentuk kitab dan suhuf. Pernyataan yang paling tepat untuk membedakan kitab dan suhuf adalah ....',
                ['Kitab merupakan wahyu Allah yang dibukukan, sedangkan suhuf berupa lembaran-lembaran wahyu', 'Kitab berasal dari manusia, sedangkan suhuf berasal dari malaikat', 'Kitab diberikan kepada Nabi Muhammad Saw., sedangkan suhuf kepada semua manusia', 'Kitab dan suhuf merupakan karangan para nabi'], 'A'),
            // 12 (B)
            $this->pg('Fahmi selalu membaca Al-Qur\'an dan berusaha memahami maknanya. Ketika menghadapi masalah, ia berusaha mencari penyelesaian berdasarkan petunjuk Al-Qur\'an. Hikmah yang diperoleh Fahmi dari perilaku tersebut adalah ....',
                ['Merasa paling benar dibandingkan orang lain', 'Memiliki pedoman dalam menjalani kehidupan', 'Menghindari semua bentuk pergaulan', 'Menganggap dirinya tidak pernah melakukan kesalahan'], 'B'),
            // 13 (C)
            $this->pg('Al-Qur\'an mengajarkan manusia untuk berlaku adil dan saling menjaga hubungan baik dengan sesama. Ketika terjadi perselisihan antarteman, sikap yang paling sesuai dengan ajaran tersebut adalah ....',
                ['Membela teman dekat meskipun bersalah', 'Membalas perlakuan buruk dengan keburukan', 'Mendengarkan kedua pihak dan membantu menyelesaikan masalah secara adil', 'Menyebarkan masalah tersebut kepada orang lain'], 'C'),
            // 14 (B)
            $this->pg('Setiap hari, kelompok belajar kelas VIII mengadakan kegiatan membaca Al-Qur\'an. Mereka tidak hanya membaca, tetapi juga mempelajari arti dan menerapkan ajarannya dalam kehidupan. Kesimpulan yang tepat dari kegiatan tersebut adalah ....',
                ['Membaca Al-Qur\'an cukup untuk mendapatkan ilmu tanpa perlu diamalkan', 'Mengimani Al-Qur\'an harus disertai usaha memahami dan mengamalkan ajarannya', 'Al-Qur\'an hanya dipelajari oleh siswa yang pandai membaca', 'Memahami Al-Qur\'an tidak berhubungan dengan perilaku sehari-hari'], 'B'),
            // 15 (B)
            $this->pg('Ahmad ditunjuk sebagai ketua kelompok untuk mengerjakan tugas PAI. Namun, dua orang anggota kelompok tidak menjalankan tugasnya. Ahmad tetap berusaha menyelesaikan tugas dan membagi pekerjaan secara adil. Sikap Ahmad menunjukkan perilaku amanah karena ....',
                ['Ingin mendapatkan pujian dari guru', 'Melaksanakan tanggung jawab yang telah dipercayakan kepadanya', 'Ingin dianggap sebagai siswa paling pintar', 'Mengerjakan semua tugas agar anggota lain tidak bekerja'], 'B'),
            // 16 (C)
            $this->pg('Allah Swt. memerintahkan manusia untuk melaksanakan salat lima waktu. Seorang siswa tetap melaksanakan salat meskipun sedang sibuk belajar dan bermain. Perilaku tersebut merupakan contoh amanah kepada ....',
                ['Sesama manusia', 'Diri sendiri', 'Allah Swt.', 'Lingkungan sekolah'], 'C'),
            // 17 (B)
            $this->pg('Perhatikan perilaku berikut! (1) Menjaga barang titipan teman (2) Melaksanakan tugas piket sesuai jadwal (3) Menggunakan uang kas untuk kepentingan pribadi (4) Menepati janji kepada orang lain. Perilaku yang mencerminkan sikap amanah ditunjukkan oleh nomor ....',
                ['1, 2, dan 3', '1, 2, dan 4', '1, 3, dan 4', '2, 3, dan 4'], 'B'),
            // 18 (C)
            $this->pg('Ketika ulangan PAI berlangsung, Ahmad melihat temannya membuka buku secara diam-diam untuk mendapatkan jawaban. Ahmad sebenarnya mengetahui perbuatan tersebut, tetapi ia memilih mengerjakan soal sesuai kemampuannya sendiri. Berdasarkan cerita tersebut, perilaku Ahmad menunjukkan bahwa kejujuran harus diterapkan karena ....',
                ['Ingin mendapatkan pujian dari guru', 'Takut mendapatkan hukuman dari sekolah', 'Menyadari bahwa Allah Swt. selalu mengawasi setiap perbuatan manusia', 'Ingin memperoleh nilai lebih tinggi daripada temannya'], 'C'),
            // 19 (C)
            $this->pg('Dalam kegiatan kelompok, setiap anggota diminta menyelesaikan tugas masing-masing. Rudi belum menyelesaikan bagiannya, tetapi ia mengatakan kepada kelompok bahwa tugasnya sudah selesai. Jika dikaitkan dengan ajaran Islam, tindakan Rudi menunjukkan bahwa ....',
                ['Kejujuran hanya diperlukan ketika berhadapan dengan guru', 'Seseorang boleh berbohong demi menjaga nama baik', 'Ketidakjujuran dapat merugikan orang lain dan merusak kepercayaan', 'Menyelesaikan tugas kelompok bukan tanggung jawab pribadi'], 'C'),
            // 20 (A)
            $this->pg('Seorang siswa tidak sengaja merusakkan fasilitas sekolah. Ia memiliki kesempatan untuk menyembunyikan kejadian tersebut, tetapi memilih mengakui kesalahannya kepada guru. Mengapa tindakan siswa tersebut patut dicontoh?',
                ['Karena mengakui kesalahan merupakan bagian dari perilaku jujur dan bertanggung jawab', 'Karena guru pasti memberikan hadiah', 'Karena kerusakan fasilitas sekolah tidak perlu dipertanggungjawabkan', 'Karena hal tersebut tidak perlu diberitahukan'], 'A'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 21 (A, C)
            $this->kompleks(
                'Fenomena Gerhana Matahari Cincin (GMC). Badan Meteorologi, Klimatologi, dan Geofisika (BMKG) mengumumkan bahwa pukul 10.15 hingga 13.45 waktu setempat akan terjadi Gerhana Matahari Cincin. Momen puncak gerhana diprediksi berlangsung pada pukul 12.05. Menanggapi fenomena alam tersebut, pengurus Masjid Al-Ikhlas mengimbau warga untuk hadir ke masjid guna melaksanakan salat kusuf secara berjamaah sebelum fase gerhana berakhir.',
                'Berdasarkan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis ketentuan pelaksanaan salat kusuf yang harus diterapkan oleh imam dan jamaah Masjid Al-Ikhlas adalah ....',
                ['Pelaksanaan salat dilakukan sebelum pukul 13.45 karena waktu salat gerhana berakhir saat matahari kembali terang sempurna', 'Imam mengeraskan bacaan surah Al-Fatihah dan surah pendek karena salat dilaksanakan secara berjamaah', 'Setiap rakaat dilaksanakan dengan dua kali berdiri, dua kali membaca Al-Fatihah, dan dua kali rukuk', 'Muazin mengumandangkan azan dan iqamah terlebih dahulu untuk memanggil warga sekitar masjid'],
                ['A', 'C']
            ),
            // 22 (A, B)
            $this->kompleks(
                'Laporan Krisis Air Bersih. Selama enam bulan terakhir, wilayah Kecamatan Mekarjaya mengalami kekeringan ekstrem. Debit air waduk menyusut hingga 80%, lahan pertanian gagal panen, dan warga mulai kesulitan mendapatkan air bersih. Majelis Ulama setempat memutuskan akan menggelar salat Istisqa di lapangan kecamatan pada hari Jumat pagi pekan depan.',
                'Dari pernyataan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang amalan yang tepat dianjurkan oleh ulama kepada warga sebelum hari pelaksanaan salat istisqa adalah ....',
                ['Mengajak seluruh warga berpuasa sunah selama tiga hari berturut-turut sebelum hari pelaksanaan', 'Menganjurkan warga saling memaafkan, bertaubat dari maksiat, dan menghentikan kezaliman sesama', 'Mengimbau warga memakai pakaian terbaik, perhiasan, dan wewangian saat menuju lapangan sebagai bentuk penghormatan', 'Melarang warga membawa anak-anak kecil dan hewan ternak ke lapangan agar tidak mengganggu kekhusyukan'],
                ['A', 'B']
            ),
            // 23 (A, C)
            $this->kompleks(
                'Akibat kecelakaan lalu lintas yang menimpa satu keluarga, warga Kampung Harapan harus menyalatkan dua jenazah sekaligus di masjid setempat, yaitu jenazah Pak Budi dan jenazah putrinya yang bernama Anisa. Ustaz Farhan ditunjuk warga untuk menjadi imam salat jenazah bagi keduanya secara bergantian.',
                'Berdasarkan stimulus di atas, tentukan dua jawaban yang kamu anggap paling benar tentang perbedaan tata cara yang harus diterapkan Ustaz Farhan saat menyalatkan kedua jenazah adalah ....',
                ['Saat menyalatkan jenazah Pak Budi, imam berdiri sejajar dengan arah kepala jenazah; sedangkan untuk jenazah Anisa, imam berdiri sejajar bagian tengah/perut jenazah', 'Jumlah takbir untuk jenazah Pak Budi adalah empat kali, sedangkan untuk jenazah Anisa adalah lima kali', 'Pada takbir ketiga, bacaan doa untuk Pak Budi menggunakan kata ganti “hu” (Allahummaghfir lahu), sedangkan untuk Anisa menggunakan “ha” (Allahummaghfir laha)', 'Jenazah Pak Budi disalatkan secara berjamaah, sedangkan jenazah perempuan lebih utama disalatkan oleh jamaah perempuan saja'],
                ['A', 'C']
            ),
            // 24 (A, C)
            $this->kompleks(
                '“Dan Kami telah menurunkan kitab (Al-Qur’an) kepadamu (Muhammad) dengan membawa kebenaran, yang membenarkan kitab-kitab yang diturunkan sebelumnya dan menjaganya (muhaimin), maka putuskanlah perkara mereka menurut apa yang diturunkan Allah.” Dalam sebuah diskusi lintas agama di sekolah, Rina diminta menjelaskan bagaimana sikap seorang muslim terhadap keberadaan kitab Taurat, Zabur, dan Injil yang ada saat ini dibandingkan dengan Al-Qur’an.',
                'Berdasarkan stimulus ayat dan konteks diskusi di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis sikap beriman kepada kitab-kitab Allah Swt. yang tepat ditunjukkan oleh Rina adalah ....',
                ['Meyakini bahwa Taurat, Zabur, dan Injil yang asli berasal dari Allah Swt. dan diturunkan untuk umat pada zamannya masing-masing', 'Mengamalkan seluruh isi kandungan kitab terdahulu yang beredar saat ini karena semuanya bersumber dari Tuhan yang sama', 'Menjadikan Al-Qur’an sebagai tolok ukur kebenaran (muhaimin) dan pedoman hidup utama yang menyempurnakan syariat kitab-kitab sebelumnya', 'Mengingkari keberadaan nabi dan kitab sebelum Nabi Muhammad Saw. agar kemurnian akidah Islam tetap terjaga'],
                ['A', 'C']
            ),
            // 25 (B, C)
            $this->kompleks(
                '“Untukmu agamamu, dan untukku agamaku” (Q.S. Al-Kafirun: 6). “Wahai manusia, sesungguhnya Kami telah menciptakan kamu dari seorang laki-laki dan seorang perempuan, kemudian Kami menjadikan kamu berbangsa-bangsa dan bersuku-suku agar kamu saling mengenal…” (Q.S. Al-Hujurat: 13). Di kelas 8B terdapat siswa dari berbagai suku dan agama. Saat ketua kelas yang beragama nonmuslim mengadakan acara syukuran ulang tahun di rumahnya, teman-temannya yang muslim diundang untuk hadir.',
                'Berdasarkan stimulus ayat dan ilustrasi tersebut di atas, tentukan dua jawaban yang kamu anggap paling benar tentang analisis sikap toleransi yang ditunjukkan oleh siswa muslim saat menghadiri undangan tersebut adalah ....',
                ['Ikut memimpin atau mengikuti prosesi doa sesuai tata cara agama tuan rumah sebagai wujud solidaritas pertemanan', 'Hadir untuk menjaga silaturahmi serta mengonsumsi makanan dan minuman yang terjamin kehalalannya', 'Memberikan ucapan selamat ulang tahun secara santun dan menghormati tuan rumah tanpa mencampuri ritual ibadahnya', 'Menolak datang secara kasar karena menganggap berteman dengan pemeluk agama lain dilarang oleh syariat Islam'],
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
            // 26 : B, B, S
            $this->bs(
                'Rasulullah saw. bersabda: “Sesungguhnya matahari dan bulan adalah dua tanda di antara tanda-tanda kekuasaan Allah. Keduanya tidak mengalami gerhana karena kematian atau kelahiran seseorang. Jika kalian melihat keduanya (gerhana), maka berdoalah kepada Allah, bertakbirlah, salatlah, dan bersedekahlah.” (HR. Bukhari dan Muslim). Di beberapa daerah terpencil, sebagian warga masih mempercayai bahwa gerhana bulan terjadi karena bulan dimakan makhluk gaib, sehingga ibu hamil dilarang keluar rumah dan warga memukul benda-benda keras untuk mengusir makhluk tersebut. Berdasarkan stimulus hadis dan fenomena sosial di atas, tentukan Benar atau Salah pada pernyataan evaluasi berikut!',
                [
                    ['Mitos ibu hamil yang dikaitkan dengan gerhana bertentangan dengan akidah Islam karena mengaitkan fenomena alam dengan nasib manusia.', true],
                    ['Amalan yang dianjurkan saat gerhana tidak hanya terbatas pada salat, tetapi juga mencakup dimensi sosial berupa sedekah.', true],
                    ['Salat gerhana tetap sah dilaksanakan secara berjamaah meskipun matahari atau bulan sudah kembali bersinar normal.', false],
                ]
            ),
            // 27 : B, S, B
            $this->bs(
                'Desa Suka Makmur terletak di kaki gunung yang dulunya dikenal subur dan kaya mata air. Namun, dalam tiga tahun terakhir, desa ini selalu dilanda krisis air setiap musim kemarau. Hasil investigasi menunjukkan bahwa hutan lindung di bagian hulu telah beralih fungsi menjadi area penebangan liar dan pertambangan ilegal, sehingga tanah kehilangan kemampuan menyerap air. Berdasarkan stimulus keterkaitan antara studi kasus lingkungan di atas dengan hakikat pelaksanaan salat istisqa, tentukan Benar atau Salah pada tabel berikut!',
                [
                    ['Istigfar dalam salat istisqa tidak bermakna jika masyarakat tidak bertaubat dari perbuatan merusak alam dan menebang hutan secara liar.', true],
                    ['Umat Islam cukup mengandalkan salat istisqa tanpa perlu melakukan reboisasi karena turunnya hujan sepenuhnya urusan takdir Allah Swt.', false],
                    ['Bencana kekeringan dalam Islam dipahami sebagai peringatan agar manusia menyeimbangkan ikhtiar batin (doa) dan ikhtiar lahir (menjaga ekosistem).', true],
                ]
            ),
            // 28 : B, B, S
            $this->bs(
                'H. Rahmat, seorang jamaah haji asal Indonesia, dinyatakan wafat di rumah sakit Arab Saudi karena serangan jantung. Sesuai aturan otoritas setempat, jenazah beliau langsung dimandikan, dikafani, disalatkan, dan dimakamkan di pemakaman syar’i, Makkah. Keluarga besar di Indonesia ingin menggelar salat gaib bersama tetangga di masjid dekat rumah. Evaluasilah ketentuan hukum fikih terkait rencana keluarga H. Rahmat berdasarkan stimulus di atas, lalu tentukan Benar atau Salah pada tabel berikut!',
                [
                    ['Keluarga di Indonesia tetap sah melaksanakan salat gaib meskipun jenazah almarhum sudah disalatkan dan dimakamkan di Makkah.', true],
                    ['Niat salat gaib berbeda dengan salat jenazah biasa, namun seluruh rukun dan bacaan dari takbir pertama hingga salam adalah sama.', true],
                    ['Hukum salat jenazah dan salat gaib adalah fardu ’ain, sehingga berdosa besar bagi muslim yang tidak menyalatkannya.', false],
                ]
            ),
            // 29 : B, B, S
            $this->bs(
                'Dalam sejarah kenabian, wahyu Allah Swt. disampaikan kepada para rasul dalam dua bentuk utama, yakni kitab (Taurat, Zabur, Injil, Al-Qur’an) dan suhuf (lembaran-lembaran wahyu yang diterima oleh Nabi Ibrahim a.s. sebanyak 10 suhuf dan Nabi Musa a.s. sebanyak 10 suhuf, serta beberapa nabi lainnya). Berdasarkan stimulus informasi di atas, tentukan Benar atau Salah pada pernyataan evaluasi mengenai perbandingan kitab dan suhuf berikut!',
                [
                    ['Kitab memiliki isi ajaran yang lebih lengkap dan dibukukan secara sistematis, sedangkan suhuf berupa lembaran-lembaran wahyu yang terpisah.', true],
                    ['Nabi Musa a.s. menjadi salah satu rasul istimewa karena menerima wahyu dalam bentuk suhuf sekaligus menerima kitab suci Taurat.', true],
                    ['Umat Islam hanya wajib mengimani wahyu yang berbentuk kitab, sedangkan wahyu berbentuk suhuf tidak wajib diimani karena tidak dibukukan.', false],
                ]
            ),
            // 30 : B, S, B
            $this->bs(
                'Menjelang bulan suci Ramadan, terjadi perbedaan penetapan 1 Ramadan di tengah warga Kampung Damai. Kelompok warga pertama mulai berpuasa pada hari Senin berdasarkan metode hisab, sedangkan kelompok warga kedua mulai berpuasa pada hari Selasa mengikuti sidang isbat pemerintah. Kedua kelompok memiliki dasar dalil fikih yang sama-sama kuat. Tentukanlah Benar atau Salah pada evaluasi sikap warga dalam menyikapi perbedaan penetapan awal Ramadan tersebut pada tabel berikut!',
                [
                    ['Perbedaan dalam cabang ilmu fikih merupakan rahmat dan kekayaan khazanah Islam yang harus disikapi dengan saling menghormati.', true],
                    ['Kelompok yang berpuasa lebih dulu berhak menyalahkan kelompok lain di media sosial agar seluruh warga mengikuti pendapat mereka.', false],
                    ['Menjaga persatuan ukhuwah Islamiyah jauh lebih utama daripada memperdebatkan perbedaan metode penetapan awal bulan yang sah secara syariat.', true],
                ]
            ),
        ];
    }
}