<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Pendidikan Agama Kristen & Budi Pekerti | Kelas VIII | SMP Negeri 01 Namrole
 * Guru  : Yulita Huwae, S.Pd.K., Gr. (users.id = 34)
 *
 * Isi: 20 PG, 5 PG kompleks, 5 benar/salah. Kunci sesuai file kunci guru.
 * Soal PG no. 11 memakai gambar 'soal/pak-viii-no11.jpg' (salin soal-pak-viii-no11.jpg
 * ke storage/app/public/soal/pak-viii-no11.jpg).
 *
 * Jalankan: php artisan db:seed --class=PakKelasVIIISoalSeeder
 */
class PakKelasVIIISoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '198407072015042001';

    public function run(): void
    {
        $this->simpan(
            'Pendidikan Agama Kristen & Budi Pekerti',
            $this->daftarSoal(),
            self::USERNAME_GURU
        );
    }

    /* ------------------------------------------------------------------ */
    /* Daftar soal                                                        */
    /* ------------------------------------------------------------------ */

    private function daftarSoal(): array
    {
        return [
            // ==================== PILIHAN GANDA (20) ====================

            // 1
            $this->pg(
                'Secara umum, Ilmu pengetahuan adalah pengetahuan yang diperoleh sebagai hasil dari penyelidikan atau penelitian pada suatu hal tertentu yang disusun secara sistematis. Ilmu pengetahuan timbul karena adanya dorongan ingin tahu dalam diri manusia. Pernyataan itu menurut ahli ....',
                [
                    'A' => 'Soekarno',
                    'B' => 'Soeharto',
                    'C' => 'Soejarno',
                    'D' => 'Soetomo',
                ],
                'C'
            ),
            // 2
            $this->pg(
                'Perkembangan teknologi dari awal kehidupan hingga saat ini, mengalami perubahan yang didasari dengan kebutuhan manusia yang terus berubah. Zaman dimana manusia mulai memanfaatkan batu untuk mempermudah keseharian adalah teknologi zaman ....',
                [
                    'A' => 'Kuno',
                    'B' => 'Pertengahan',
                    'C' => 'Evolusi industri',
                    'D' => 'Pra sejarah',
                ],
                'D'
            ),
            // 3
            $this->pg(
                'Ilmu pengetahuan dan teknologi sudah ada sejak dunia dijadikan. Tujuan utama penggunaan IPTEK dalam kehidupan manusia adalah ....',
                [
                    'A' => 'Merusak seluruh alam ciptaan',
                    'B' => 'Perubahan kehidupan masa depan manusia yang lebih baik',
                    'C' => 'Menghindari tanggung jawab terhadap lingkungan',
                    'D' => 'Menggunakan alam sesuka hati',
                ],
                'B'
            ),
            // 4
            $this->pg(
                'Dewasa ini, perkembangan teknologi kecerdasan buatan (AI) semakin pesat. Sebagai remaja Kristen, tindakan yang tepat dalam memanfaatkan teknologi AI secara positif dan bertanggung jawab adalah ....',
                [
                    'A' => 'Menggunakan AI untuk membantu kita membuat sebuah poster ajakan untuk beribadah',
                    'B' => 'Bergantung pada AI untuk membuat karya yang indah dan sempurna',
                    'C' => 'Menggunakan AI untuk membuat konten yang seolah – olah menyerupai aktor film',
                    'D' => 'Membuat sebuah konten berdasar AI yang akan diviralkan di media sosial',
                ],
                'A'
            ),
            // 5
            $this->pg(
                'Seorang siswa menghabiskan sebagian besar waktunya bermain game di telepon pintar sehingga lupa belajar dan beribadah. Sikap yang tepat untuk mengatasi masalah tersebut adalah ....',
                [
                    'A' => 'Terus bermain karena game merupakan hiburan',
                    'B' => 'Menggunakan gawai sepanjang malam',
                    'C' => 'Berhenti belajar dan fokus bermain',
                    'D' => 'Mengatur waktu penggunaan gawai dan mendahulukan tanggung jawab',
                ],
                'D'
            ),
            // 6
            $this->pg(
                'Allah memberikan kemampuan kepada manusia untuk mengembangkan ilmu pengetahuan dan teknologi (IPTEK). Sebagai bentuk rasa syukur atas kemampuan tersebut, manusia hendaknya ....',
                [
                    'A' => 'Menggunakan teknologi untuk kepentingan pribadi saja',
                    'B' => 'Menggunakan IPTEK secara bertanggung jawab',
                    'C' => 'Mengembangkan teknologi tanpa memikirkan dampaknya',
                    'D' => 'Menghindari semua perkembangan teknologi',
                ],
                'B'
            ),
            // 7
            $this->pg(
                'Mengasihi Allah harus dilakukan dengan segenap hati, jiwa dan akal budi. Ketika akal budi diberikan kepada manusia untuk menciptakan ilmu pengetahuan dan teknologi, maka setiap hasil dari akal budi manusia seharusnya digunakan untuk mengasihi Tuhan dengan cara ....',
                [
                    'A' => 'Memberi dampak kebaikan dan kesejahteraan sesama manusia',
                    'B' => 'Mengeksplor sebanyak – banyaknya teknologi modern',
                    'C' => 'Menggunakan media sosial untuk mencari teman sebanyak – banyaknya',
                    'D' => 'Mencari keuntungan sebanyak – banyaknya dalam menggunakan AI',
                ],
                'A'
            ),
            // 8
            $this->pg(
                'Perkembangan media sosial sangat dirasakan dampaknya dalam masyarakat saat ini. Selain dampak positif, juga ada dampak negatif, yang bahkan dapat berbahaya bagi masyarakat. Kita sebagai remaja Kristen harus menggunakan media sosial dengan bijaksana. Salah satu cara bijak menggunakan media adalah ....',
                [
                    'A' => 'Mengunggah semua informasi pribadi ke publik agar orang lain lebih cepat mendapatkan informasi tentang kita',
                    'B' => 'Menyebarkan semua berita tanpa kecuali agar orang lain mendapatkan berita dengan cepat',
                    'C' => 'Menggunakan media sosial untuk berbagi informasi bermanfaat dan positif dengan orang lain',
                    'D' => 'Mempercayai semua berita yang beredar tanpa memverifikasi dan mencari sumber yang valid',
                ],
                'C'
            ),
            // 9
            $this->pg(
                'Dalam era teknologi yang semakin canggih, banyak terjadi perubahan besar dalam dunia. Manusia dimudahkan dalam melakukan akses terhadap informasi melalui banyak cara. Salah satu tren era digital di mana penggunaan kertas menjadi lebih sedikit disebut ....',
                [
                    'A' => 'Operating system (OS)',
                    'B' => 'Instagram',
                    'C' => 'Paperless',
                    'D' => 'E-book',
                ],
                'C'
            ),
            // 10
            $this->pg(
                'Aldi sering menggunakan media sosial untuk berbagi informasi. Suatu hari, ia menerima berita tentang bencana alam yang belum dikonfirmasi kebenarannya. Sikap yang sebaiknya dilakukan Aldi sebelum membagikan berita tersebut adalah ....',
                [
                    'A' => 'Membagikannya langsung agar orang lain segera tahu',
                    'B' => 'Menambah informasi lain agar terlihat lebih menarik',
                    'C' => 'Menghapus berita tersebut tanpa membaca isinya',
                    'D' => 'Memeriksa sumber berita serta memastikan kebenarannya',
                ],
                'D'
            ),
            // 11 (ada gambar: soal-pak-viii-no11.jpg)
            $this->pg(
                'Seorang pelajar melihat temannya mendapatkan komentar penghinaan di media sosial seperti yang ditunjukkan pada gambar. Tindakan yang paling tepat berdasarkan nilai – nilai Kristiani adalah ....',
                [
                    'A' => 'Ikut memberikan komentar agar terlihat lucu',
                    'B' => 'Memberikan dukungan kepada korban serta mengingatkan pelaku agar menghargai sesama',
                    'C' => 'Membagikan komentar tersebut kepada teman – teman lainnya',
                    'D' => 'Membiarkan kejadian tersebut karena bukan urusannya',
                ],
                'B',
                null,
                'soal/pak-viii-no11.jpg'
            ),
            // 12
            $this->pg(
                'Perkembangan media sosial sangat dirasakan dampaknya dalam masyarakat saat ini. Salah satu dampak positif di era digital adalah ....',
                [
                    'A' => 'Kemudahan dalam mengakses dan menyimpan informasi',
                    'B' => 'Ketergantungan manusia pada teknologi',
                    'C' => 'Bertambahnya sampah dan beban elektronik',
                    'D' => 'Hilangnya interaksi sosial dalam masyarakat',
                ],
                'A'
            ),
            // 13
            $this->pg(
                'Sekolah menyediakan fasilitas internet untuk mendukung pembelajaran. Namun, beberapa siswa justru menggunakan fasilitas tersebut untuk membuka situs yang tidak berkaitan dengan pelajaran. Sikap yang paling tepat untuk menilai keadaan tersebut adalah ....',
                [
                    'A' => 'Membiarkan karena setiap siswa bebas menggunakan internet',
                    'B' => 'Menghapus seluruh fasilitas internet di sekolah',
                    'C' => 'Menggunakan internet sesuai kebutuhan pembelajaran serta menaati aturan sekolah',
                    'D' => 'Mengikuti kebiasaan teman agar tidak dianggap berbeda',
                ],
                'C'
            ),
            // 14
            $this->pg(
                'Penggunaan teknologi internet secara berlebihan dapat menyebabkan seseorang menjadi malas ke gereja, jarang berdoa, tidak membaca Alkitab, serta mengalami kemerosotan moral. Kondisi tersebut merupakan contoh dampak ....',
                [
                    'A' => 'Positif dari IPTEK',
                    'B' => 'Negatif dari IPTEK',
                    'C' => 'Netral dari IPTEK',
                    'D' => 'Potensial dari IPTEK',
                ],
                'B'
            ),
            // 15
            $this->pg(
                'Allah menciptakan manusia sebagai makhluk yang saling membutuhkan satu sama lain. Manusia tidak dapat memenuhi seluruh kebutuhan hidupnya tanpa bantuan orang lain. Hal ini menunjukkan bahwa manusia adalah makhluk ....',
                [
                    'A' => 'Lemah',
                    'B' => 'Egois',
                    'C' => 'Individual',
                    'D' => 'Sosial',
                ],
                'D'
            ),
            // 16
            $this->pg(
                'Varel bersama dengan temannya Kalep sedang bermain di taman. Saat itu mereka melihat seorang nenek tua yang sedang kesulitan mendorong gerobak, bahkan ia beberapa kali terjatuh karena tidak kuat mendorong gerobaknya. Hal yang seharusnya dilakukan oleh Varel dan Kalep adalah ....',
                [
                    'A' => 'Tidak perlu membantu, karena nenek itu bisa meminta bantuan orang lain',
                    'B' => 'Akan mencari orang dewasa yang dapat membantu nenek tersebut',
                    'C' => 'Seharusnya mengabaikan nenek tua itu karena mereka hanya seorang anak - anak',
                    'D' => 'Seharusnya membantu nenek tersebut karena lebih berbahagia memberi bantuan',
                ],
                'D'
            ),
            // 17
            $this->pg(
                'Gracia merupakan siswa yang pintar. Namun, ia tidak mau berbagi pengetahuan dengan teman – temannya dan selalu ingin mengerjakan segala sesuatu sendiri tanpa melibatkan orang lain. Sikap yang ditunjukkan Gracia mencerminkan sifat ....',
                [
                    'A' => 'Sombong',
                    'B' => 'Narsistik',
                    'C' => 'Rendah diri',
                    'D' => 'Egois',
                ],
                'A'
            ),
            // 18
            $this->pg(
                'Sebagai remaja Kristen kita diajarkan untuk saling mengasihi dan membantu sesama. Sikap yang tepat dalam menerapkan nilai tolong – menolong berdasarkan nilai Kristen adalah ....',
                [
                    'A' => 'Menganggap bahwa menolong orang lain merupakan tindakan yang merugikan diri sendiri',
                    'B' => 'Menolong orang lain dengan harapan akan mendapatkan pertolongan kembali di kemudian hari',
                    'C' => 'Menolong sesama sebagai bentuk kewajiban orang Kristen dan ungkapan syukur kepada Allah',
                    'D' => 'Menolong hanya orang yang pernah memberikan bantuan kepada kita',
                ],
                'C'
            ),
            // 19
            $this->pg(
                'Banyak orang memandang bahwa ketika kita menolong orang lain, maka kita akan rugi yaitu rugi secara waktu, tenaga, uang dan sebagainya. Sebagai remaja Kristen yang sudah dipelihara oleh Allah, konsep tolong – menolong yang benar adalah bahwa kita menolong orang lain ....',
                [
                    'A' => 'Merupakan sesuatu yang merugikan diri sendiri',
                    'B' => 'Dilakukan supaya di kemudian hari kita juga ditolong',
                    'C' => 'Merupakan sebuah kewajiban orang Kristen sebagai rasa syukur',
                    'D' => 'Dilakukan kepada orang yang sudah pernah menolong kita untuk membalas budi',
                ],
                'C'
            ),
            // 20
            $this->pg(
                'Zaman ini adalah zaman yang penuh kesulitan dan ketidakpastian. Manusia berusaha mengumpulkan harta di dunia dengan bersusah payah tanpa memperhatikan orang lain di sekitarnya. Sebagai umat Kristen yang percaya kepada Tuhan, sikap kita terhadap keadaan seperti di atas adalah ....',
                [
                    'A' => 'Ikut berusaha agar tidak kalah dengan orang lain',
                    'B' => 'Tidak khawatir terhadap hari esok karena Allah berjanji memelihara kita',
                    'C' => 'Bekerjasama dengan teman dalam mencapai kesuksesan',
                    'D' => 'Berdoa, berserah kepada Tuhan tanpa melakukan apa - apa',
                ],
                'B'
            ),

            // ================= PILIHAN GANDA KOMPLEKS (5) =================

            // K1
            $this->kompleks(
                'Berdasarkan stimulus di atas, pilihlah 2 pernyataan yang benar tentang solusi yang paling tepat untuk mengatasi masalah Satria adalah ....',
                [
                    'A' => 'Membuat jadwal penggunaan gawai agar tidak mengganggu kegiatan belajar',
                    'B' => 'Menggunakan internet lebih lama supaya terbiasa dengan teknologi',
                    'C' => 'Mengutamakan tugas sekolah dan tanggung jawab sebelum bermain gawai',
                    'D' => 'Mengabaikan nasihat orang tua karena teknologi merupakan kebutuhan',
                ],
                ['A', 'C'],
                'Satria sering menggunakan internet hingga larut malam. Akibatnya ia kurang tidur, sulit berkonsentrasi saat belajar dan nilai sekolahnya menurun. Orang tuanya mengingatkan agar ia lebih bijak menggunakan teknologi.'
            ),
            // K2
            $this->kompleks(
                'Berdasarkan stimulus tersebut, sikap yang menunjukkan pemahaman bahwa IPTEK merupakan anugerah Allah adalah ....',
                [
                    'A' => 'Menggunakan teknologi untuk menambah pengetahuan dan mengembangkan kemampuan diri',
                    'B' => 'Menggunakan IPTEK untuk membantu sesama dan melakukan hal-hal yang bermanfaat',
                    'C' => 'Memanfaatkan teknologi untuk menyebarkan informasi tanpa memeriksa kebenarannya',
                    'D' => 'Menganggap teknologi sebagai alat untuk memperoleh kesenangan tanpa batas',
                ],
                ['A', 'B'],
                'Perkembangan ilmu pengetahuan dan teknologi memberikan banyak kemudahan bagi manusia. Melalui internet, siswa dapat memperoleh informasi, belajar secara daring, dan mengembangkan kreativitas. Namun, teknologi juga dapat disalahgunakan untuk menyebarkan berita bohong dan melakukan tindakan yang merugikan orang lain.'
            ),
            // K3
            $this->kompleks(
                'Tindakan yang menunjukkan bahwa IPTEK digunakan untuk kemuliaan Allah adalah ....',
                [
                    'A' => 'Membuat konten yang mengajak orang lain melakukan kebaikan',
                    'B' => 'Menggunakan video untuk mempermalukan orang yang tidak menjaga lingkungan',
                    'C' => 'Membuat konten hanya untuk mendapatkan popularitas meskipun berisi kebohongan',
                    'D' => 'Memanfaatkan media sosial untuk menyampaikan pesan yang membangun kehidupan',
                ],
                ['A', 'D'],
                'Sekelompok siswa Kristen membuat video pendek tentang pentingnya menjaga lingkungan. Video tersebut dibagikan melalui media sosial agar banyak orang tergerak untuk tidak membuang sampah sembarangan. Mereka menggunakan kemampuan teknologi untuk menyampaikan pesan kebaikan.'
            ),
            // K4
            $this->kompleks(
                'Tindakan yang sebaiknya dilakukan Evi berdasarkan nilai-nilai Kristiani adalah ....',
                [
                    'A' => 'Membalas komentar negatif dengan kata-kata yang lebih menyakitkan',
                    'B' => 'Menanggapi komentar dengan sopan dan tidak membalas kejahatan dengan kejahatan',
                    'C' => 'Menghindari perdebatan yang tidak membangun di media sosial',
                    'D' => 'Mengunggah informasi pribadi orang yang memberikan komentar negatif',
                ],
                ['B', 'C'],
                'Evi sering mengunggah foto dan aktivitas pribadinya ke media sosial. Suatu hari, ia menerima komentar negatif dari orang lain yang membuatnya merasa sedih. Evi kemudian berpikir untuk membalas komentar tersebut dengan kata-kata kasar.'
            ),
            // K5
            $this->kompleks(
                'Dua proyek yang sesuai dengan tujuan tersebut adalah ....',
                [
                    'A' => 'Membuat kegiatan mengejek teman yang hidup dalam keterbatasan',
                    'B' => 'Membuat kegiatan membersihkan lingkungan sekolah bersama-sama',
                    'C' => 'Membiarkan orang lain mengalami kesulitan tanpa memberikan perhatian',
                    'D' => 'Mengadakan pengumpulan bantuan bagi masyarakat yang terkena bencana',
                ],
                ['B', 'D'],
                'Dalam kegiatan pembelajaran PAK, siswa diminta membuat proyek nyata yang menunjukkan bahwa mereka telah memahami pemeliharaan Allah. Proyek tersebut harus mencerminkan kasih, kepedulian, dan tanggung jawab terhadap sesama.'
            ),

            // ===================== BENAR / SALAH (5) =====================

            // BS1
            $this->bs(
                'Seorang siswa menggunakan internet untuk mencari bahan pelajaran, tetapi ia juga sering membuka situs yang tidak bermanfaat. Guru mengingatkan bahwa seorang pelajar Kristen harus mampu membedakan penggunaan teknologi yang baik dan buruk.',
                [
                ['Pelajar Kristen harus menggunakan teknologi sesuai nilai-nilai Kristiani', true],
                ['Menggunakan internet untuk menyontek merupakan tindakan yang dapat dibenarkan.', false],
                ['Teknologi sebaiknya dimanfaatkan untuk mendukung kegiatan belajar', true],
                ]
            ),
            // BS2
            $this->bs(
                'Seorang siswa membuat video pembelajaran tentang pentingnya menghormati orang tua dan guru. Video tersebut dibagikan kepada teman-temannya agar mereka dapat belajar menerapkan sikap hormat dalam kehidupan sehari-hari.',
                [
                ['Teknologi tidak dapat digunakan untuk menyampaikan nilai-nilai Kristiani', false],
                ['Membuat video yang mendidik merupakan salah satu pemanfaatan IPTEK secara positif', true],
                ['Menggunakan kemampuan teknologi untuk mengajarkan kebaikan dapat menjadi bentuk pelayanan', true],
                ]
            ),
            // BS3
            $this->bs(
                'Rafael menggunakan internet untuk mengerjakan tugas PAK. Ia menemukan berbagai artikel yang berkaitan dengan materi pembelajaran. Namun, ia memilih menyalin seluruh isi artikel tanpa mencantumkan sumbernya.',
                [
                ['Menggunakan internet untuk mencari referensi belajar merupakan hal yang positif', true],
                ['Informasi dari internet perlu dipahami dan diolah dengan pemikiran sendiri', true],
                ['Menyalin karya orang lain tanpa mencantumkan sumber merupakan tindakan yang jujur', false],
                ]
            ),
            // BS4
            $this->bs(
                'Keluarga Dina mengalami musibah banjir. Rumah mereka mengalami kerusakan. Walaupun sedih, mereka tetap berdoa, saling menguatkan, dan menerima bantuan dari tetangga serta masyarakat.',
                [
                ['Kesulitan hidup dapat dihadapi dengan iman, doa, dan usaha.', true],
                ['Ketika mengalami musibah, manusia harus kehilangan pengharapan kepada Allah.', false],
                ['Bantuan dari sesama dapat menjadi wujud pemeliharaan Allah', true],
                ]
            ),
            // BS5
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