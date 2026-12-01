<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : PJOK | Kelas VIII | SMP Negeri 01 Namrole | Waktu 60 menit
 * Guru  : username/NIP 1994021320242120261
 *
 * Sumber: SOAL_PJOK_REVISI (1).docx dan PJOK_KLS_VIII_KUNCI_JAWABAN (1).docx.
 * Kunci jawaban mengikuti file kunci guru. Salah ketik yang jelas (mis. "melempara",
 * "kekuatamn", "bola tangkis") sudah dibetulkan; isi soal tidak diubah.
 *
 * Memakai helper pg(), kompleks(), bs() dari BaseSoalSeeder.
 *
 * Jalankan: php artisan db:seed --class=PjokVIIISoalSeeder --force
 */
class PjokVIIISoalSeeder extends BaseSoalSeeder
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

    /** Mengubah daftar teks opsi menjadi ['A' => teks, 'B' => teks, ...] sesuai format BaseSoalSeeder. */
    private function berkode(array $opsi): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $hasil[chr(65 + $i)] = $teks; // A, B, C, D
        }

        return $hasil;
    }

    private function butirPg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        return $this->pg($pertanyaan, $this->berkode($opsi), $kunci, $stimulus);
    }

    private function butirKompleks(string $stimulus, string $pertanyaan, array $opsi, array $kunci): array
    {
        return $this->kompleks($pertanyaan, $this->berkode($opsi), $kunci, $stimulus);
    }

    private function butirBs(string $stimulus, array $pernyataan, ?string $gambar = null): array
    {
        return $this->bs($stimulus, $pernyataan, $gambar);
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (20 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (B)
            $this->butirPg(
                'Apa yang dimaksud dengan permainan bola basket?',
                [
                    'Permainan bola yang dimainkan dengan cara menendang bola ke gawang.',
                    'Permainan bola yang dimainkan oleh dua tim dengan cara memasukkan bola ke keranjang lawan.',
                    'Permainan bola yang dimainkan dengan cara memukul bola dengan raket.',
                    'Permainan bola yang dimainkan dengan cara melempar bola melewati net.',
                ],
                'B',
                'Pada pelajaran PJOK, murid kelas VIII mempraktikkan berbagai permainan bola besar. Guru menjelaskan bahwa setiap permainan memiliki tujuan dan aturan yang berbeda.'
            ),
            // 2 (B)
            $this->butirPg(
                'Berapa jumlah pemain bola basket dalam satu tim yang bermain di lapangan?',
                ['4 orang', '5 orang', '6 orang', '7 orang'],
                'B',
                'Guru membagi murid menjadi beberapa kelompok untuk bermain bola basket. Setiap kelompok harus menyiapkan pemain yang akan berada di lapangan saat pertandingan berlangsung.'
            ),
            // 3 (C)
            $this->butirPg(
                'Apa yang dimaksud dengan teknik passing dalam permainan bola basket?',
                [
                    'Teknik memasukkan bola ke dalam keranjang',
                    'Teknik menggiring bola ke arah lawan',
                    'Teknik mengoper bola kepada teman satu tim',
                    'Teknik merebut bola dari lawan.',
                ],
                'C',
                'Ketika bermain bola basket, Rani melihat temannya berada dalam posisi bebas. Ia ingin memberikan bola agar temannya dapat melanjutkan serangan.'
            ),
            // 4 (C)
            $this->butirPg(
                'Bagaimana cara melakukan teknik dribbling (menggiring bola) yang benar dalam permainan bola basket?',
                [
                    'Bola ditendang menggunakan kaki.',
                    'Bola dilempar ke arah teman.',
                    'Bola dipantulkan ke lantai menggunakan satu tangan secara bergantian.',
                    'Bola dibawa sambil berlari.',
                ],
                'C',
                'Seorang pemain bola basket bergerak melewati lawan sambil tetap menguasai bola. Ia perlu menggunakan teknik menggiring bola dengan benar agar bola tidak mudah direbut.'
            ),
            // 5 (C)
            $this->butirPg(
                'Apa tujuan utama dari teknik shooting dalam permainan bola basket?',
                [
                    'Mengoper bola kepada teman.',
                    'Menggiring bola ke arah lawan.',
                    'Memasukkan bola ke dalam ring.',
                    'Merebut bola dari lawan.',
                ],
                'C',
                'Dalam pertandingan bola basket, seorang pemain berada dekat dengan ring lawan dan memiliki kesempatan untuk memperoleh angka bagi timnya.'
            ),
            // 6 (D)
            $this->butirPg(
                'Bagaimana langkah-langkah melakukan teknik lay-up shoot yang benar dalam permainan bola basket?',
                [
                    'Berlari melompat dengan dua kaki, lalu melempar bola ke belakang.',
                    'Berdiri diam, melompat dengan dua kaki, lalu mengoper bola.',
                    'Menggiring bola, berhenti, lalu melempar bola di luar garis tiga angka.',
                    'Menggiring bola, melangkah dua kali, lalu memasukkan bola ke ring.',
                ],
                'D',
                'Setelah berhasil melewati pemain bertahan, seorang pemain basket mendekati ring dan berusaha memasukkan bola melalui gerakan khusus dari jarak dekat.'
            ),
            // 7 (D) -- opsi A dan B pada lembar soal asli bunyinya hampir sama (sama-sama "memukul bola dengan tangan").
            $this->butirPg(
                'Apa yang dimaksud dengan permainan sepak bola?',
                [
                    'Permainan yang dilakukan dengan cara memukul bola dengan menggunakan tangan.',
                    'Permainan yang dilakukan dengan cara memukul bola dengan menggunakan tangan.',
                    'Permainan yang dilakukan dengan cara melempar bola ke ring.',
                    'Permainan bola besar yang dimainkan oleh dua tim dengan tujuan memasukkan bola ke gawang lawan.',
                ],
                'D',
                'Pada kegiatan olahraga di sekolah, murid mempelajari permainan sepak bola. Permainan ini menggunakan bola besar dan dimainkan oleh dua tim yang saling berhadapan.'
            ),
            // 8 (B)
            $this->butirPg(
                'Apa tujuan utama dari teknik dasar passing dalam permainan sepak bola?',
                [
                    'Menendang bola ke arah gawang lawan.',
                    'Mengoper bola kepada teman satu tim.',
                    'Menghentikan bola menggunakan tangan.',
                    'Menggiring bola melewati lawan.',
                ],
                'B',
                'Saat pertandingan sepak bola, seorang pemain melihat temannya berada pada posisi yang lebih baik. Ia berusaha mengirimkan bola agar serangan tim dapat berlanjut.'
            ),
            // 9 (C)
            $this->butirPg(
                'Bagaimana sikap kerja sama, disiplin, dan sportivitas yang baik dalam permainan sepak bola?',
                [
                    'Bermain sendiri tanpa memperhatikan teman satu tim.',
                    'Melanggar aturan agar tim bisa memenangkan pertandingan.',
                    'Bekerja sama dengan teman, menaati peraturan, dan menghargai lawan.',
                    'Menyalahkan teman ketika tim mengalami kekalahan.',
                ],
                'C',
                'Pertandingan antarkelas berlangsung dengan ketat. Setiap pemain perlu menunjukkan sikap yang baik, mengikuti aturan, dan menghargai semua orang yang terlibat dalam pertandingan.'
            ),
            // 10 (C)
            $this->butirPg(
                'Bagaimana aturan membawa bola yang benar dalam permainan bola tangan?',
                [
                    'Membawa bola sambil berlari tanpa batas langkah.',
                    'Membawa bola dengan kedua tangan sambil berjalan bebas.',
                    'Membawa bola maksimal tiga langkah tanpa menggiring bola.',
                    'Membawa bola dengan cara menendangnya ke depan.',
                ],
                'C',
                'Pada saat latihan bola tangan, seorang pemain menerima bola dan bergerak menuju daerah pertahanan lawan. Ia harus memperhatikan aturan saat membawa bola.'
            ),
            // 11 (A)
            $this->butirPg(
                'Apa manfaat permainan bola tangan bagi kesehatan tubuh?',
                [
                    'Meningkatkan kebugaran tubuh, melatih kekuatan otot, dan menjaga kesehatan jantung.',
                    'Membuat tubuh menjadi lelah dan lemah.',
                    'Mengurangi kemampuan gerak tubuh.',
                    'Membuat tubuh menjadi kurang aktif bergerak.',
                ],
                'A',
                'Guru PJOK mengajak murid bermain bola tangan secara aktif. Kegiatan tersebut melibatkan gerakan berlari, melempar, menangkap, dan bekerja sama dengan anggota tim.'
            ),
            // 12 (D)
            $this->butirPg(
                'Tujuan permainan bulu tangkis adalah ....',
                [
                    'Memasukkan bola ke dalam ring lawan.',
                    'Menendang bola ke arah gawang lawan.',
                    'Melempar bola sejauh mungkin.',
                    'Memukul kok melewati net agar jatuh di area permainan lawan dan mendapatkan poin.',
                ],
                'D',
                'Dua murid sedang bertanding bulu tangkis. Mereka berusaha mengarahkan kok melewati net agar jatuh di area permainan lawan dan memperoleh angka.'
            ),
            // 13 (D)
            $this->butirPg(
                'Alat apa saja yang digunakan dalam permainan bulu tangkis?',
                [
                    'Bola, gawang, dan sepatu.',
                    'Tongkat, bola, dan ring.',
                    'Bet, bola pingpong, dan meja.',
                    'Raket, kok (shuttlecock), dan net.',
                ],
                'D',
                'Sebelum latihan bulu tangkis dimulai, guru meminta murid menyiapkan perlengkapan yang diperlukan agar kegiatan dapat berlangsung dengan baik.'
            ),
            // 14 (C)
            $this->butirPg(
                'Kerja sama dalam permainan bola voli sangat penting karena permainan ini dilakukan secara ....',
                ['Individu', 'Berpasangan', 'Beregu', 'Sendirian'],
                'C',
                'Permainan bola voli dilakukan oleh beberapa pemain yang berada dalam satu tim. Setiap pemain harus saling berkomunikasi agar bola dapat dimainkan dengan baik.'
            ),
            // 15 (B)
            $this->butirPg(
                'Tanggung jawab seorang pemain bola voli terhadap timnya adalah ....',
                [
                    'Bermain sesuka hati.',
                    'Melaksanakan tugas sesuai posisi masing-masing.',
                    'Meninggalkan lapangan tanpa izin.',
                    'Menyerahkan semua tugas kepada kapten.',
                ],
                'B',
                'Dalam pertandingan bola voli, setiap pemain memiliki posisi dan tugas tertentu. Keberhasilan tim bergantung pada kesediaan setiap pemain menjalankan tugasnya.'
            ),
            // 16 (B)
            $this->butirPg(
                'Alat yang digunakan untuk memukul bola dalam permainan tenis meja adalah ....',
                ['Raket', 'Bet', 'Tongkat', 'Pemukul kayu panjang'],
                'B',
                'Pada kegiatan tenis meja, guru memperlihatkan beberapa perlengkapan olahraga. Murid diminta mengenali alat yang digunakan untuk memukul bola saat permainan berlangsung.'
            ),
            // 17 (B) -- LEMBAR SOAL HANYA MEMUAT 3 OPSI (Footwork, Grip, Smash). Opsi D "Servis" DITAMBAHKAN
            //            agar memenuhi syarat 4 opsi pada BaseSoalSeeder. Ganti sesuai kehendak guru.
            $this->butirPg(
                'Teknik memegang bet dalam permainan tenis meja adalah ....',
                ['Footwork', 'Grip', 'Smash', 'Servis'],
                'B',
                'Sebelum bermain tenis meja, seorang murid memperhatikan cara temannya memegang alat pemukul. Guru menjelaskan bahwa cara memegang alat tersebut merupakan salah satu teknik dasar.'
            ),
            // 18 (C)
            $this->butirPg(
                'Permainan rounders adalah permainan bola kecil yang dimainkan secara beregu dengan cara ....',
                [
                    'Menendang bola ke arah gawang',
                    'Melempar bola ke dalam ring',
                    'Memukul bola dan berlari menuju tempat hinggap',
                    'Menggiring bola melewati lawan',
                ],
                'C',
                'Pada pembelajaran permainan bola kecil, murid kelas VIII berlatih memukul bola dan berlari menuju tempat hinggap yang telah ditentukan.'
            ),
            // 19 (D)
            $this->butirPg(
                'Tujuan utama permainan rounders adalah ....',
                [
                    'Memasukkan bola ke dalam gawang',
                    'Menjatuhkan lawan dengan bola.',
                    'Memasukkan bola ke dalam keranjang',
                    'Mendapatkan nilai sebanyak-banyaknya dengan memukul bola dan berlari melewati tempat hinggap.',
                ],
                'D',
                'Dalam permainan rounders, regu pemukul berusaha memperoleh angka dengan melakukan pukulan dan berlari melewati tempat hinggap sesuai aturan permainan.'
            ),
            // 20 (C) -- kunci guru = 9 orang. Bertentangan dengan B/S no. 30 yang menyebut 12 orang per regu = Benar.
            $this->butirPg(
                'Berapakah jumlah pemain dalam satu regu permainan rounders?',
                ['6 orang', '8 orang', '9 orang', '12 orang'],
                'C',
                'Guru membagi murid menjadi dua regu untuk bermain rounders. Sebelum pertandingan dimulai, setiap regu menyiapkan pemain sesuai ketentuan permainan.'
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 1 (A, B) -- opsi C (overhead pass) secara materi juga teknik passing; kunci mengikuti file guru.
            $this->butirKompleks(
                'Pada latihan bola basket, guru meminta murid memperagakan beberapa cara mengoper bola kepada teman. Setiap teknik memiliki posisi awal dan arah gerakan yang berbeda.',
                'Berikut ini yang termasuk teknik passing (mengoper bola) dalam permainan bola basket adalah .... Pilihlah dua jawaban yang benar.',
                [
                    'Chest pass (operan dada)',
                    'Bounce pass (operan pantul)',
                    'Overhead pass (operan dari atas kepala)',
                    'Dribbling (menggiring bola)',
                ],
                ['A', 'B']
            ),
            // 2 (A, C) -- "Nomor 2" (bounce pass dengan memantulkan bola ke lantai) secara materi juga benar; kunci mengikuti file guru.
            $this->butirKompleks(
                "Perhatikan situasi latihan berikut. Guru memperagakan beberapa teknik passing bola basket, kemudian murid mengamati posisi bola dan gerakan tangan pada setiap teknik.\n\nPerhatikan pernyataan berikut!\n1. Chest pass dilakukan dari depan dada.\n2. Bounce pass dilakukan dengan memantulkan bola ke lantai.\n3. Overhead pass dilakukan dari atas kepala.\n4. Chest pass dilakukan dengan memantulkan bola ke lantai.\n5. Overhead pass dilakukan dengan posisi bola di depan dada.",
                'Pernyataan yang benar adalah .... Pilihlah dua jawaban yang benar.',
                ['Nomor 1', 'Nomor 2', 'Nomor 3', 'Nomor 4'],
                ['A', 'C']
            ),
            // 3 (A, D) -- opsi B (mengatur posisi pemain) secara materi juga strategi tim; kunci mengikuti file guru.
            $this->butirKompleks(
                'Dalam pertandingan sepak bola antarkelas, para pemain menyusun strategi agar dapat menyerang dan bertahan secara teratur. Keberhasilan strategi membutuhkan koordinasi antarpemain.',
                'Contoh strategi kerja sama tim dalam permainan sepak bola adalah .... Pilihlah dua jawaban yang benar.',
                [
                    'Melakukan operan kepada teman.',
                    'Mengatur posisi pemain.',
                    'Menggiring bola sendiri terus menerus.',
                    'Saling membantu saat menyerang dan bertahan.',
                ],
                ['A', 'D']
            ),
            // 4 (A, B) -- pertanyaan berbunyi "yang paling tepat" (tunggal) tetapi meminta 2 jawaban; kunci mengikuti file guru.
            $this->butirKompleks(
                'Seorang pemain sepak bola menerima bola di daerah tengah lapangan. Temannya berada tidak jauh darinya dan meminta bola untuk melanjutkan permainan.',
                'Saat seorang pemain ingin mengoper bola kepada teman yang jaraknya dekat, teknik yang paling tepat digunakan adalah .... Pilihlah dua jawaban yang benar.',
                [
                    'Passing menggunakan kaki bagian dalam.',
                    'Passing menggunakan kaki bagian luar.',
                    'Menyundul bola.',
                    'Menendang dengan ujung kaki.',
                ],
                ['A', 'B']
            ),
            // 5 (A, B)
            $this->butirKompleks(
                'Pada pembelajaran bola tangan, guru menjelaskan susunan pemain yang berada di lapangan. Murid mengamati peran penjaga gawang dan pemain lapangan dalam satu tim.',
                'Dalam permainan bola tangan, jumlah pemain yang berada di lapangan terdiri atas .... Pilihlah dua jawaban yang benar.',
                [
                    '1 penjaga gawang.',
                    '6 pemain lapangan.',
                    '2 penjaga gawang.',
                    '5 pemain lapangan.',
                ],
                ['A', 'B']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 1 : B, B, S
            $this->butirBs(
                'Pada latihan bulu tangkis, guru meminta murid mempraktikkan cara memegang raket. Pegangan yang tepat membantu pemain mengendalikan raket saat melakukan berbagai pukulan.',
                [
                    ['Memegang raket merupakan salah satu teknik dasar dalam permainan bulu tangkis.', true],
                    ['Cara memegang raket yang benar dapat membantu pemain melakukan pukulan dengan baik.', true],
                    ['Raket harus dipegang dengan sangat kuat dan kaku sepanjang permainan.', false],
                ]
            ),
            // 2 : B, B, B
            $this->butirBs(
                'Pada permainan bola voli, murid berlatih melakukan servis, menerima bola dari lawan, dan melakukan serangan. Setiap gerakan memiliki fungsi dalam jalannya permainan.',
                [
                    ['Servis merupakan gerakan awal untuk memulai permainan bola voli.', true],
                    ['Passing bawah dapat digunakan untuk menerima bola hasil servis dari lawan.', true],
                    ['Smash merupakan pukulan keras dan menukik ke daerah permainan lawan.', true],
                ]
            ),
            // 3 : B, B, B -- pernyataan 2 ("mendorong kok secara perlahan") dapat diperdebatkan; kunci mengikuti file guru.
            $this->butirBs(
                'Guru memperkenalkan beberapa jenis pukulan dalam bulu tangkis. Murid mengamati arah kok dan gerakan raket ketika melakukan pukulan push.',
                [
                    ['Pukulan push merupakan salah satu teknik dasar dalam permainan bulu tangkis.', true],
                    ['Pukulan push dilakukan dengan cara mendorong kok secara perlahan ke arah lawan.', true],
                    ['Pukulan push biasanya diarahkan mendatar melewati net.', true],
                ]
            ),
            // 4 : B, S, B
            $this->butirBs(
                'Pada pembelajaran rounders, murid dibagi menjadi dua regu. Satu regu bertugas memukul bola dan berlari, sedangkan regu lainnya bertugas menjaga lapangan.',
                [
                    ['Rounders adalah permainan bola kecil yang dimainkan oleh dua regu, yaitu regu pemukul dan regu penjaga.', true],
                    ['Rounders merupakan permainan bola besar yang dimainkan dengan menggunakan kaki.', false],
                    ['Permainan rounders dilakukan dengan cara memukul bola, berlari menuju tiang hinggap, dan menghindari lawan.', true],
                ]
            ),
            // 5 : B, S, B -- kunci 12 orang per regu bertentangan dengan PG no. 20 (kunci 9 orang).
            $this->butirBs(
                'Sebelum bermain rounders, guru menjelaskan aturan permainan, termasuk jumlah pemain dalam satu regu. Murid diminta memahami informasi tersebut.',
                [
                    ['Jumlah pemain dalam satu regu permainan rounders adalah 12 orang.', true],
                    ['Dalam permainan rounders, setiap regu terdiri atas 10 orang pemain.', false],
                    ['Permainan rounders dimainkan oleh dua regu yang masing-masing terdiri atas 12 pemain.', true],
                ]
            ),
        ];
    }
}