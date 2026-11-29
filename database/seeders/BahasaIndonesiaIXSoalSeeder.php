<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Bahasa Indonesia | Kelas IX A,B,C,D | SMP Negeri 01 Namrole
 * Guru  : Rubiati Wabula, SS., Gr. (users.id = 39)
 *
 * Semua kunci jawaban sudah dicocokkan dengan isi soal dan sesuai dengan file kunci guru.
 *
 * SEBELUM DIJALANKAN:
 *  1. Salin gambar  cod-infografik.jpg  ke  database/seeders/assets/  (dipakai benar/salah no. 5).
 *  2. Tempel teks puisi "Hujan di Bulan Juni" (Sapardi Djoko Damono) pada konstanta
 *     PUISI_HUJAN_BULAN_JUNI di bawah, menggantikan tulisan TEMPEL_PUISI_DI_SINI.
 *  3. Pastikan sudah menjalankan:  php artisan storage:link
 *
 * Jalankan: php artisan db:seed --class=BahasaIndonesiaIXSoalSeeder
 */
class BahasaIndonesiaIXSoalSeeder extends BaseSoalSeeder
{
    private const USERNAME_GURU = '197809202023212010';

    /**
     * TEMPEL PUISI DI BAWAH INI: hapus tulisan TEMPEL_PUISI_DI_SINI, lalu tempel puisi
     * "Hujan di Bulan Juni" dari lembar soal (baris demi baris). Jangan hapus baris "TXT;".
     */
    private const PUISI_HUJAN_BULAN_JUNI = <<<'TXT'
Hujan di Bulan Juni
karya : Sapardi Djoko Damono

Tak ada yang lebih tabah dari hujan bulan juni
dirahasiakannya  rintik rindunya
kepada pohon berbunga itu

Tak ada yang lebih bijaksana dari hujan bulan juni
dihapusnya jejak-jejak kakinya 
yang ragu-ragu di jalan itu

Tak ada yang lebih arif dari hujan bulan juni
dibiarkannya yang tak terucapkan 
diserap akar pohon bunga itu

TXT;

    public function run(): void
    {
        if (str_contains(self::PUISI_HUJAN_BULAN_JUNI, 'TEMPEL_PUISI_DI_SINI')) {
            $this->command->error('Isi dulu konstanta PUISI_HUJAN_BULAN_JUNI dengan teks puisi dari lembar soal.');
            return;
        }

        $gambarCod = $this->salinGambar('cod-infografik.jpg');
        if ($gambarCod === null) {
            return;
        }

        // Nama mapel di tabel `mapel` adalah "Bahasa Indonesia" (id 1).
        $this->simpan('Bahasa Indonesia', array_merge(
            $this->soalPg(),
            $this->soalPgKompleks(),
            $this->soalBenarSalah($gambarCod),
        ), self::USERNAME_GURU);
    }

    /** Menyalin gambar dari database/seeders/assets ke storage/app/public/soal, mengembalikan path-nya. */
    private function salinGambar(string $namaFile): ?string
    {
        $asal = __DIR__ . '/assets/' . $namaFile;
        if (! is_file($asal)) {
            $this->command->error("Gambar tidak ditemukan: database/seeders/assets/{$namaFile}");
            return null;
        }

        $tujuan = 'soal/' . $namaFile;
        Storage::disk('public')->put($tujuan, file_get_contents($asal));

        return $tujuan;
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
            $this->pg(
                'Perasaan atau emosi penulis yang tergambar jelas di akhir teks tersebut adalah rasa ....',
                ['Jengkel dan terganggu', 'Sayang dan rindu', 'Sedih dan kehilangan', 'Cemas dan takut'],
                'B',
                'Bacalah penggalan teks deskripsi berikut!' . "\n" . '"Alma sangatlah manja. Hampir tiap malam, Alma tidur di ujung kakiku. Sebelum kuelus-elus, dia selalu menggangguku. Kalau waktunya makan, dia berputar-putar di depanku sambil mengibas-ngibaskan telinganya yang panjang. Mulutnya berkomat-kamit seperti orang sedang berdoa. Kemanjaannya membuatku selalu rindu."'
            ),
            // 2 (A)
            $this->pg(
                'Jika sebuah cerpen menggunakan alur mundur, maka cerita tersebut biasanya diawali dengan bagian ....',
                [
                    'Klimaks atau penyelesaian konflik di masa kini, lalu mengenang masa lalu',
                    'Perkenalan tokoh secara berurutan dari lahir',
                    'Konflik utama yang sedang memuncak di masa depan',
                    'Pemaparan moral secara langsung',
                ],
                'A'
            ),
            // 3 (A)
            $this->pg(
                'Kutipan cerpen di atas paling dominan menggunakan panca indra ....',
                ['Penglihatan (visual) dan pendengaran', 'Penciuman dan peraba', 'Pengecap dan pendengaran', 'Penciuman dan penglihatan'],
                'A',
                'Bacalah kutipan cerpen berikut!' . "\n" . 'Tiga rumah bergaya kerucut menyambut mataku. Ketika memandangnya satu per satu, ternyata rumah itu memiliki model yang sama. Pintunya terbuat dari kulit kayu yang bisa berbisik setiap kali angin malam menyelinap masuk, dan atapnya ditumbuhi lumut biru yang berpendar lembut dalam gelap.'
            ),
            // 4 (C)
            $this->pg(
                'Unsur intrinsik yang meliputi tempat, waktu, dan suasana terjadinya suatu peristiwa dalam cerita dinamakan ....',
                ['Alur', 'Tema', 'Latar', 'Amanat'],
                'C'
            ),
            // 5 (C)
            $this->pg(
                'Ciri-ciri teks deskripsi yang mengekspresikan perasaan ditunjukkan pada nomor ....',
                ['1 dan 4', '1 dan 3', '2 dan 3', '3 dan 4'],
                'C',
                "Perhatikan pernyataan berikut!\n1. Menggambarkan objek apa adanya tanpa melibatkan opini penulis.\n2. Menggunakan pilihan kata (diksi) yang menyiratkan suasana emosional.\n3. Melibatkan kesan panca indra untuk membangkitkan perasaan pembaca.\n4. Berisi langkah-langkah atau tahapan melakukan sesuatu."
            ),
            // 6 (C)
            $this->pg(
                'Teks yang berisi informasi untuk melakukan sesuatu, menggunakan sesuatu, atau membuat sesuatu disebut ....',
                ['Teks anekdot', 'Negosiasi', 'Teks prosedur', 'Teks eksposisi'],
                'C'
            ),
            // 7 (D)
            $this->pg(
                'Struktur isi teks prosedur sesuai urutan yang benar adalah ....',
                [
                    'Alat/bahan, langkah-langkah, tujuan, dan penutup',
                    'Langkah-langkah, alat/bahan, tujuan, dan penutup',
                    'Tujuan, langkah-langkah, alat/bahan, dan penutup',
                    'Tujuan, alat/bahan, langkah-langkah, dan penutup',
                ],
                'D'
            ),
            // 8 (A)
            $this->pg(
                'Kalimat yang mengandung perintah dalam teks prosedur adalah kalimat ....',
                ['Imperatif', 'Interogatif', 'Baku', 'Tanya'],
                'A'
            ),
            // 9 (B)
            $this->pg(
                'Berdasarkan kutipan teks prosedur di atas, ketentuan hukum atau administratif yang bersifat wajib dipenuhi oleh pemohon pada tahap awal sebelum masuk Kantor Kepolisian adalah ....',
                [
                    'Mengambil pas foto berwarna ukuran 4 x 6 sebanyak 4 lembar dengan latar belakang biru.',
                    'Membawa surat pengantar dari Kantor Kelurahan tempat domisili pemohon.',
                    'Membayar sejumlah uang denda tilang di tempat.',
                    'Langsung mengisi sidik jari tanpa membawa identitas.',
                ],
                'B',
                "Bacalah kutipan teks prosedur berikut!\nProsedur pengurusan Surat Keterangan Catatan Kepolisian (SKCK)\n1. Membawa surat pengantar dari Kantor Kelurahan tempat domisili pemohon.\n2. Membawa fotokopi KTP/SIM (menunjukkan KTP/SIM aslinya).\n3. Membawa fotokopi Kartu Keluarga (KK).\n4. Membawa fotokopi Akta Kelahiran/Kenal Lahir/Ijazah.\n5. Membawa pas foto berwarna ukuran 4 x 6 sebanyak 6 lembar dengan latar belakang merah.\n6. Mengisi formulir daftar hidup yang telah ditentukan Kepolisian.\n7. Melakukan pengambilan sidik jari oleh petugas."
            ),
            // 10 (A)
            $this->pg(
                'Dalam teks prosedur pengurusan dokumen hukum/resmi, kalimat yang mengandung unsur kewajiban atau keharusan hukum biasanya menggunakan kata kerja imperatif atau konjungsi syarat. Manakah pernyataan di bawah ini yang menunjukkan konsekuensi hukum/administratif jika syarat pada teks tidak terpenuhi?',
                [
                    'Proses pembuatan SKCK dapat ditolak atau tertunda karena berkas persyaratan tidak lengkap.',
                    'Pemohon langsung mendapatkan denda pidana penjara selama 3 bulan.',
                    'Petugas kepolisian akan mendatangi rumah pemohon secara paksa.',
                    'Surat pengantar Kelurahan tidak perlu divalidasi oleh Kecamatan.',
                ],
                'A'
            ),
            // 11 (D)
            $this->pg(
                'Nilai atau pesan moral yang ingin disampaikan oleh pengarang kepada pembaca disebut ....',
                ['Orientasi', 'Abstrak', 'Komplikasi', 'Koda'],
                'D'
            ),
            // 12 (B)
            $this->pg(
                'Pemaparan gambaran awal cerita yang berfungsi sebagai pelengkap cerita disebut ....',
                ['Resolusi', 'Abstrak', 'Komplikasi', 'Evaluasi'],
                'B'
            ),
            // 13 (A)
            $this->pg(
                'Manakah analisis gaya bahasa (majas) yang sesuai dengan kutipan puisi di atas ....',
                [
                    'Terdapat majas personifikasi pada larik "lampu-lampu jalan berkedip lelah".',
                    'Terdapat majas hiperbola pada larik "asap kendaraan menari di udara kelabu".',
                    'Puisi tersebut menggunakan bahasa lugas tanpa makna konotatif sama sekali.',
                    'Tidak terdapat majas personifikasi pada larik "menelan sunyi di setiap sudut waktu".',
                ],
                'A',
                "Perhatikan kutipan puisi modern berikut!\nKota yang Tak Pernah Tidur\n\nlampu-lampu jalan berkedip lelah\nmenatap derap langkah yang tak pernah menyerah.\nAsap kendaraan menari di udara kelabu\nmenelan sunyi di setiap sudut waktu"
            ),
            // 14 (D)
            $this->pg(
                'Struktur bagian awal (identifikasi) pada teks deskripsi biasanya berisi tentang ....',
                [
                    'Penutup atau kesimpulan pesan penulis terhadap objek',
                    'Rincian bagian-bagian yang membentuk objek secara detail',
                    'Pendapat pribadi penulis terhadap kekurangan objek',
                    'Gambaran umum mengenai nama, lokasi, atau pernyataan umum tentang objek yang dideskripsikan',
                ],
                'D'
            ),
            // 15 (B)
            $this->pg(
                'Tujuan utama dari teks deskripsi di atas adalah ....',
                [
                    'Menceritakan proses terbentuknya Pantai Wali dari masa ke masa.',
                    'Menggambarkan keadaan suatu objek secara konkret sehingga pembaca seolah-olah melihat atau merasakannya.',
                    'Meminta pembaca untuk mengunjungi Pantai Wali pada hari libur.',
                    'Menjelaskan langkah-langkah menuju kawasan wisata Pantai Wali.',
                ],
                'B',
                'Perhatikan kutipan teks berikut!' . "\n" . 'Pantai Wali menyambut kedatangan pengunjung dengan desir ombak yang kuat dan angin pesisir yang kental dengan aroma laut. Di sebelah utara, deretan bukit kapur berdiri kokoh seolah menjaga kawasan tersebut.'
            ),
            // 16 (C)
            $this->pg(
                'Puisi lama yang berasal dari kebudayaan Melayu dan biasanya terdiri dari 4 baris dengan rima a-b-a-b disebut ....',
                ['Gurindam', 'Syair', 'Pantun', 'Mantra'],
                'C'
            ),
            // 17 (D)
            $this->pg(
                'Kalimat yang mengandung unsur citraan/pengindraan pendengaran (seolah-olah mendengar) adalah ....',
                [
                    'Pasir pantai berwarna putih bersih terbentang luas sejauh mata memandang',
                    'Buah mangga itu memiliki kulit berwarna hijau dengan daging buah kuning manis',
                    'Udara di pegunungan itu terasa sejuk menusuk hingga ke tulang',
                    'Debur ombak menghantam karang terdengar sangat keras dan memecah keheningan pagi',
                ],
                'D'
            ),
            // 18 (D)
            $this->pg(
                'Berdasarkan kutipan di atas, ciri-ciri penulisan teks prosedur yang tampak adalah ....',
                [
                    'Menggunakan konjungsi pertentangan seperti namun, tetapi, melainkan.',
                    'Mengandung kalimat ajakan yang bersifat memaksa atau mengancam pembaca.',
                    'Menggunakan ukuran/takaran yang tidak pasti dan tidak terukur.',
                    'Menggunakan kata kerja aktif/tindakan (verba material) seperti siapkan, masukkan, aduk.',
                ],
                'D',
                "Perhatikan kutipan teks prosedur cara membuat larutan oralit berikut!\n1. Siapkan satu gelas air matang hangat (sekitar 200 ml).\n2. Masukkan setengah sendok teh garam dapur dan dua sendok teh gula pasir ke dalam gelas.\n3. Aduk larutan tersebut secara perlahan hingga garam dan gula larut sepenuhnya."
            ),
            // 19 (C)
            $this->pg(
                'Ketika sebuah puisi dibacakan dengan irama tertentu, pendengar bisa merasa lebih terkesan. Hal ini menunjukkan bahwa irama adalah ....',
                [
                    'Susunan bunyi kata dalam puisi',
                    'Hasil karya sastra dari ungkapan rasa dan pikiran',
                    'Pola tekanan nada seperti tinggi-rendah, panjang-pendek, dan cepat-lambat saat puisi dibacakan',
                    'Jenis karya sastra yang mengungkapkan isi hati penulis',
                ],
                'C'
            ),
            // 20 (B)
            $this->pg(
                'Pilihan kata yang digunakan penyair untuk menciptakan makna, suasana, dan estetika dalam puisi modern disebut ....',
                ['Tipografi', 'Diksi', 'Citraan', 'Majas'],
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
                'Setelah membuat kerangka karangan mengenai peristiwa "Malam Perpisahan Sekolah", langkah selanjutnya adalah mengembangkan kerangka menjadi teks deskripsi yang utuh.',
                'Pilihlah 2 jawaban yang paling tepat dilakukan pada tahap pengembangan dan penyuntingan!',
                [
                    'Menggunakan pilihan kata (diksi) emotif dan majas untuk menghidupkan suasana haru dan kebersamaan',
                    'Menghapus seluruh bagian yang menjelaskan perasaan pribadi agar teks bersifat kaku dan ilmiah',
                    'Menggambarkan detail lokasi dan reaksi orang-orang di sekitar menggunakan cerapan panca indra',
                    'Memastikan setiap paragraf berisi data statistik jumlah tamu yang hadir secara lengkap',
                ],
                ['A', 'C']
            ),
            // 2 (A, B)
            $this->kompleks(
                'Sebuah cerpen memiliki alur yang emosional dan melibatkan beberapa tokoh dengan karakter yang bertolak belakang.',
                'Agar presentasi cerpen di depan kelas berjalan menarik dan tidak membosankan, pilihlah 2 hal yang sebaiknya dilakukan oleh penyaji!',
                [
                    'Menggunakan intonasi, artikulasi, dan tempo bicara yang bervariasi sesuai dengan suasana cerita.',
                    'Mengatur ekspresi wajah dan bahasa tubuh (gestur) untuk menghidupkan penokohan saat membacakan kutipan dialog.',
                    'Membaca keseluruhan teks cerpen dari awal hingga akhir tanpa menatap audiens agar tidak ada yang terlewatkan.',
                    'Berbicara dengan nada datar dan cepat agar durasi presentasi selesai lebih awal dari waktu yang ditentukan.',
                ],
                ['A', 'B']
            ),
            // 3 (B, C)
            $this->kompleks(
                "Bacalah teks kutipan berikut ini!\nProsedur menghadapi sidang tilang lalu lintas\n1. Pastikan Anda mengenali kesalahan lalu lintas yang dilakukan sebelum menghadiri sidang.\n2. Ketika petugas memberikan surat tilang berwarna biru, berarti Anda menerima tuduhan melanggar lalu lintas dan harus membayar denda ke bank yang ditunjuk, lalu menukarkan bukti pembayaran dengan SIM/STNK.\n3. Jika Anda memilih surat tilang berwarna merah, berarti Anda menolak tuduhan dan harus menghadapi sidang pada waktu yang telah ditentukan di Pengadilan Negeri.\n4. Anda berhak mengajukan keberatan atau membela diri di hadapan hakim saat persidangan berlangsung.",
                'Berdasarkan teks prosedur di atas, pilihlah 2 pernyataan yang benar mengenai konsekuensi dari jenis surat tilang!',
                [
                    'Surat tilang berwarna biru diberikan jika pelanggar menolak tuduhan dan ingin sidang.',
                    'Surat tilang berwarna biru mengharuskan pelanggar membayar denda langsung ke bank tanpa harus hadir di sidang pengadilan.',
                    'Surat tilang berwarna merah mengharuskan pelanggar hadir dalam sidang pengadilan pada waktu yang ditentukan.',
                    'Surat tilang berwarna merah berarti pelanggar langsung mengakui kesalahan tanpa hak membela diri.',
                ],
                ['B', 'C']
            ),
            // 4 (B, D)
            $this->kompleks(
                'Perhatikan penggalan teks deskripsi berikut!' . "\n" . '"Rumah Tongkonan adalah rumah adat masyarakat Toraja yang berasal dari Provinsi Sulawesi Selatan. Rumah ini terbuat dari kayu uru yang berkualitas tinggi dan memiliki bentuk atap yang melengkung menyerupai perahu atau tanduk kerbau."',
                'Berdasarkan struktur teks deskripsi, pilihlah 2 pernyataan yang tepat mengenai kutipan paragraf di atas!',
                [
                    'Kutipan tersebut merupakan bagian simpulan atau penutup karena berisi kesan pribadi penulis terhadap rumah adat Toraja.',
                    'Kutipan tersebut merupakan bagian identifikasi (gambaran umum) karena mengenalkan nama objek dan asal daerahnya secara garis besar.',
                    'Paragraf di atas termasuk bagian deskripsi bagian karena merinci seluruh ukiran di setiap sudut ruang dalam rumah.',
                    'Paragraf di atas menyajikan informasi umum mengenai identitas objek sebelum masuk ke rincian bagian-bagiannya.',
                ],
                ['B', 'D']
            ),
            // 5 (A, B)
            $this->kompleks(
                "Perhatikan penggalan puisi berikut ini!\nKini, semalaman begadang mengetik naskah\nTak seorang pun mempersoalkannya, tanpa berisik hanya detak jam dinding dan rintik hujan di kaca jendela menemani aksara yang menari di layar redup.",
                'Berdasarkan penggalan puisi di atas, pilihlah 2 pernyataan yang tepat mengenai unsur fisik (citraan dan majas) yang digunakan penyair!',
                [
                    'Terdapat citraan penglihatan melalui frasa "layar redup" dan "aksara yang menari".',
                    'Terdapat citraan pendengaran melalui kata "tanpa berisik", "detak jam dinding", dan "rintik hujan".',
                    'Terdapat majas hiperbola pada larik "aksara yang menari di layar redup".',
                    'Puisi tersebut terikat oleh aturan rima silang (a-b-a-b) khas puisi lama.',
                ],
                ['A', 'B']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(string $gambarCod): array
    {
        return [
            // 1 : S, B, B
            $this->bs(
                'Dalam menulis teks prosedur yang baik dan mudah dipahami pembaca, seorang penulis harus memperhatikan ciri-ciri khasnya. Manakah pernyataan berikut yang merupakan ciri-ciri dalam menulis teks prosedur?',
                [
                    ['Menggunakan majas dan kata-kata khiasan agar teks terasa indah dan puitis.', false],
                    ['Menuliskan urutan langkah-langkah secara sistematis dan tidak boleh dibolak-balik.', true],
                    ['Menggunakan kalimat perintah (imperatif) yang jelas untuk memandu pembaca melakukan tindakan.', true],
                ]
            ),
            // 2 : B, S, B
            $this->bs(
                'Bacalah penggalan teks berikut dengan saksama!' . "\n" . '"Rumah adat Baileo memiliki bentuk panggung dengan ukuran yang cukup besar dan tanpa dinding penutup di sekelilingnya. Tiang-tiangnya terbuat dari kayu pilihan yang kokoh, sementara atapnya tersusun dari daun rumbia yang dianyam rapi. Di bagian tengah ruangan, terdapat batu pamali yang diletakkan sebagai simbol penghormatan kepada leluhur."',
                [
                    ['Kutipan tersebut termasuk ke dalam struktur deskripsi bagian.', true],
                    ['Kutipan tersebut merupakan bagian simpulan karena menjelaskan fungsi batu pamali.', false],
                    ['Penulis merinci objek berdasarkan pengamatan fisik bagian-bagian bangunan.', true],
                ]
            ),
            // 3 : B, B, S
            $this->bs(
                'Bacalah kutipan cerpen di bawah ini!' . "\n" . 'Hujan sore itu turun begitu deras di sudut kota kecil ini. Andi duduk termenung di balik jendela kaca kedai kopi sambil memandangi cangkir cokelat panasnya yang mulai dingin. Sudah tiga hari surat lamaran kerjanya ditolak untuk kesekian kalinya. Di seberang jalan, seorang kakek tua penjual koran tampak basah kuyup mencoba melindungi setumpuk koran dengan jaket usangnya. Melihat itu Andi mendadak merasa masalahnya tidak ada apa-apanya dibanding perjuangan si kakek. Ia pun bangkit, keluar membawa payungnya, lalu memberikan sisa uang sakunya kepada kakek tersebut. Senyuman si kakek sore itu membuat hati Andi terasa hangat kembali.',
                [
                    ['Kutipan di atas berada pada tahap komplikasi karena mulai dimunculkan masalah atau kerumitan hidup yang dialami tokoh Andi (penolakan surat lamaran kerja).', true],
                    ['Kutipan tersebut sudah memuat bagian resolusi karena konflik batin tokoh sudah mulai mereda dan ada tindakan penyelesaian kecil saat Andi membantu kakek penjual koran.', true],
                    ['Kutipan tersebut seluruhnya merupakan bagian koda karena berisi nilai moral atau pesan kehidupan saja tanpa adanya unsur pengenalan tokoh.', false],
                ]
            ),
            // 4 : B, S, B   (teks puisi Sapardi ditempel guru pada konstanta di atas)
            $this->bs(
                "Bacalah teks puisi di bawah ini!\nHujan di Bulan Juni\nkarya: Sapardi Djoko Damono\n\n" . self::PUISI_HUJAN_BULAN_JUNI,
                [
                    ['Mengandung pesan tentang ketabahan, kebijaksanaan, dan kesabaran dalam menyimpan perasaan (amanat/tema).', true],
                    ['Menggambarkan perasaan rindu yang disampaikan secara terang-terangan dan vulgar kepada sang kekasih.', false],
                    ['Menggunakan suasana yang tenang, teduh, sekaligus melankolis (suasana).', true],
                ]
            ),
            // 5 : B, B, S   (soal bergambar: infografik fitur COD)
            $this->bs(
                'Perhatikan infografik tentang fitur COD (Cash On Delivery) berikut!',
                [
                    ['Tugas kurir hanya sebagai perantara.', true],
                    ['Pembayaran langsung ke penjual.', true],
                    ['Jika tidak sesuai, lakukan komplain ke penjual melalui e-mail.', false],
                ],
                $gambarCod
            ),
        ];
    }
}