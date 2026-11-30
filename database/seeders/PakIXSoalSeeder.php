<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Pendidikan Agama Kristen dan Budi Pekerti (PAK) | Kelas IX | SMP Negeri 01 Namrole
 *
 * Komposisi: 20 PG, 5 PG kompleks, 5 benar/salah.
 * Sumber soal: SOAL_SAS_AGAMA_KRISTEN_KELAS_IX_GANJIL_2026_2027.docx
 *
 * CATATAN KUNCI: file docx TIDAK memuat kunci jawaban. Kunci di seeder ini
 * disusun dari analisis isi soal, jadi mohon dicocokkan dengan kunci resmi guru.
 *
 * Guru  : NIP 197409272008012012
 *
 * GAMBAR: tidak ada soal yang membutuhkan gambar (gambar di docx hanya logo kop surat).
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=PakIXSoalSeeder
 */
class PakIXSoalSeeder extends Seeder
{
    /** Guru: NIP 197409272008012012. */
    private const USERNAME_GURU = '197409272008012012';

    public function run(): void
    {
        // Nama mapel di tabel `mapel`. Jika nama persisnya berbeda, simpan() akan
        // mencoba pencarian cadangan dengan kata "Agama Kristen".
        $this->simpan('Pendidikan Agama Kristen & Budi Pekerti', array_merge(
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
        $mapel = DB::table('mapel')->where('nama', $namaMapel)->first()
            ?? DB::table('mapel')->where('nama', 'like', '%Agama Kristen%')->first();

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
            $this->pg('Dalam kehidupan, perubahan sering terjadi pada diri manusia dan lingkungannya. Seorang remaja Kristen menghadapi perubahan teknologi, cara belajar, dan pola pergaulan. Sikap yang paling tepat berdasarkan iman Kristen adalah ....',
                ['menolak semua perubahan agar kebiasaan lama tetap terjaga', 'menerima setiap perubahan tanpa mempertimbangkan akibatnya', 'menilai perubahan dengan bijaksana dan memilih yang sesuai kehendak Allah', 'mengikuti perubahan hanya supaya diterima oleh kelompoknya'], 'C'),
            // 2 (B)
            $this->pg('Gereja disebut sebagai umat Allah yang baru. Makna pernyataan tersebut adalah ....',
                ['gereja hanya menunjuk pada gedung tempat ibadah', 'orang percaya dipanggil menjadi persekutuan umat milik Allah yang hidup dalam iman kepada Kristus', 'gereja merupakan kelompok orang yang memiliki latar belakang sama', 'gereja hanya terdiri atas para pemimpin dan pelayan khusus'], 'B'),
            // 3 (D)
            $this->pg('Sebuah gereja memiliki kegiatan rutin, tetapi semakin sedikit remaja yang terlibat. Sebagian remaja merasa pendapat dan kemampuan mereka tidak diberi ruang. Langkah pembaruan yang paling tepat adalah ....',
                ['menghentikan seluruh kegiatan remaja', 'meminta remaja mengikuti semua kegiatan tanpa berdiskusi', 'mempertahankan cara lama karena sudah menjadi tradisi', 'melibatkan remaja dalam evaluasi, perencanaan, dan pelaksanaan pelayanan'], 'D'),
            // 4 (A)
            $this->pg('Dalam ibadah remaja, bentuk perubahan yang paling mendorong keterlibatan aktif dan kreatif adalah ....',
                ['memberi kesempatan remaja memimpin doa, musik, pembacaan Alkitab, dan refleksi', 'membatasi remaja hanya sebagai pendengar', 'menghapus semua unsur pembelajaran Alkitab', 'menyerahkan seluruh pelayanan hanya kepada orang dewasa'], 'A'),
            // 5 (C)
            $this->pg('Kelompok remaja ingin menyusun kegiatan pelayanan bagi warga sekitar. Kegiatan yang paling sesuai dengan panggilan gereja adalah ....',
                ['mengadakan lomba yang hanya mengutamakan kemenangan kelompok', 'membuat kegiatan untuk mencari popularitas di media sosial', 'mengadakan kunjungan, berbagi kebutuhan pokok, dan kegiatan belajar bagi anak-anak', 'mengadakan pertemuan yang tidak melibatkan masyarakat'], 'C'),
            // 6 (B)
            $this->pg('Seorang remaja menyadari bahwa ia sering mengejek teman yang berbeda pendapat. Perubahan diri yang paling menunjukkan iman adalah ....',
                ['menghindari semua teman agar tidak terjadi masalah', 'mengakui kesalahan, meminta maaf, dan membiasakan diri menghargai orang lain', 'menunggu teman meminta maaf terlebih dahulu', 'tetap mengejek selama teman tidak membalas'], 'B'),
            // 7 (D)
            $this->pg('Dalam Perjanjian Lama, kisah Allah memelihara bangsa Israel di padang gurun melalui manna dan burung puyuh menunjukkan bahwa ....',
                ['Allah hanya memelihara orang yang tidak pernah mengalami kesulitan', 'manusia tidak perlu berusaha karena semua kebutuhan datang dengan sendirinya', 'pemeliharaan Allah hanya berlaku pada masa Perjanjian Lama', 'Allah mengetahui dan mencukupkan kebutuhan umat-Nya menurut kehendak-Nya'], 'D'),
            // 8 (A)
            $this->pg('Kisah Nuh dan bahtera memperlihatkan pemeliharaan Allah atas ciptaan. Kesimpulan yang tepat dari kisah tersebut adalah ....',
                ['Allah berkuasa menjaga kehidupan dan memberi kesempatan bagi kelangsungan ciptaan', 'manusia dapat menyelamatkan seluruh ciptaan tanpa pertolongan Allah', 'pemeliharaan Allah hanya ditujukan kepada manusia tertentu', 'alam semesta tidak memiliki hubungan dengan kehendak Allah'], 'A'),
            // 9 (B)
            $this->pg('Yesus memberi makan orang banyak dan menyembuhkan orang sakit. Pelayanan tersebut menunjukkan bahwa pemeliharaan Allah ....',
                ['hanya berhubungan dengan kebutuhan rohani', 'berlangsung melalui kasih dan tindakan nyata yang memperhatikan kebutuhan manusia secara utuh', 'berakhir setelah peristiwa yang dicatat dalam Alkitab', 'hanya ditujukan kepada orang yang kaya'], 'B'),
            // 10 (C)
            $this->pg('Dalam sebuah keluarga Kristen, orang tua bekerja, anggota keluarga saling mendukung, dan mereka berdoa saat menghadapi kesulitan. Hal tersebut dapat dipahami sebagai ....',
                ['bukti bahwa keluarga tidak akan pernah mengalami masalah', 'alasan untuk tidak berusaha memenuhi kebutuhan hidup', 'bentuk pemeliharaan Allah yang dapat dialami melalui tanggung jawab, kasih, dan kebersamaan keluarga', 'tanda bahwa doa menggantikan semua tanggung jawab manusia'], 'C'),
            // 11 (D)
            $this->pg('Ketika keluarganya menghadapi kesulitan ekonomi, seorang remaja tetap bersyukur dan membantu sesuai kemampuannya. Sikap tersebut menunjukkan ....',
                ['penyangkalan terhadap masalah yang sedang terjadi', 'sikap pasrah tanpa melakukan apa pun', 'anggapan bahwa kesulitan tidak perlu dibicarakan', 'iman dan rasa syukur yang disertai tanggung jawab serta tindakan nyata'], 'D'),
            // 12 (A)
            $this->pg('Ayub tetap mengarahkan hidupnya kepada Allah ketika mengalami penderitaan. Teladan iman Ayub mengajarkan bahwa ....',
                ['kesetiaan dan rasa hormat kepada Allah tidak boleh bergantung hanya pada keadaan yang menyenangkan', 'orang beriman tidak akan pernah mengalami penderitaan', 'bersyukur berarti tidak boleh merasa sedih', 'penderitaan selalu membuktikan bahwa seseorang bersalah'], 'A'),
            // 13 (B)
            $this->pg('Pernyataan yang paling tepat tentang rasa syukur dalam iman Kristen adalah ....',
                ['cukup diucapkan ketika seseorang menerima hadiah', 'diwujudkan melalui ucapan terima kasih sekaligus tindakan yang baik dan bertanggung jawab', 'hanya dilakukan ketika semua keinginan terpenuhi', 'tidak perlu ditunjukkan kepada sesama'], 'B'),
            // 14 (C)
            $this->pg('Seorang siswa gagal dalam perlombaan dan merasa kecewa. Perilaku yang menunjukkan rasa syukur sekaligus kedewasaan iman adalah ....',
                ['menyalahkan semua anggota kelompok', 'berhenti mencoba karena merasa tidak dihargai', 'mengakui kekecewaan, mengevaluasi usaha, menghargai peserta lain, dan tetap belajar', 'berpura-pura tidak peduli terhadap hasil'], 'C'),
            // 15 (D)
            $this->pg('Setelah mendengarkan lagu tentang rasa syukur dan mewawancarai seseorang yang tetap melayani dalam kesulitan, seorang remaja hendak menerapkan teladan tersebut. Tindakan yang paling tepat adalah ....',
                ['menceritakan kelemahan orang yang diwawancarai kepada teman', 'menilai bahwa pengalaman orang lain pasti sama dengan dirinya', 'menyimpan pesan lagu dan wawancara tanpa melakukan apa pun', 'membuat karya atau tindakan pelayanan yang mencerminkan rasa syukur'], 'D'),
            // 16 (B)
            $this->pg('Yesus membasuh kaki murid-murid-Nya. Tindakan ini memperlihatkan bahwa pelayanan Kristen seharusnya ....',
                ['dilakukan agar pelayan memperoleh kedudukan tinggi', 'didasarkan pada kasih, kerendahan hati, dan kesediaan melayani', 'hanya dilakukan kepada orang yang dapat membalas kebaikan', 'menjadi kesempatan untuk menunjukkan kekuasaan'], 'B'),
            // 17 (A)
            $this->pg('Yesus berdoa dan tetap teguh menyatakan kebenaran. Keteladanan tersebut mengajarkan bahwa orang percaya perlu ....',
                ['mengandalkan doa dan tetap berpegang pada kebenaran dalam setiap keputusan', 'berdoa hanya ketika menghadapi masalah besar', 'menghindari kebenaran agar tidak berbeda dengan orang lain', 'mengutamakan pendapat sendiri daripada kehendak Allah'], 'A'),
            // 18 (C)
            $this->pg('Yesus menyembuhkan orang sakit, menerima orang yang tersisih, dan mengampuni orang berdosa. Pelayanan itu disebut memulihkan manusia secara utuh karena ....',
                ['hanya memperhatikan keadaan fisik', 'hanya mengubah kedudukan sosial seseorang', 'memperhatikan kebutuhan fisik, sosial, emosional, dan rohani manusia', 'mengutamakan orang yang mampu membalas pelayanan'], 'C'),
            // 19 (D)
            $this->pg('Di sekolah, seorang teman dikucilkan karena memiliki kesulitan belajar. Tindakan yang paling mencerminkan pelayanan Yesus adalah ....',
                ['membiarkannya agar belajar mandiri', 'menjadikannya bahan lelucon agar lebih kuat', 'membantu hanya jika mendapat imbalan', 'mendekati dengan hormat, mendengarkan, dan membantu sesuai kebutuhannya'], 'D'),
            // 20 (B)
            $this->pg('Seorang remaja berkomitmen menjadi teladan bagi sesama. Komitmen yang paling nyata adalah ....',
                ['hanya mengajak orang lain berbuat baik tanpa melakukannya', 'menunjukkan kejujuran, kepedulian, kesediaan melayani, dan konsisten dalam tindakan', 'melayani hanya ketika dilihat pemimpin gereja', 'memilih teman yang dapat menguntungkan dirinya'], 'B'),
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
                'Dalam pelayanan gereja, pengurus remaja mengevaluasi ibadah yang selama ini hanya berpusat pada orang dewasa. Mereka ingin memberi ruang bagi remaja untuk mengembangkan talenta dan berpartisipasi.',
                'Dua tindakan yang paling tepat untuk memperbarui ibadah agar remaja terlibat aktif adalah ....',
                ['Membentuk tim remaja untuk menyiapkan musik, doa, dan pembacaan Alkitab', 'Melarang remaja memberi masukan karena belum berpengalaman', 'Mengadakan diskusi dan refleksi Alkitab yang dipimpin secara bergantian oleh remaja', 'Menghilangkan seluruh unsur firman dalam ibadah'],
                ['A', 'C']
            ),
            // 22 (B, C)
            $this->kompleks(
                'Keluarga Rina sedang menghadapi masa sulit. Mereka tetap berdoa, saling menguatkan, mengatur kebutuhan dengan bijak, dan menerima bantuan dari kerabat.',
                'Dua hal yang menunjukkan pemeliharaan Allah dapat dialami melalui kehidupan keluarga adalah ....',
                ['Keluarga tidak perlu berusaha karena Allah pasti memenuhi semua keinginan', 'Kasih dan dukungan antaranggota keluarga', 'Kesediaan bekerja, bertanggung jawab, dan saling menolong', 'Menyalahkan anggota keluarga yang mengalami kesulitan'],
                ['B', 'C']
            ),
            // 23 (A, C)
            $this->kompleks(
                'Seorang remaja mendengar kisah Ayub dan melihat seorang tetangganya tetap berbagi meskipun hidup sederhana. Ia ingin menyatakan syukur melalui tindakan.',
                'Dua tindakan yang sesuai dengan sikap bersyukur dalam iman Kristen adalah ....',
                ['Mengucap syukur dan menggunakan kemampuan untuk menolong sesama', 'Membandingkan berkat yang diterima dengan milik orang lain', 'Tetap berbuat baik dan tekun meskipun keadaan tidak mudah', 'Menolong hanya jika memperoleh pujian'],
                ['A', 'C']
            ),
            // 24 (B, D)
            $this->kompleks(
                'Dalam perumpamaan tentang talenta, setiap hamba menerima kepercayaan sesuai kemampuannya. Talenta itu harus dipertanggungjawabkan.',
                'Dua sikap yang menunjukkan tanggung jawab atas talenta dari Tuhan adalah ....',
                ['Menyembunyikan kemampuan karena takut gagal', 'Mengembangkan keterampilan untuk melayani sesama', 'Menggunakan kemampuan hanya untuk memperoleh pujian', 'Melatih dan memakai kemampuan untuk memuliakan Tuhan'],
                ['B', 'D']
            ),
            // 25 (A, C)
            $this->kompleks(
                'Roh Kudus menolong orang percaya untuk hidup sesuai kehendak Allah. Dalam kehidupan sehari-hari, seorang remaja menghadapi tekanan untuk berbohong dan ikut mengejek teman.',
                'Dua tindakan yang menunjukkan hidup dipimpin Roh Kudus adalah ....',
                ['Memilih berkata jujur meskipun menghadapi risiko tidak disukai', 'Mengikuti teman agar tidak dianggap berbeda', 'Menolak ikut mengejek dan menunjukkan kasih kepada teman', 'Membalas perlakuan buruk dengan tindakan yang sama'],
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
            // 26 : B, B, S
            $this->bs(
                'Roh Kudus hadir dalam peristiwa Pentakosta dan menolong para murid untuk bersaksi tentang Kristus. Karya Roh Kudus juga menolong orang percaya bertumbuh dalam iman.',
                [
                    ['Roh Kudus adalah Pribadi Allah, bukan sekadar kekuatan atau pengaruh.', true],
                    ['Peristiwa Pentakosta menunjukkan bahwa Roh Kudus memperlengkapi para murid untuk bersaksi.', true],
                    ['Buah Roh hanya berkaitan dengan kemampuan berbicara di depan umum.', false],
                ]
            ),
            // 27 : B, S, B
            $this->bs(
                'Seorang remaja menghadapi ajakan untuk melakukan hal yang bertentangan dengan imannya. Ia mengingat teladan Yesus yang berdoa dan tetap setia kepada kehendak Bapa ketika dicobai.',
                [
                    ['Doa menolong orang percaya membangun hubungan dengan Allah dan menghadapi tantangan iman.', true],
                    ['Teladan Yesus menunjukkan bahwa orang percaya boleh mengabaikan kebenaran demi diterima kelompok.', false],
                    ['Roh Kudus menolong orang percaya memilih tindakan yang sesuai dengan kehendak Allah.', true],
                ]
            ),
            // 28 : B, S, B
            $this->bs(
                'Di lingkungan gereja, beberapa remaja memiliki kemampuan bermusik, mengajar, menggambar, dan mengorganisasi kegiatan. Mereka menggunakan kemampuan tersebut untuk melayani.',
                [
                    ['Talenta perlu dikembangkan dan dipertanggungjawabkan, bukan disembunyikan karena takut mencoba.', true],
                    ['Pelayanan yang benar hanya dinilai dari popularitas pelakunya.', false],
                    ['Orang percaya diberkati agar dapat menjadi berkat bagi sesama.', true],
                ]
            ),
            // 29 : B, B, S
            $this->bs(
                'Dalam pergaulan, remaja sering menghadapi pengaruh gaya hidup konsumtif, materialistis, dan permisif. Firman Tuhan dan pemuridan menolong remaja mengambil keputusan yang benar.',
                [
                    ['Gaya hidup konsumtif dapat mendorong seseorang mengutamakan keinginan daripada kebutuhan.', true],
                    ['Menjaga tubuh sebagai Bait Allah berarti menggunakan tubuh dan hidup untuk hal-hal yang berkenan kepada Allah.', true],
                    ['Konsep diri yang kuat berarti merasa lebih baik dan lebih berharga daripada orang lain.', false],
                ]
            ),
            // 30 : S, B, B
            $this->bs(
                'Gereja dipanggil untuk terus diperbarui agar mampu melaksanakan tugas pelayanan. Remaja dapat terlibat melalui ibadah, kegiatan sosial, dan penggunaan talenta.',
                [
                    ['Pembaruan gereja berarti meninggalkan seluruh ajaran iman dan mengikuti semua tren.', false],
                    ['Remaja dapat ikut merancang kegiatan pelayanan sesuai kebutuhan sesama.', true],
                    ['Perubahan pribadi yang sesuai kehendak Allah merupakan salah satu wujud iman.', true],
                ]
            ),
        ];
    }
}