<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Informatika | Kelas VII | SMP Negeri 01 Namrole
 * Guru  : Kasmi Ipaenin, S.Pd., Gr. (users.id = 16)
 *
 * Semua kunci jawaban sudah dicocokkan dengan isi soal dan sesuai dengan file kunci guru.
 * Soal ini tidak memakai gambar. Tanda "// ?" menandai soal yang perlu diperiksa guru.
 *
 * File ini berdiri sendiri (tidak butuh BaseSoalSeeder / BankSoalSeeder).
 * Cukup jalankan: php artisan db:seed --class=InformatikaVIISoalSeeder
 */
class InformatikaVIISoalSeeder extends Seeder
{
    private const USERNAME_GURU = '2163776677230203';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "Informatika" (id 6).
        $this->simpan('Informatika', array_merge(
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
            $this->pg('Landasan utama berpikir untuk memecahkan persoalan komputasi menjadi langkah yang dapat dieksekusi disebut ....',
                ['Komputerisasi', 'Berpikir Komputasional', 'Coding', 'Jaringan'], 'B'),
            // 2 (C)
            $this->pg('Kegiatan memecah suatu masalah yang kompleks menjadi beberapa bagian yang lebih kecil, seperti membagi pembangunan rumah menjadi bagian atap, dinding, dan fondasi, merupakan contoh penerapan ....',
                ['Abstraksi', 'Pengenalan Pola', 'Dekomposisi', 'Algoritma'], 'C'),
            // 3 (A)
            $this->pg('Menyaring informasi yang penting dan membuang informasi yang tidak relevan saat menyelesaikan masalah disebut ....',
                ['Abstraksi', 'Dekomposisi', 'Logika', 'Algoritma'], 'A'),
            // 4 (C)
            $this->pg('Berikut ini yang tidak termasuk dalam empat fondasi utama Berpikir Komputasional adalah ....',
                ['Abstraksi', 'Dekomposisi', 'Manipulasi', 'Algoritma'], 'C'),
            // 5 (C)
            $this->pg('Urutan langkah yang tepat agar proses menanak nasi berjalan dengan baik adalah ....',
                ['1–2–3–4', '2–3–4–1', '2–4–1–3', '4–2–1–3'], 'C',
                "Dalam kegiatan menanak nasi menggunakan rice cooker, terdapat beberapa langkah yang harus dilakukan secara berurutan, yaitu:\n(1) Mencolokkan kabel rice cooker ke stopkontak.\n(2) Mencuci beras hingga bersih.\n(3) Menekan tombol cook.\n(4) Memasukkan beras yang telah dicuci dan air ke dalam panci rice cooker."),
            // 6 (B)
            $this->pg('Pola deret angka: 2, 4, 6, 8, ... Angka selanjutnya berdasarkan pengenalan pola adalah ....',
                ['9', '10', '11', '12'], 'B'),
            // 7 (B)
            $this->pg('Dalam lingkungan pemrograman Scratch, setiap karakter atau objek yang dapat diberikan perintah untuk bergerak dan melakukan berbagai tindakan disebut ....',
                ['Background', 'Sprite', 'Bug', 'Code'], 'B'),
            // 8 (B)
            $this->pg('Perangkat lunak yang dikhususkan untuk mengolah data berupa angka dalam bentuk tabel yang terdiri dari baris dan kolom disebut aplikasi ....',
                ['Pengolah kata (Word Processor)', 'Pengolah lembar kerja (Spreadsheet)', 'Pengolah presentasi (Presentation)', 'Pengolah gambar (Graphic)'], 'B'),
            // 9 (A)
            $this->pg('Bagian terkecil pada area kerja aplikasi Spreadsheet yang merupakan pertemuan antara baris dan kolom disebut ....',
                ['Sel (Cell)', 'Range', 'Baris (Row)', 'Lembar (Sheet)'], 'A'),
            // 10 (D)
            $this->pg('Dalam aplikasi pengolah angka seperti Microsoft Excel, istilah yang digunakan untuk menyebut kumpulan beberapa sel yang dipilih atau diblok secara bersamaan adalah ....',
                ['Sel', 'Column', 'Row', 'Range'], 'D'),
            // 11 (B)
            $this->pg('Simbol atau tanda yang wajib diketikkan pertama kali saat ingin menuliskan rumus (formula) atau fungsi pada lembar kerja adalah ....',
                ['Titik dua (:)', 'Sama dengan (=)', 'Tanda tambah (+)', 'Tanda kutip (")'], 'B'),
            // 12 (C)
            $this->pg('Untuk mencari total penjumlahan nilai dari beberapa sel, fungsi yang paling tepat digunakan adalah ....',
                ['AVERAGE', 'MAX', 'SUM', 'MIN'], 'C'),
            // 13 (D)
            $this->pg('Manakah di bawah ini yang bukan merupakan contoh jenis data di lembar kerja?',
                ['Number (Angka)', 'Text / String (Teks)', 'Date (Tanggal)', 'Keyboard (Perangkat Keras)'], 'D'),
            // 14 (B)
            $this->pg('Pada aplikasi pengolah angka seperti Microsoft Excel, fitur yang digunakan untuk menggabungkan beberapa sel menjadi satu sel sekaligus menempatkan teks di bagian tengah adalah ....',
                ['Wrap Text', 'Merge & Center', 'Sort & Filter', 'Border'], 'B'),
            // 15 (B)
            $this->pg('Sekumpulan fakta mentah yang dapat berupa angka, teks, atau gambar dan belum mengalami proses pengolahan sehingga belum memiliki makna atau informasi yang lengkap disebut ....',
                ['Informasi', 'Data', 'Konten', 'Berita'], 'B'),
            // 16 (B)
            $this->pg('Urutan satuan ukuran data dari yang terkecil hingga terbesar adalah ....',
                ['GB – MB – KB – Byte', 'Byte – KB – MB – GB', 'KB – Byte – GB – MB', 'MB – GB – Byte – KB'], 'B',
                "Perhatikan ukuran data berikut!\n- 500 KB\n- 2 MB\n- 1 GB\n- 5 GB"),
            // 17 (B)
            $this->pg('Perangkat lunak atau program yang digunakan untuk membuka halaman web di internet (seperti Chrome, Edge, Safari) dinamakan ....',
                ['Search Engine', 'Web Browser (Peramban)', 'Website', 'Operating System'], 'B'),
            // 18 (A)
            $this->pg('Ketika mengakses informasi melalui internet, pengguna memerlukan perangkat lunak yang dapat menampilkan dan membuka halaman web. Perangkat lunak tersebut dikenal dengan istilah ....',
                ['Web Browser', 'Sistem Operasi', 'Search Engine (Mesin Pencari)', 'Media Sosial'], 'A'),
            // 19 (B)  // ? Pilihan jawaban tidak memuat "mesin pencari" (Google/Bing/Yahoo adalah search engine). Kunci guru: B (Konten). Mohon dicek.
            $this->pg('Saat mencari informasi di internet, pengguna dapat memanfaatkan layanan seperti Google, Bing, dan Yahoo. Ketiga layanan tersebut termasuk jenis ....',
                ['Opini', 'Konten', 'Hoaks', 'Informasi'], 'B'),
            // 20 (C)
            $this->pg('Berita bohong atau informasi yang sesungguhnya tidak benar, namun dibuat seolah-olah benar untuk memanipulasi pembaca disebut ....',
                ['Opini', 'Konten', 'Hoaks', 'Informasi'], 'C'),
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
                'Pak Guru meminta siswa kelas VII menyelesaikan masalah kebersihan kelas. Siswa membagi pekerjaan menjadi beberapa bagian, yaitu menyapu lantai, membersihkan papan tulis, merapikan meja, dan membuang sampah. Setelah itu, mereka menyusun urutan kegiatan agar pekerjaan selesai dengan baik.',
                'Berdasarkan kegiatan tersebut, pilihlah 2 jawaban benar tentang konsep penerapan Berpikir Komputasional!',
                [
                    'Dekomposisi, karena masalah dibagi menjadi beberapa bagian kecil.',
                    'Pengenalan Pola, karena siswa mencari kesamaan dari setiap pekerjaan.',
                    'Algoritma, karena siswa menyusun urutan langkah penyelesaian.',
                    'Abstraksi, karena siswa mengabaikan informasi yang tidak diperlukan.',
                ],
                ['A', 'C']
            ),
            // 2 (A, C)
            $this->kompleks(
                'Pada jam istirahat, siswa kelas VII mengantre untuk membeli makanan dan minuman di kantin sekolah. Siswa yang datang lebih dahulu berdiri di bagian depan antrean, sedangkan siswa yang datang kemudian harus berdiri di belakang siswa sebelumnya. Penjual kantin melayani siswa sesuai urutan kedatangan. Siswa yang berada di depan akan mendapatkan pelayanan terlebih dahulu, kemudian dilanjutkan oleh siswa berikutnya hingga seluruh siswa selesai dilayani.',
                'Berdasarkan stimulus tersebut, pilihlah 2 jawaban yang benar mengenai penerapan prinsip struktur data!',
                [
                    'Antrean menerapkan prinsip FIFO (First In, First Out).',
                    'Siswa yang datang terakhir harus dilayani pertama.',
                    'Siswa yang datang pertama akan dilayani pertama.',
                    'Antrean menerapkan prinsip LIFO (Last In, First Out).',
                ],
                ['A', 'C']
            ),
            // 3 (C, D)
            $this->kompleks(
                'Ibu Kasmi meminta siswa kelas VII-E mengisi sebuah lembar kerja menggunakan aplikasi pengolah angka. Siswa diminta memasukkan beberapa informasi, seperti nama siswa, jumlah buku, tanggal peminjaman, dan nilai ujian. Selain itu, ada siswa yang mencoba memasukkan gambar animasi dan suara musik ke dalam lembar kerja.',
                'Manakah yang bukan merupakan contoh jenis data dasar yang biasa digunakan dalam lembar kerja? Pilihlah 2 jawaban yang benar!',
                ['Teks', 'Angka', 'Animasi bergerak', 'Suara atau musik'],
                ['C', 'D']
            ),
            // 4 (A, B)
            $this->kompleks(
                'Yoel mendapat tugas mencari informasi tentang program bantuan pendidikan dari pemerintah Indonesia. Ia menemukan beberapa alamat website di internet. Ada website yang menggunakan alamat berakhiran .go.id, ada yang berakhiran .com, dan ada pula website yang tidak mencantumkan identitas instansi pemerintah secara jelas. Guru menjelaskan bahwa saat mencari informasi resmi dari pemerintah, siswa harus memperhatikan alamat website agar tidak mudah percaya pada informasi yang belum jelas sumbernya.',
                'Pilihlah 2 jawaban yang benar mengenai ciri-ciri alamat website pemerintah Indonesia yang resmi dan kredibel!',
                [
                    'Menggunakan domain .go.id yang diperuntukkan bagi instansi pemerintah Indonesia.',
                    'Memiliki identitas instansi pemerintah yang jelas dan dapat diverifikasi.',
                    'Menggunakan domain .com tanpa mencantumkan identitas pengelola website.',
                    'Menggunakan alamat website yang dibuat secara bebas oleh siapa saja.',
                ],
                ['A', 'B']
            ),
            // 5 (B, D)
            $this->kompleks(
                'Siswa kelas VII-D mendapat tugas mencari informasi tentang cuaca di Indonesia. Jeebers menemukan informasi bahwa suhu udara di Namrole pada hari Senin mencapai 32°C. Ia juga menemukan data dari BMKG yang menunjukkan bahwa suhu tersebut diperoleh melalui hasil pengukuran. Sementara itu, Dea menyampaikan pendapatnya bahwa cuaca panas merupakan cuaca yang paling menyenangkan. Bu Guru menjelaskan bahwa informasi yang diperoleh harus dibedakan antara kenyataan yang dapat dibuktikan dan pendapat pribadi.',
                'Berdasarkan stimulus tersebut, pilihlah 2 jawaban yang tepat mengenai informasi yang bersifat objektif!',
                [
                    'Pendapat pribadi merupakan informasi yang memiliki kebenaran sama bagi semua orang.',
                    'Informasi objektif disampaikan berdasarkan data atau bukti, bukan pendapat pribadi.',
                    'Opini merupakan pernyataan yang selalu dapat dibuktikan melalui hasil pengukuran.',
                    'Fakta merupakan pernyataan tentang kejadian nyata yang dapat dibuktikan kebenarannya.',
                ],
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
                'Pada hari Minggu, Ismi pergi ke stasiun kereta api bersama ayahnya. Sambil menunggu kereta datang, Ismi memperhatikan jadwal keberangkatan kereta yang terpampang di papan informasi. Ia melihat bahwa kereta selalu berangkat setiap 30 menit sekali. Ismi kemudian memperhatikan beberapa jadwal keberangkatan dan menemukan bahwa jarak waktu antara satu keberangkatan dengan keberangkatan berikutnya selalu sama. Ismi mencoba memahami keteraturan tersebut. Ia menyadari bahwa ada pola waktu yang berulang secara teratur.',
                [
                    ['Ismi sedang melakukan pengenalan pola (pattern recognition).', true],
                    ['Ismi sedang melakukan dekomposisi, yaitu memecah masalah besar menjadi bagian-bagian kecil.', false],
                    ['Ismi sedang mengidentifikasi keteraturan waktu keberangkatan kereta.', true],
                ]
            ),
            // 2 : S, B, B   // ? Stimulus tertulis "Siswa kelas VIII" pada soal kelas VII (kemungkinan salah ketik).
            $this->bs(
                'Siswa kelas VIII diminta untuk membuat langkah-langkah untuk menyiapkan segelas susu. Siswa diminta menuliskan urutan kegiatan mulai dari mengambil gelas, memasukkan susu bubuk, menuangkan air, mengaduk hingga susu siap diminum. Rizki menuliskan langkah-langkah tersebut secara berurutan dan menggunakan kalimat yang mudah dipahami. Ia juga memastikan bahwa setiap langkah memiliki tujuan yang jelas sehingga dapat diikuti oleh siapa saja.',
                [
                    ['Algoritma boleh memiliki langkah-langkah yang tidak beraturan dan sulit dipahami.', false],
                    ['Algoritma harus disusun secara berurutan dan logis.', true],
                    ['Algoritma harus memiliki langkah-langkah yang jelas dan tidak membingungkan.', true],
                ]
            ),
            // 3 : S, B, B
            $this->bs(
                'Pada hari Senin, siswa kelas VII mengikuti kegiatan pembelajaran Informatika di laboratorium komputer. Bu Jena memberikan tugas kepada setiap kelompok untuk mengumpulkan data tentang jumlah siswa yang menyukai berbagai jenis olahraga di sekolah. Setiap kelompok kemudian mencatat hasil pengumpulan data, seperti jumlah siswa yang menyukai sepak bola, bulu tangkis, bola basket, dan berenang. Setelah semua data terkumpul, siswa memasukkan data tersebut ke dalam aplikasi pengolah angka. Mereka mengelompokkan data berdasarkan jenis olahraga, menghitung jumlah siswa, kemudian menyusunnya dalam bentuk tabel dan diagram batang agar lebih mudah dibaca dan dipahami. Dari hasil pengolahan tersebut, siswa dapat mengetahui olahraga yang paling banyak disukai oleh teman-temannya. Bu Jena menjelaskan bahwa data yang awalnya masih berupa kumpulan angka dan belum memiliki makna yang jelas dapat menjadi sesuatu yang lebih berguna setelah diproses, dikelola, dan disusun dengan baik sehingga dapat membantu seseorang memahami suatu keadaan dan mengambil keputusan.',
                [
                    ['Data yang belum diolah selalu memiliki makna dan dapat langsung digunakan untuk mengambil keputusan.', false],
                    ['Data yang telah diproses dan disusun sehingga memiliki makna disebut informasi.', true],
                    ['Tabel dan diagram batang dapat membantu menyajikan data agar lebih mudah dipahami.', true],
                ]
            ),
            // 4 : B, S, B
            $this->bs(
                'Dede dan kelompoknya mendapat tugas mengolah data hasil ulangan Informatika siswa kelas VII-A menggunakan Microsoft Excel. Data nilai seluruh siswa dimasukkan ke dalam lembar kerja agar dapat dianalisis dengan mudah. Guru meminta mereka menentukan nilai tertinggi, nilai terendah, dan nilai rata-rata kelas untuk mengetahui hasil belajar siswa. Untuk menyelesaikan tugas tersebut, Dede menggunakan beberapa fungsi yang tersedia pada Microsoft Excel.',
                [
                    ['Fungsi =MAX() digunakan untuk mencari nilai tertinggi dari sekumpulan data.', true],
                    ['Fungsi =AVERAGE() digunakan untuk menghitung jumlah seluruh nilai tanpa membaginya dengan banyak data.', false],
                    ['Fungsi =MIN() digunakan untuk mencari nilai terendah dari sekumpulan data.', true],
                ]
            ),
            // 5 : B, B, S
            $this->bs(
                'Siswa kelas VII-B mendapat tugas membuat konten digital tentang kebersihan lingkungan sekolah. Mereka membuat video singkat yang berisi kegiatan membersihkan halaman sekolah, menambahkan teks penjelasan, serta musik latar. Sebelum membagikan video tersebut ke media sosial, mereka memeriksa kembali isi konten agar informasi yang disampaikan benar dan tidak merugikan orang lain.',
                [
                    ['Konten digital dapat berupa teks, gambar, audio, dan video.', true],
                    ['Sebelum membagikan konten digital, pembuat konten perlu memeriksa kebenaran informasi yang disampaikan.', true],
                    ['Konten digital yang dibuat boleh memuat informasi palsu agar menarik perhatian penonton.', false],
                ]
            ),
        ];
    }
}