<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Pendidikan Agama Kristen & Budi Pekerti | Kelas VIII | SMP Negeri 01 Namrole
 * Guru  : Yulita Huwae, S.Pd.K., Gr. (users.id = 34, NIP 198407072015042001)
 *
 * Semua kunci jawaban sesuai file kunci guru. Tanda "// ?" menandai soal yang perlu dicek guru.
 *
 * GAMBAR: seeder ini TIDAK mengisi gambar. Soal yang membutuhkan gambar diberi tanda "// GAMBAR".
 *   -> PG no. 11 (gambar komentar penghinaan di media sosial). Unggah manual lewat menu edit soal.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=PakVIIISoalSeeder
 */
class PakVIIISoalSeeder extends Seeder
{
    private const USERNAME_GURU = '198407072015042001';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "Pendidikan Agama Kristen & Budi Pekerti" (id 11).
        $this->simpan('Pendidikan Agama Kristen & Budi Pekerti', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);

        $this->command->warn('Ingat: unggah gambar manual untuk PG no. 11 (komentar penghinaan di media sosial).');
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
            // 1 (C)
            $this->pg('Secara umum, ilmu pengetahuan adalah pengetahuan yang diperoleh sebagai hasil dari penyelidikan atau penelitian pada suatu hal tertentu yang disusun secara sistematis. Ilmu pengetahuan timbul karena adanya dorongan ingin tahu dalam diri manusia. Pernyataan itu menurut ahli ....',
                ['Soekarno', 'Soeharto', 'Soejarno', 'Soetomo'], 'C'),
            // 2 (D)
            $this->pg('Perkembangan teknologi dari awal kehidupan hingga saat ini mengalami perubahan yang didasari dengan kebutuhan manusia yang terus berubah. Zaman ketika manusia mulai memanfaatkan batu untuk mempermudah keseharian adalah teknologi zaman ....',
                ['Kuno', 'Pertengahan', 'Evolusi industri', 'Pra sejarah'], 'D'),
            // 3 (B)
            $this->pg('Ilmu pengetahuan dan teknologi sudah ada sejak dunia dijadikan. Tujuan utama penggunaan IPTEK dalam kehidupan manusia adalah ....',
                ['Merusak seluruh alam ciptaan', 'Perubahan kehidupan masa depan manusia yang lebih baik', 'Menghindari tanggung jawab terhadap lingkungan', 'Menggunakan alam sesuka hati'], 'B'),
            // 4 (A)
            $this->pg('Dewasa ini, perkembangan teknologi kecerdasan buatan (AI) semakin pesat. Sebagai remaja Kristen, tindakan yang tepat dalam memanfaatkan teknologi AI secara positif dan bertanggung jawab adalah ....',
                ['Menggunakan AI untuk membantu kita membuat sebuah poster ajakan untuk beribadah', 'Bergantung pada AI untuk membuat karya yang indah dan sempurna', 'Menggunakan AI untuk membuat konten yang seolah-olah menyerupai aktor film', 'Membuat sebuah konten berdasar AI yang akan diviralkan di media sosial'], 'A'),
            // 5 (D)
            $this->pg('Seorang siswa menghabiskan sebagian besar waktunya bermain game di telepon pintar sehingga lupa belajar dan beribadah. Sikap yang tepat untuk mengatasi masalah tersebut adalah ....',
                ['Terus bermain karena game merupakan hiburan', 'Menggunakan gawai sepanjang malam', 'Berhenti belajar dan fokus bermain', 'Mengatur waktu penggunaan gawai dan mendahulukan tanggung jawab'], 'D'),
            // 6 (B)
            $this->pg('Allah memberikan kemampuan kepada manusia untuk mengembangkan ilmu pengetahuan dan teknologi (IPTEK). Sebagai bentuk rasa syukur atas kemampuan tersebut, manusia hendaknya ....',
                ['Menggunakan teknologi untuk kepentingan pribadi saja', 'Menggunakan IPTEK secara bertanggung jawab', 'Mengembangkan teknologi tanpa memikirkan dampaknya', 'Menghindari semua perkembangan teknologi'], 'B'),
            // 7 (A)
            $this->pg('Mengasihi Allah harus dilakukan dengan segenap hati, jiwa, dan akal budi. Ketika akal budi diberikan kepada manusia untuk menciptakan ilmu pengetahuan dan teknologi, maka setiap hasil dari akal budi manusia seharusnya digunakan untuk mengasihi Tuhan dengan cara ....',
                ['Memberi dampak kebaikan dan kesejahteraan sesama manusia', 'Mengeksplor sebanyak-banyaknya teknologi modern', 'Menggunakan media sosial untuk mencari teman sebanyak-banyaknya', 'Mencari keuntungan sebanyak-banyaknya dalam menggunakan AI'], 'A'),
            // 8 (C)
            $this->pg('Perkembangan media sosial sangat dirasakan dampaknya dalam masyarakat saat ini. Selain dampak positif, juga ada dampak negatif, yang bahkan dapat berbahaya bagi masyarakat. Kita sebagai remaja Kristen harus menggunakan media sosial dengan bijaksana. Salah satu cara bijak menggunakan media sosial adalah ....',
                ['Mengunggah semua informasi pribadi ke publik agar orang lain lebih cepat mendapatkan informasi tentang kita', 'Menyebarkan semua berita tanpa kecuali agar orang lain mendapatkan berita dengan cepat', 'Menggunakan media sosial untuk berbagi informasi bermanfaat dan positif dengan orang lain', 'Mempercayai semua berita yang beredar tanpa memverifikasi dan mencari sumber yang valid'], 'C'),
            // 9 (C)
            $this->pg('Dalam era teknologi yang semakin canggih, banyak terjadi perubahan besar dalam dunia. Manusia dimudahkan dalam melakukan akses terhadap informasi melalui banyak cara. Salah satu tren era digital di mana penggunaan kertas menjadi lebih sedikit disebut ....',
                ['Operating system (OS)', 'Instagram', 'Paperless', 'E-book'], 'C'),
            // 10 (D)
            $this->pg('Aldi sering menggunakan media sosial untuk berbagi informasi. Suatu hari, ia menerima berita tentang bencana alam yang belum dikonfirmasi kebenarannya. Sikap yang sebaiknya dilakukan Aldi sebelum membagikan berita tersebut adalah ....',
                ['Membagikannya langsung agar orang lain segera tahu', 'Menambah informasi lain agar terlihat lebih menarik', 'Menghapus berita tersebut tanpa membaca isinya', 'Memeriksa sumber berita serta memastikan kebenarannya'], 'D'),
            // 11 (B)  // GAMBAR: komentar penghinaan di media sosial, unggah manual lewat aplikasi.
            $this->pg('Seorang pelajar melihat temannya mendapatkan komentar penghinaan di media sosial seperti yang ditunjukkan pada gambar. Tindakan yang paling tepat berdasarkan nilai-nilai Kristiani adalah ....',
                ['Ikut memberikan komentar agar terlihat lucu', 'Memberikan dukungan kepada korban serta mengingatkan pelaku agar menghargai sesama', 'Membagikan komentar tersebut kepada teman-teman lainnya', 'Membiarkan kejadian tersebut karena bukan urusannya'], 'B'),
            // 12 (A)
            $this->pg('Perkembangan media sosial sangat dirasakan dampaknya dalam masyarakat saat ini. Salah satu dampak positif di era digital adalah ....',
                ['Kemudahan dalam mengakses dan menyimpan informasi', 'Ketergantungan manusia pada teknologi', 'Bertambahnya sampah dan beban elektronik', 'Hilangnya interaksi sosial dalam masyarakat'], 'A'),
            // 13 (C)
            $this->pg('Sekolah menyediakan fasilitas internet untuk mendukung pembelajaran. Namun, beberapa siswa justru menggunakan fasilitas tersebut untuk membuka situs yang tidak berkaitan dengan pelajaran. Sikap yang paling tepat untuk menilai keadaan tersebut adalah ....',
                ['Membiarkan karena setiap siswa bebas menggunakan internet', 'Menghapus seluruh fasilitas internet di sekolah', 'Menggunakan internet sesuai kebutuhan pembelajaran serta menaati aturan sekolah', 'Mengikuti kebiasaan teman agar tidak dianggap berbeda'], 'C'),
            // 14 (B)
            $this->pg('Penggunaan teknologi internet secara berlebihan dapat menyebabkan seseorang menjadi malas ke gereja, jarang berdoa, tidak membaca Alkitab, serta mengalami kemerosotan moral. Kondisi tersebut merupakan contoh dampak ....',
                ['Positif dari IPTEK', 'Negatif dari IPTEK', 'Netral dari IPTEK', 'Potensial dari IPTEK'], 'B'),
            // 15 (D)
            $this->pg('Allah menciptakan manusia sebagai makhluk yang saling membutuhkan satu sama lain. Manusia tidak dapat memenuhi seluruh kebutuhan hidupnya tanpa bantuan orang lain. Hal ini menunjukkan bahwa manusia adalah makhluk ....',
                ['Lemah', 'Egois', 'Individual', 'Sosial'], 'D'),
            // 16 (D)
            $this->pg('Varel bersama dengan temannya Kalep sedang bermain di taman. Saat itu mereka melihat seorang nenek tua yang sedang kesulitan mendorong gerobak, bahkan ia beberapa kali terjatuh karena tidak kuat mendorong gerobaknya. Hal yang seharusnya dilakukan oleh Varel dan Kalep adalah ....',
                ['Tidak perlu membantu, karena nenek itu bisa meminta bantuan orang lain', 'Akan mencari orang dewasa yang dapat membantu nenek tersebut', 'Seharusnya mengabaikan nenek tua itu karena mereka hanya seorang anak-anak', 'Seharusnya membantu nenek tersebut karena lebih berbahagia memberi bantuan'], 'D'),
            // 17 (A)  // ? Kunci guru: A (Sombong). Dari isi soal ("tidak mau berbagi... selalu ingin sendiri") opsi D (Egois) juga sangat cocok; mohon dikonfirmasi.
            $this->pg('Gracia merupakan siswa yang pintar. Namun, ia tidak mau berbagi pengetahuan dengan teman-temannya dan selalu ingin mengerjakan segala sesuatu sendiri tanpa melibatkan orang lain. Sikap yang ditunjukkan Gracia mencerminkan sifat ....',
                ['Sombong', 'Narsistik', 'Rendah diri', 'Egois'], 'A'),
            // 18 (C)
            $this->pg('Sebagai remaja Kristen kita diajarkan untuk saling mengasihi dan membantu sesama. Sikap yang tepat dalam menerapkan nilai tolong-menolong berdasarkan nilai Kristen adalah ....',
                ['Menganggap bahwa menolong orang lain merupakan tindakan yang merugikan diri sendiri', 'Menolong orang lain dengan harapan akan mendapatkan pertolongan kembali di kemudian hari', 'Menolong sesama sebagai bentuk kewajiban orang Kristen dan ungkapan syukur kepada Allah', 'Menolong hanya orang yang pernah memberikan bantuan kepada kita'], 'C'),
            // 19 (C)
            $this->pg('Banyak orang memandang bahwa ketika kita menolong orang lain, maka kita akan rugi, yaitu rugi secara waktu, tenaga, uang, dan sebagainya. Sebagai remaja Kristen yang sudah dipelihara oleh Allah, konsep tolong-menolong yang benar adalah bahwa kita menolong orang lain ....',
                ['Merupakan sesuatu yang merugikan diri sendiri', 'Dilakukan supaya di kemudian hari kita juga ditolong', 'Merupakan sebuah kewajiban orang Kristen sebagai rasa syukur', 'Dilakukan kepada orang yang sudah pernah menolong kita untuk membalas budi'], 'C'),
            // 20 (B)
            $this->pg('Zaman ini adalah zaman yang penuh kesulitan dan ketidakpastian. Manusia berusaha mengumpulkan harta di dunia dengan bersusah payah tanpa memperhatikan orang lain di sekitarnya. Sebagai umat Kristen yang percaya kepada Tuhan, sikap kita terhadap keadaan seperti di atas adalah ....',
                ['Ikut berusaha agar tidak kalah dengan orang lain', 'Tidak khawatir terhadap hari esok karena Allah berjanji memelihara kita', 'Bekerja sama dengan teman dalam mencapai kesuksesan', 'Berdoa, berserah kepada Tuhan tanpa melakukan apa-apa'], 'B'),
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
                'Satria sering menggunakan internet hingga larut malam. Akibatnya ia kurang tidur, sulit berkonsentrasi saat belajar, dan nilai sekolahnya menurun. Orang tuanya mengingatkan agar ia lebih bijak menggunakan teknologi.',
                'Berdasarkan stimulus di atas, pilihlah 2 pernyataan yang benar tentang solusi yang paling tepat untuk mengatasi masalah Satria!',
                ['Membuat jadwal penggunaan gawai agar tidak mengganggu kegiatan belajar', 'Menggunakan internet lebih lama supaya terbiasa dengan teknologi', 'Mengutamakan tugas sekolah dan tanggung jawab sebelum bermain gawai', 'Mengabaikan nasihat orang tua karena teknologi merupakan kebutuhan'],
                ['A', 'C']
            ),
            // 2 (A, B)
            $this->kompleks(
                'Perkembangan ilmu pengetahuan dan teknologi memberikan banyak kemudahan bagi manusia. Melalui internet, siswa dapat memperoleh informasi, belajar secara daring, dan mengembangkan kreativitas. Namun, teknologi juga dapat disalahgunakan untuk menyebarkan berita bohong dan melakukan tindakan yang merugikan orang lain.',
                'Berdasarkan stimulus tersebut, pilihlah 2 sikap yang menunjukkan pemahaman bahwa IPTEK merupakan anugerah Allah!',
                ['Menggunakan teknologi untuk menambah pengetahuan dan mengembangkan kemampuan diri', 'Menggunakan IPTEK untuk membantu sesama dan melakukan hal-hal yang bermanfaat', 'Memanfaatkan teknologi untuk menyebarkan informasi tanpa memeriksa kebenarannya', 'Menganggap teknologi sebagai alat untuk memperoleh kesenangan tanpa batas'],
                ['A', 'B']
            ),
            // 3 (A, D)
            $this->kompleks(
                'Sekelompok siswa Kristen membuat video pendek tentang pentingnya menjaga lingkungan. Video tersebut dibagikan melalui media sosial agar banyak orang tergerak untuk tidak membuang sampah sembarangan. Mereka menggunakan kemampuan teknologi untuk menyampaikan pesan kebaikan.',
                'Pilihlah 2 tindakan yang menunjukkan bahwa IPTEK digunakan untuk kemuliaan Allah!',
                ['Membuat konten yang mengajak orang lain melakukan kebaikan', 'Menggunakan video untuk mempermalukan orang yang tidak menjaga lingkungan', 'Membuat konten hanya untuk mendapatkan popularitas meskipun berisi kebohongan', 'Memanfaatkan media sosial untuk menyampaikan pesan yang membangun kehidupan'],
                ['A', 'D']
            ),
            // 4 (B, C)  // ? Di dokumen, pertanyaan menyebut "Rina" padahal tokoh di stimulus adalah Evi; saya ganti menjadi "Evi".
            $this->kompleks(
                'Evi sering mengunggah foto dan aktivitas pribadinya ke media sosial. Suatu hari, ia menerima komentar negatif dari orang lain yang membuatnya merasa sedih. Evi kemudian berpikir untuk membalas komentar tersebut dengan kata-kata kasar.',
                'Pilihlah 2 tindakan yang sebaiknya dilakukan Evi berdasarkan nilai-nilai Kristiani!',
                ['Membalas komentar negatif dengan kata-kata yang lebih menyakitkan', 'Menanggapi komentar dengan sopan dan tidak membalas kejahatan dengan kejahatan', 'Menghindari perdebatan yang tidak membangun di media sosial', 'Mengunggah informasi pribadi orang yang memberikan komentar negatif'],
                ['B', 'C']
            ),
            // 5 (B, D)
            $this->kompleks(
                'Dalam kegiatan pembelajaran PAK, siswa diminta membuat proyek nyata yang menunjukkan bahwa mereka telah memahami pemeliharaan Allah. Proyek tersebut harus mencerminkan kasih, kepedulian, dan tanggung jawab terhadap sesama.',
                'Pilihlah 2 proyek yang sesuai dengan tujuan tersebut!',
                ['Membuat kegiatan mengejek teman yang hidup dalam keterbatasan', 'Membuat kegiatan membersihkan lingkungan sekolah bersama-sama', 'Membiarkan orang lain mengalami kesulitan tanpa memberikan perhatian', 'Mengadakan pengumpulan bantuan bagi masyarakat yang terkena bencana'],
                ['B', 'D']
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
                'Seorang siswa menggunakan internet untuk mencari bahan pelajaran, tetapi ia juga sering membuka situs yang tidak bermanfaat. Guru mengingatkan bahwa seorang pelajar Kristen harus mampu membedakan penggunaan teknologi yang baik dan buruk.',
                [
                    ['Pelajar Kristen harus menggunakan teknologi sesuai nilai-nilai Kristiani.', true],
                    ['Menggunakan internet untuk menyontek merupakan tindakan yang dapat dibenarkan.', false],
                    ['Teknologi sebaiknya dimanfaatkan untuk mendukung kegiatan belajar.', true],
                ]
            ),
            // 2 : S, B, B
            $this->bs(
                'Seorang siswa membuat video pembelajaran tentang pentingnya menghormati orang tua dan guru. Video tersebut dibagikan kepada teman-temannya agar mereka dapat belajar menerapkan sikap hormat dalam kehidupan sehari-hari.',
                [
                    ['Teknologi tidak dapat digunakan untuk menyampaikan nilai-nilai Kristiani.', false],
                    ['Membuat video yang mendidik merupakan salah satu pemanfaatan IPTEK secara positif.', true],
                    ['Menggunakan kemampuan teknologi untuk mengajarkan kebaikan dapat menjadi bentuk pelayanan.', true],
                ]
            ),
            // 3 : B, B, S
            $this->bs(
                'Rafael menggunakan internet untuk mengerjakan tugas PAK. Ia menemukan berbagai artikel yang berkaitan dengan materi pembelajaran. Namun, ia memilih menyalin seluruh isi artikel tanpa mencantumkan sumbernya.',
                [
                    ['Menggunakan internet untuk mencari referensi belajar merupakan hal yang positif.', true],
                    ['Informasi dari internet perlu dipahami dan diolah dengan pemikiran sendiri.', true],
                    ['Menyalin karya orang lain tanpa mencantumkan sumber merupakan tindakan yang jujur.', false],
                ]
            ),
            // 4 : B, S, B
            $this->bs(
                'Keluarga Dina mengalami musibah banjir. Rumah mereka mengalami kerusakan. Walaupun sedih, mereka tetap berdoa, saling menguatkan, dan menerima bantuan dari tetangga serta masyarakat.',
                [
                    ['Kesulitan hidup dapat dihadapi dengan iman, doa, dan usaha.', true],
                    ['Ketika mengalami musibah, manusia harus kehilangan pengharapan kepada Allah.', false],
                    ['Bantuan dari sesama dapat menjadi wujud pemeliharaan Allah.', true],
                ]
            ),
            // 5 : B, B, S
            $this->bs(
                'Revan adalah seorang pelajar Kristen yang tinggal bersama keluarganya. Setiap hari, ia mendapatkan makanan, kasih sayang, perlindungan, dan kesempatan untuk bersekolah. Namun, Revan sering menganggap semua hal tersebut sebagai sesuatu yang biasa sehingga ia jarang mengucap syukur. Suatu hari, ia melihat seorang anak yang harus bekerja membantu orang tuanya dan tidak memiliki kesempatan bersekolah. Revan mulai menyadari bahwa kesempatan belajar, keluarga, dan kebutuhan hidup yang diterimanya merupakan bentuk pemeliharaan Allah.',
                [
                    ['Kesadaran Revan untuk mensyukuri pemeliharaan Allah merupakan respons yang tepat.', true],
                    ['Sikap Revan yang mulai menyadari dan mensyukuri berkat berupa keluarga, makanan, serta kesempatan belajar merupakan respons yang tepat terhadap pemeliharaan Allah.', true],
                    ['Revan tidak perlu belajar dan membantu orang tuanya karena Allah memelihara hidupnya.', false],
                ]
            ),
        ];
    }
}