<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : PJOK | Kelas VII | SMP Negeri 01 Namrole
 * Guru  : username/NIP 1994021320242120261
 *
 * Kunci jawaban mengikuti file KUNCI_JAWABAN_PJOK_KELAS_7.docx.
 * Soal tidak memakai gambar, jadi tidak ada langkah menyalin aset.
 *
 * SEBELUM DIJALANKAN:
 *  1. Pastikan nama mapel pada tabel `mapel` persis "PJOK" (ubah MAPEL di bawah jika berbeda).
 *  2. Pastikan ada user dengan kolom username = USERNAME_GURU.
 *
 * Jalankan: php artisan db:seed --class=PjokVIISoalSeeder
 */
class PjokVIISoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '1994021320242120261';
    private const MAPEL = 'PJOK';

    public function run(): void
    {
        $this->simpan(self::MAPEL, array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah(),
        ), self::USERNAME_GURU);
    }

    /* ------------------------------------------------------------------ */
    /* Helper                                                             */
    /* ------------------------------------------------------------------ */

    /** PG: 4 opsi (A-D), $kunci = huruf jawaban benar. */
    private function butirPg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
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

    /** PG kompleks: $kunci = array huruf jawaban benar, mis. ['A', 'B']. */
    private function butirKompleks(string $stimulus, string $pertanyaan, array $opsi, array $kunci): array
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
    private function butirBs(string $stimulus, array $pernyataan, ?string $gambar = null): array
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
            $this->butirPg(
                'Berdasarkan situasi tersebut, teknik yang digunakan Riko adalah ....',
                [
                    'Bounce pass, karena bola dipantulkan ke lantai',
                    'Chest pass, karena bola dioper dari depan dada',
                    'Overhead pass, karena bola dilempar dari atas kepala',
                    'Shooting, karena bola diarahkan menuju ring',
                ],
                'B',
                'Pada pembelajaran PJOK di SMP Negeri 01 Namrole, Ibu Kalsum menyampaikan materi tentang permainan bola basket. Dalam kegiatan praktik, tim kelas VII A melaksanakan pertandingan sederhana. Ketika bola berada di tangan Riko, dua pemain lawan segera mendekatinya sehingga ruang geraknya menjadi terbatas. Riko melihat seorang teman berada dalam posisi bebas di dekat bagian tengah lapangan. Ia kemudian mengoper bola menggunakan kedua tangan dari depan dada agar bola dapat diterima temannya dengan cepat dan tepat.'
            ),
            // 2 (B)
            $this->butirPg(
                'Urutan teknik yang dilakukan tim Rani adalah ....',
                [
                    'Smash – servis – passing',
                    'Passing bawah – passing atas – smash',
                    'Blocking – smash – servis',
                    'Servis – blocking – passing',
                ],
                'B',
                'Dalam pertandingan bola voli, tim Rani menerima servis dari lawan. Pemain pertama menerima bola menggunakan passing bawah. Pemain kedua kemudian mengumpankan bola kepada pemain ketiga, dan pemain ketiga melakukan smash ke daerah lawan.'
            ),
            // 3 (C)
            $this->butirPg(
                'Teknik yang dilakukan Andi disebut ....',
                ['Shooting', 'Passing', 'Dribbling', 'Rebound'],
                'C',
                'Andi dan teman-temannya sedang bermain bola basket di lapangan sekolah. Andi membawa bola sambil memantulkannya ke lantai menggunakan satu tangan.'
            ),
            // 4 (B)
            $this->butirPg(
                'Gerakan yang dilakukan Budi bertujuan untuk ....',
                ['Menghindari bola', 'Menangkap bola', 'Memukul bola', 'Melempar bola'],
                'B',
                'Ketika bermain kasti, Budi melihat bola datang ke arahnya. Ia segera membuka kedua tangannya dan memperhatikan arah datangnya bola agar dapat menangkapnya dengan baik.'
            ),
            // 5 (A)
            $this->butirPg(
                'Teknik yang dilakukan Rina disebut ....',
                ['Passing', 'Shooting', 'Dribbling', 'Blocking'],
                'A',
                'Saat bermain bola basket, Rina melihat temannya berada dalam posisi bebas. Rina kemudian memberikan bola kepada temannya agar ia dapat melakukan tembakan ke arah ring.'
            ),
            // 6 (B)
            $this->butirPg(
                'Teknik yang paling tepat dilakukan Andi adalah ....',
                [
                    'Melakukan shooting dari posisi yang sulit',
                    'Melakukan passing kepada Budi yang berada dalam posisi bebas',
                    'Melakukan dribbling menuju dua pemain lawan',
                    'Memegang bola sampai pemain lawan menjauh',
                ],
                'B',
                'Dalam pertandingan bola basket antarkelas, kelompok Andi sedang melakukan serangan. Andi membawa bola, tetapi dua pemain lawan menghadangnya. Sementara itu, Budi berada di sisi kanan lapangan tanpa penjagaan ketat. Andi ingin mempertahankan penguasaan bola sekaligus membuka peluang serangan.'
            ),
            // 7 (B)
            $this->butirPg(
                'Kesalahan utama yang dilakukan Riko adalah ....',
                [
                    'Tidak menggunakan kedua tangan secara bergantian untuk memantulkan bola',
                    'Tidak memperhatikan situasi lapangan dan kurang mengontrol pantulan bola',
                    'Tidak melakukan shooting setelah menggiring bola',
                    'Tidak mengoper bola kepada wasit',
                ],
                'B',
                'Ketika pertandingan berlangsung, Riko menggiring bola dengan pantulan yang terlalu tinggi dan pandangannya selalu tertuju pada bola. Akibatnya, ia tidak menyadari adanya pemain lawan di depannya sehingga kehilangan penguasaan bola.'
            ),
            // 8 (A)
            $this->butirPg(
                'Strategi pertahanan yang paling sesuai dengan arahan tersebut adalah ....',
                ['Man to man defense', 'Fast break', 'Give and go', 'Dribbling'],
                'A',
                'Dalam pertandingan bola basket, tim kelas VII A menghadapi lawan yang memiliki kemampuan menggiring dan mengoper bola dengan baik. Ibu Kalsum mengamati bahwa beberapa pemain bertahan hanya memperhatikan bola dan tidak menjaga posisi lawan. Akibatnya, pemain lawan sering mendapatkan ruang kosong untuk melakukan tembakan. Ibu Kalsum kemudian mengarahkan setiap pemain agar menjaga lawan masing-masing, memperhatikan pergerakan bola, dan saling membantu ketika diperlukan.'
            ),
            // 9 (B)
            $this->butirPg(
                'Agar peluang mencetak angka lebih besar, Siti seharusnya ....',
                [
                    'Menembak bola sekuat-kuatnya tanpa memperhatikan sasaran',
                    'Melakukan gerakan shooting dengan keseimbangan tubuh dan arah tembakan yang tepat',
                    'Mengoper bola kepada pemain lawan',
                    'Menggiring bola menjauhi ring',
                ],
                'B',
                'Dalam pertandingan final, tim SMP Negeri 01 Namrole tertinggal dua angka. Siti mendapatkan kesempatan menembak dari posisi yang cukup dekat dengan ring tanpa gangguan pemain lawan. Namun, ia melempar bola dengan terburu-buru tanpa memperhatikan arah ring.'
            ),
            // 10 (C)
            $this->butirPg(
                'Berapakah jumlah pemain dalam satu tim bola voli yang berada di lapangan?',
                ['4 orang', '5 orang', '6 orang', '7 orang'],
                'C',
                'Pada hari Senin, Andi dan teman-temannya bermain bola voli di lapangan sekolah. Mereka membentuk dua kelompok. Setiap kelompok terdiri atas enam pemain.'
            ),
            // 11 (C)
            $this->butirPg(
                'Teknik serangan yang dilakukan pemain ketiga disebut ....',
                ['Blocking', 'Servis', 'Smash', 'Passing'],
                'C',
                'Saat pertandingan bola voli antarkelas berlangsung di SMP Negeri 01 Namrole, tim kelas VII A mendapatkan kesempatan menyerang. Pemain pertama menerima bola menggunakan passing bawah. Pemain kedua mengatur bola dengan passing atas, sedangkan pemain ketiga melompat dan memukul bola dengan kuat ke daerah kosong lawan. Strategi tersebut berhasil menghasilkan angka karena lawan tidak mampu mengembalikan bola.'
            ),
            // 12 (A)
            $this->butirPg(
                'Kesalahan utama yang perlu diperbaiki Gilang adalah ....',
                [
                    'Mengarahkan pukulan dan mengontrol kekuatan servis',
                    'Menggunakan kedua tangan untuk menangkap bola',
                    'Berdiri membelakangi net ketika melakukan servis',
                    'Mengganti servis dengan teknik heading',
                ],
                'A',
                'Pada praktik PJOK, Ibu Kalsum meminta peserta didik melakukan servis atas. Gilang mendapat giliran pertama. Ia melambungkan bola ke atas, kemudian memukulnya menggunakan telapak tangan. Namun, karena kurang memperhatikan arah pukulan dan kekuatan tangan, bola justru melambung keluar melewati garis belakang lapangan lawan. Teman-temannya diminta menganalisis penyebab kegagalan tersebut.'
            ),
            // 13 (B)
            $this->butirPg(
                'Pada tahun berapakah permainan bola voli diciptakan?',
                ['1891', '1895', '1900', '1945'],
                'B',
                'Guru PJOK menjelaskan bahwa permainan bola voli pertama kali diciptakan oleh William G. Morgan.'
            ),
            // 14 (B)
            $this->butirPg(
                'Pelanggaran yang dilakukan Dimas disebut ....',
                ['Traveling', 'Double dribble', 'Personal foul', 'Three-second violation'],
                'B',
                'Dalam pertandingan antarkelas di SMP Negeri 01 Namrole, tim kelas VII sedang melakukan serangan. Dimas membawa bola sambil menggiringnya menggunakan tangan kanan. Setelah berhenti dan memegang bola dengan kedua tangan, ia kembali menggiring bola tanpa terlebih dahulu mengoper atau melakukan tembakan. Wasit kemudian menghentikan permainan karena tindakan tersebut melanggar peraturan.'
            ),
            // 15 (C)
            $this->butirPg(
                'Teknik yang digunakan Andi adalah ....',
                ['Passing bawah', 'Servis bawah', 'Passing atas', 'Smash'],
                'C',
                'Dalam latihan bola voli, Andi menerima bola yang datang melambung tinggi di atas kepala. Ia kemudian menempatkan kedua tangan di depan dahi dengan jari-jari terbuka untuk mendorong bola ke arah rekannya.'
            ),
            // 16 (C)
            $this->butirPg(
                'Berapakah ukuran keliling bola voli standar?',
                ['50–55 cm', '60–65 cm', '65–67 cm', '80–85 cm'],
                'C',
                'Saat pelajaran PJOK, guru meminta peserta didik mengukur keliling bola voli.'
            ),
            // 17 (C)
            $this->butirPg(
                'Teknik dasar apakah yang sedang dilakukan Andi?',
                ['Melempar bola', 'Menangkap bola', 'Memukul bola', 'Berlari'],
                'C',
                'Pada pelajaran PJOK, Andi dan teman-temannya bermain kasti di lapangan sekolah. Sebelum permainan dimulai, setiap kelompok menentukan pemain yang bertugas memukul bola. Andi mendapat kesempatan pertama untuk memukul bola.'
            ),
            // 18 (B)  -- stimulus & opsi sama persis dengan no. 4 (sesuai lembar soal asli)
            $this->butirPg(
                'Gerakan yang dilakukan Budi bertujuan untuk ....',
                ['Menghindari bola', 'Menangkap bola', 'Memukul bola', 'Melempar bola'],
                'B',
                'Ketika bermain kasti, Budi melihat bola datang ke arahnya. Ia segera membuka kedua tangannya dan memperhatikan arah datangnya bola agar dapat menangkapnya dengan baik.'
            ),
            // 19 (B)
            $this->butirPg(
                'Mengapa kerja sama tersebut penting?',
                [
                    'Agar permainan cepat selesai',
                    'Agar pelari lawan dapat dimatikan sesuai aturan',
                    'Agar semua pemain berhenti',
                    'Agar bola tidak digunakan lagi',
                ],
                'B',
                'Regu penjaga mendapatkan bola hasil pukulan lawan. Mereka segera bekerja sama mengoper bola kepada teman yang berada dekat dengan pelari lawan.'
            ),
            // 20 (B)
            $this->butirPg(
                'Kemampuan utama yang ditunjukkan Siti adalah ....',
                ['Keseimbangan', 'Ketepatan memukul', 'Kelenturan', 'Kecepatan berjalan'],
                'B',
                'Siti menjadi pemukul dalam permainan kasti. Ia memperhatikan arah datangnya bola dari pelambung, kemudian mengayunkan tongkat dengan tepat hingga bola terpukul jauh.'
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 1 (A, B) -- opsi D ("konsentrasi diperlukan") secara materi juga benar; kunci mengikuti file guru.
            $this->butirKompleks(
                'Daffa mendapatkan kesempatan untuk memasukkan bola ke dalam ring. Ia mengarahkan pandangan ke ring, mengangkat bola, kemudian melakukan tembakan.',
                'Berdasarkan stimulus tersebut, pilihlah dua pernyataan yang benar.',
                [
                    'Shooting bertujuan memasukkan bola ke ring.',
                    'Ketepatan arah tembakan sangat diperlukan.',
                    'Shooting merupakan teknik untuk merebut bola.',
                    'Konsentrasi diperlukan ketika melakukan shooting.',
                ],
                ['A', 'B']
            ),
            // 2 (A, B) -- opsi D ("komunikasi antarpemain") secara materi juga benar; kunci mengikuti file guru.
            $this->butirKompleks(
                'Dalam pertandingan bola basket, regu kelas VII A selalu melakukan operan kepada teman yang memiliki posisi lebih baik. Mereka tidak bermain sendiri-sendiri.',
                'Berdasarkan stimulus tersebut, pilihlah dua jawaban yang benar tentang sikap dan tindakan dalam pertandingan bola basket.',
                [
                    'Mengutamakan kerja sama tim.',
                    'Menghargai teman satu regu.',
                    'Menguasai bola sendiri sepanjang permainan.',
                    'Membangun komunikasi antarpemain.',
                ],
                ['A', 'B']
            ),
            // 3 (A, C) -- opsi B (pivot memakai satu kaki sebagai poros) secara materi juga benar; kunci mengikuti file guru.
            $this->butirKompleks(
                'Ketika dijaga lawan, Rina memegang bola dengan kedua tangan. Ia menggerakkan satu kaki sebagai poros untuk mencari teman yang dapat menerima operan.',
                'Berdasarkan stimulus tersebut, pilihlah dua jawaban yang benar.',
                [
                    'Gerakan tersebut disebut pivot.',
                    'Pivot dilakukan dengan satu kaki sebagai poros.',
                    'Pivot bertujuan melindungi dan mempertahankan penguasaan bola.',
                    'Pivot dilakukan dengan membawa bola berlari tanpa dribbling.',
                ],
                ['A', 'C']
            ),
            // 4 (A, D) -- opsi B (penambahan angka) secara materi juga benar; kunci mengikuti file guru.
            $this->butirKompleks(
                'Dalam pertandingan bola voli, bola dari kelompok Siti jatuh di dalam lapangan lawan dan tidak berhasil dikembalikan oleh lawan.',
                'Berdasarkan stimulus tersebut, pilihlah dua jawaban yang benar.',
                [
                    'Tim Siti memperoleh poin.',
                    'Terjadi penambahan angka bagi tim Siti.',
                    'Permainan langsung berakhir.',
                    'Lawan gagal mengembalikan bola.',
                ],
                ['A', 'D']
            ),
            // 5 (A, C)
            $this->butirKompleks(
                'Pada saat bermain bola voli, Arlan menerima bola dari temannya. Ia kemudian mengangkat kedua tangan di atas dahi dan menggunakan ujung jari-jari kedua tangan untuk mendorong bola ke arah teman yang berada dekat net agar dapat melakukan serangan.',
                'Berdasarkan ilustrasi tersebut, pilihlah dua jawaban yang benar mengenai teknik yang dilakukan Arlan.',
                [
                    'Passing atas',
                    'Passing bawah',
                    'Mengumpan bola (set up)',
                    'Servis bawah',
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
            $this->butirBs(
                'Dalam pembelajaran PJOK, kelompok Andi mendapat giliran bermain sebagai regu pemukul. Andi berdiri di tempat pemukul sambil memperhatikan arah bola yang dilambungkan oleh temannya. Ketika bola datang dengan tepat, Andi mengayunkan tongkat dan berhasil memukul bola. Setelah itu, Andi segera berlari menuju tempat hinggap. Sementara itu, regu penjaga berusaha menangkap bola dan mengoperkannya kepada teman satu regu.',
                [
                    ['Andi melakukan teknik dasar memukul bola.', true],
                    ['Setelah memukul bola, Andi harus tetap berdiri di tempat pemukul.', false],
                    ['Regu penjaga berusaha menangkap dan mengoper bola.', true],
                ]
            ),
            // 2 : B, S, B
            $this->butirBs(
                'Pada hari Rabu, Ibu Kalsum mengajak peserta didik SMP Negeri 01 Namrole bermain kasti di lapangan sekolah. Sebelum permainan dimulai, setiap kelompok melakukan pemanasan agar tubuh siap bergerak. Setelah itu, guru membagi peserta didik menjadi dua regu, yaitu regu pemukul dan regu penjaga. Regu pemukul berusaha memukul bola dan berlari menuju tempat hinggap, sedangkan regu penjaga berusaha menangkap bola dan mematikan pelari sesuai aturan permainan.',
                [
                    ['Permainan kasti termasuk permainan bola kecil.', true],
                    ['Pemanasan dilakukan setelah permainan selesai.', false],
                    ['Dalam permainan kasti terdapat regu pemukul dan regu penjaga.', true],
                ]
            ),
            // 3 : B, S, B
            $this->butirBs(
                'Pada hari Selasa, peserta didik SMP Negeri 01 Namrole mengikuti pelajaran PJOK di lapangan sekolah. Guru PJOK mengajak peserta didik bermain bola kasti. Sebelum bermain, guru meminta mereka melakukan pemanasan. Setelah itu, peserta didik dibagi menjadi dua regu, yaitu regu pemukul dan regu penjaga.',
                [
                    ['Permainan kasti yang dilakukan peserta didik SMP Negeri 01 Namrole termasuk permainan bola kecil.', true],
                    ['Sebelum bermain kasti, peserta didik tidak perlu melakukan pemanasan.', false],
                    ['Dalam permainan kasti terdapat regu pemukul dan regu penjaga.', true],
                ]
            ),
            // 4 : B, B, S
            $this->butirBs(
                'Pada pembelajaran PJOK, Ibu Kalsum meminta peserta didik melakukan pertandingan bola voli. Tim Sinta mendapatkan serangan dari lawan. Nia menerima bola menggunakan passing bawah, kemudian mengarahkannya kepada Dinda. Dinda menggunakan passing atas untuk memberikan umpan kepada Rani. Rani melompat dan melakukan smash ke daerah lawan. Namun, pemain lawan berhasil membendung bola menggunakan teknik blocking.',
                [
                    ['Passing bawah dapat digunakan untuk menerima serangan atau servis lawan.', true],
                    ['Passing atas dapat digunakan untuk memberikan umpan kepada teman.', true],
                    ['Blocking merupakan teknik melakukan servis dari belakang garis lapangan.', false],
                ]
            ),
            // 5 : B, B, B
            $this->butirBs(
                'Dalam pertandingan bola basket, tim kelas VII B menghadapi tim kelas VII A. Dika menggiring bola menuju daerah pertahanan lawan. Ia kemudian mengoper bola menggunakan kedua tangan dari depan dada kepada Rina. Setelah menerima bola, Rina melihat ring dalam posisi yang cukup dekat dan melakukan lay-up shoot. Bola berhasil masuk ke dalam ring sehingga timnya memperoleh tambahan angka.',
                [
                    ['Gerakan menggiring bola dalam permainan basket disebut dribbling.', true],
                    ['Operan dari depan dada menggunakan kedua tangan disebut chest pass.', true],
                    ['Lay-up shoot merupakan teknik memasukkan bola ke ring dengan cara melompat dan melakukan tembakan dari jarak dekat.', true],
                ]
            ),
        ];
    }
}