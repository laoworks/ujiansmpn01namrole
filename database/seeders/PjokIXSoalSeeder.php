<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : PJOK | Kelas IX | SMP Negeri 01 Namrole
 * Guru  : Kalsum Souwakil, S.Pd., Gr. (users.id = 23, NIP 199402132024212026)
 *
 * Semua kunci jawaban sudah dicocokkan dengan isi soal dan sesuai dengan file kunci guru.
 * Soal ini tidak memakai gambar.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=PjokIXSoalSeeder
 */
class PjokIXSoalSeeder extends Seeder
{
    private const USERNAME_GURU = '199402132024212026';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` adalah "PJOK" (id 8).
        $this->simpan('PJOK', array_merge(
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
            $this->pg('Berdasarkan cerita tersebut, teknik yang dilakukan Andi disebut ....',
                ['Shooting', 'Passing', 'Heading', 'Dribbling'], 'B',
                'Pada pembelajaran PJOK di SMP Negeri 01 Namrole, Pak Abdul menjelaskan teknik dasar permainan sepak bola. Setelah memberikan penjelasan, beliau meminta murid melakukan latihan mengoper bola kepada teman satu tim. Andi menggunakan kaki bagian dalam agar bola dapat diarahkan dengan tepat kepada temannya.'),
            // 2 (C)
            $this->pg('Teknik dasar yang dilakukan Budi adalah ....',
                ['Throw in', 'Heading', 'Dribbling', 'Shooting'], 'C',
                'Saat pertandingan antarkelas di SMP Negeri 01 Namrole, tim kelas IX mendapatkan kesempatan menyerang. Budi membawa bola melewati dua pemain lawan dengan menggunakan kaki kanan dan kiri secara bergantian. Ia berusaha mempertahankan penguasaan bola agar tidak direbut lawan.'),
            // 3 (B)
            $this->pg('Tujuan utama teknik yang dilakukan Rian adalah ....',
                ['Mengoper bola kepada teman', 'Mencetak gol ke gawang lawan', 'Menghentikan bola', 'Menghalangi pergerakan lawan'], 'B',
                'Dalam pertandingan sepak bola antarkelas, Rian berhasil melewati pemain bertahan lawan. Ketika berada dekat dengan gawang, ia langsung menendang bola dengan kuat dan terarah menuju gawang untuk memperoleh angka.'),
            // 4 (A)
            $this->pg('Teknik yang dilakukan Siti disebut ....',
                ['Controlling', 'Shooting', 'Heading', 'Throw in'], 'A',
                'Pada saat latihan sepak bola, Pak Abdul meminta murid untuk berpasangan. Siti menerima umpan dari temannya. Agar bola tidak memantul terlalu jauh, Siti menggunakan telapak kaki untuk menghentikan dan menguasai bola.'),
            // 5 (C)
            $this->pg('Teknik dasar yang dilakukan Fajar adalah ....',
                ['Passing', 'Dribbling', 'Heading', 'Tackling'], 'C',
                'Dalam pertandingan sepak bola, sebuah bola melambung tinggi di depan gawang. Pemain bernama Fajar melompat dan menggunakan bagian kepala untuk mengarahkan bola menuju gawang lawan.'),
            // 6 (B)
            $this->pg('Berdasarkan situasi tersebut, teknik yang digunakan Riko adalah ....',
                ['Bounce pass, karena bola dipantulkan ke lantai', 'Chest pass, karena bola dioper dari depan dada', 'Overhead pass, karena bola dilempar dari atas kepala', 'Shooting, karena bola diarahkan menuju ring'], 'B',
                'Pada pembelajaran PJOK di SMP Negeri 01 Namrole, Pak Abdul memberikan materi permainan bola basket. Dalam kegiatan praktik, tim kelas IX melakukan pertandingan sederhana. Ketika bola berada di tangan Riko, dua pemain lawan langsung mendekatinya sehingga ia kesulitan bergerak. Riko melihat temannya berada dalam posisi bebas di dekat area tengah lapangan. Ia kemudian mengoper bola menggunakan kedua tangan dari depan dada agar bola sampai dengan cepat dan tepat kepada temannya.'),
            // 7 (B)
            $this->pg('Pelanggaran yang dilakukan Dimas disebut ....',
                ['Traveling', 'Double dribble', 'Personal foul', 'Three-second violation'], 'B',
                'Dalam pertandingan antarkelas di SMP Negeri 01 Namrole, tim kelas IX sedang melakukan serangan. Dimas membawa bola sambil menggiringnya menggunakan tangan kanan. Setelah berhenti dan memegang bola dengan kedua tangan, ia kembali menggiring bola tanpa terlebih dahulu mengoper atau melakukan tembakan. Wasit kemudian menghentikan permainan karena tindakan tersebut melanggar peraturan.'),
            // 8 (C)
            $this->pg('Berdasarkan cerita tersebut, berapa poin yang diperoleh tim Arman dari tembakan tersebut?',
                ['Satu poin', 'Dua poin', 'Tiga poin', 'Empat poin'], 'C',
                'Pada pertandingan bola basket antarkelas, tim kelas IX tertinggal dua angka. Beberapa detik sebelum pertandingan berakhir, bola berhasil dikuasai oleh Arman. Ia melihat posisi ring cukup jauh dari tempatnya berdiri. Dengan mempertimbangkan jarak, keseimbangan tubuh, dan ketepatan arah bola, Arman melakukan tembakan dari luar garis tiga angka. Bola berhasil masuk ke dalam ring.'),
            // 9 (A)
            $this->pg('Strategi pertahanan yang paling sesuai dengan arahan tersebut adalah ....',
                ['Man to man defense', 'Fast break', 'Give and go', 'Dribbling'], 'A',
                'Dalam pertandingan bola basket, tim kelas IX menghadapi lawan yang memiliki kemampuan menggiring dan mengoper bola dengan baik. Pak Abdul mengamati bahwa beberapa pemain bertahan hanya memperhatikan bola dan tidak menjaga posisi lawan. Akibatnya, pemain lawan sering mendapatkan ruang kosong untuk melakukan tembakan. Pak Abdul kemudian mengarahkan pemain agar menjaga lawan masing-masing, memperhatikan pergerakan bola, dan saling membantu ketika terjadi serangan.'),
            // 10 (B)
            $this->pg('Kombinasi teknik yang paling tepat berdasarkan cerita tersebut adalah ....',
                ['Passing, heading, dan blocking', 'Dribbling, passing, dan lay-up shoot', 'Shooting, servis, dan dribbling', 'Rebound, tackling, dan chest pass'], 'B',
                'Dalam kegiatan praktik PJOK, Pak Abdul memberikan tugas kepada kelompok murid untuk memperagakan rangkaian gerakan menyerang. Kelompok pertama memulai dengan menggiring bola melewati pemain bertahan, kemudian mengoper bola kepada teman yang berada dekat ring. Pemain tersebut menangkap bola, menjaga keseimbangan tubuh, lalu melangkah dan melompat untuk memasukkan bola ke dalam ring menggunakan satu tangan.'),
            // 11 (C)
            $this->pg('Teknik serangan yang dilakukan oleh pemain ketiga disebut ....',
                ['Blocking', 'Servis', 'Smash', 'Passing'], 'C',
                'Saat pertandingan bola voli antarkelas berlangsung di SMP Negeri 01 Namrole, tim kelas IX mendapatkan kesempatan menyerang. Pemain pertama menerima bola menggunakan passing bawah, pemain kedua mengatur bola dengan passing atas, sedangkan pemain ketiga melompat dan memukul bola dengan kuat ke daerah kosong lawan. Strategi tersebut berhasil menghasilkan angka karena lawan tidak mampu mengembalikan bola.'),
            // 12 (A)
            $this->pg('Kesalahan utama yang perlu diperbaiki Gilang adalah ....',
                ['Mengarahkan pukulan dan mengontrol kekuatan servis', 'Menggunakan kedua tangan untuk menangkap bola', 'Berdiri membelakangi net ketika melakukan servis', 'Mengganti servis dengan teknik heading'], 'A',
                'Pada saat praktik PJOK, Pak Abdul meminta murid melakukan servis atas. Gilang mendapatkan giliran pertama. Ia melempar bola ke atas, kemudian memukulnya menggunakan telapak tangan. Namun, karena kurang memperhatikan arah pukulan dan kekuatan tangan, bola justru melambung keluar melewati garis belakang lapangan lawan. Teman-temannya kemudian diminta menganalisis penyebab kegagalan tersebut.'),
            // 13 (B)
            $this->pg('Berdasarkan situasi tersebut, tindakan dua pemain di dekat net merupakan teknik ....',
                ['Passing atas', 'Blocking', 'Servis bawah', 'Set up'], 'B',
                'Dalam pertandingan bola voli antara kelas IX dan VIII di SMP Negeri 01 Namrole, pemain lawan melakukan smash keras menuju daerah permainan tim IX. Dua pemain yang berada dekat net segera melompat secara bersamaan dengan kedua tangan diangkat melewati net untuk membendung arah bola. Sementara itu, pemain belakang bersiap mengantisipasi bola yang mungkin melewati bendungan tersebut.'),
            // 14 (C)
            $this->pg('Nilai karakter yang paling tepat ditunjukkan oleh kapten tim tersebut adalah ....',
                ['Egois dan ingin menang sendiri', 'Tidak peduli terhadap anggota tim', 'Sportivitas, tanggung jawab, dan kerja sama', 'Mengutamakan kemampuan individu daripada kelompok'], 'C',
                'Pada pertandingan final antarkelas di SMP Negeri 01 Namrole, tim kelas IX mengalami kekalahan sementara. Salah satu pemain melakukan kesalahan saat menerima servis sehingga bola jatuh di daerah sendiri. Beberapa teman mulai menyalahkannya. Namun, kapten tim segera mengingatkan seluruh anggota agar tidak saling menyalahkan, tetap berkomunikasi, memperbaiki posisi, dan memberikan semangat kepada pemain yang melakukan kesalahan. Pada kesempatan berikutnya, mereka berhasil membangun serangan dengan baik.'),
            // 15 (B)
            $this->pg('Berdasarkan cerita tersebut, teknik yang sedang dilakukan Ucan disebut ....',
                ['Melayang', 'Awalan', 'Pendaratan', 'Tolakan'], 'B',
                'Pada pembelajaran PJOK di SMP Negeri 01 Namrole, Pak Abdul memberikan materi atletik tentang lompat jauh. Sebelum melakukan lompatan, murid diminta berlari dari jarak tertentu menuju papan tumpuan. Ucan berlari dengan kecepatan yang semakin meningkat agar memperoleh dorongan maksimal ketika melakukan tolakan. Namun, pada percobaan pertama, langkah Ucan kurang teratur sehingga ia kesulitan memperkirakan posisi kaki ketika mencapai papan tumpuan.'),
            // 16 (B)
            $this->pg('Kesalahan yang dilakukan Sinta adalah ....',
                ['Melakukan tolakan menggunakan satu kaki', 'Melakukan tolakan menggunakan kedua kaki secara bersamaan', 'Melakukan awalan dengan berlari', 'Mengayunkan kedua tangan ketika melompat'], 'B',
                'Ketika praktik lompat jauh berlangsung, Sinta sudah melakukan awalan dengan kecepatan yang cukup baik. Saat mendekati papan tumpuan, ia meletakkan salah satu kaki terkuat pada papan, kemudian mendorong tubuhnya ke depan dan ke atas. Akan tetapi, pada percobaan berikutnya, ia menggunakan kedua kaki secara bersamaan untuk menolak sehingga gerakannya tidak sesuai dengan teknik lompat jauh.'),
            // 17 (C)
            $this->pg('Tahapan gerakan yang sedang dilakukan Fajar adalah ....',
                ['Awalan', 'Tolakan', 'Melayang di udara', 'Pendaratan'], 'C',
                'Dalam kegiatan pembelajaran PJOK, Pak Abdul mengamati lompatan Fajar. Setelah melakukan awalan dan tolakan menggunakan satu kaki, tubuh Fajar terangkat ke udara. Ketika berada di udara, ia mengayunkan kedua tangan dan mengatur posisi kaki agar tubuh tetap seimbang serta jarak lompatan menjadi lebih maksimal.'),
            // 18 (C)
            $this->pg('Berdasarkan cerita tersebut, kesalahan yang dilakukan Andi adalah ....',
                ['Tidak mengayunkan tangan ketika berlari', 'Tidak mengarahkan kedua kaki ke depan', 'Menjatuhkan tangan ke belakang saat mendarat', 'Menggunakan satu kaki untuk melakukan tolakan'], 'C',
                'Pada saat penilaian praktik atletik di SMP Negeri 01 Namrole, Andi berhasil melakukan awalan dan tolakan dengan baik. Ketika berada di udara, kedua kakinya diarahkan ke depan. Namun, saat menyentuh bak pasir, ia menjatuhkan kedua tangannya ke belakang sehingga meninggalkan bekas sentuhan yang lebih dekat dengan papan tumpuan. Akibatnya, jarak lompatan yang diukur menjadi lebih pendek.'),
            // 19 (B)
            $this->pg('Berdasarkan pemahaman teknik dasar lompat jauh, urutan gerakan yang benar adalah ....',
                ['Tolakan – awalan – pendaratan – melayang', 'Awalan – tolakan – melayang – pendaratan', 'Melayang – awalan – tolakan – pendaratan', 'Awalan – melayang – pendaratan – tolakan'], 'B',
                'Pak Abdul memberikan tantangan kepada murid kelas IX untuk menjelaskan urutan teknik lompat jauh sebelum melakukan praktik di lapangan sekolah. Dalam diskusi kelompok, beberapa murid memberikan pendapat yang berbeda. Ada yang mengatakan bahwa pendaratan harus dilakukan sebelum melayang, sedangkan murid lainnya menyatakan bahwa tolakan dilakukan setelah awalan.'),
            // 20 (B)
            $this->pg('Teknik yang dilakukan Riko untuk menguasai bola pantulan disebut ....',
                ['Shooting', 'Rebound', 'Dribbling', 'Passing'], 'B',
                'Dalam pertandingan bola basket antarkelas di SMP Negeri 01 Namrole, pemain kelas IX melakukan tembakan ke arah ring. Namun, bola tidak berhasil masuk dan memantul kembali ke lapangan. Melihat kesempatan tersebut, Riko segera melompat, menggunakan kedua tangannya untuk menangkap bola sebelum dikuasai lawan, kemudian memberikan operan kepada teman satu timnya.'),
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
                'Pada pembelajaran PJOK, Pak Abdul meminta murid kelas IX melakukan latihan memukul bola softball. Rina berdiri di area pemukul sambil memegang bat dengan kedua tangan. Ketika bola dilempar oleh pitcher, Rina memperhatikan arah bola kemudian mengayunkan alat pemukul hingga bola melambung ke daerah lapangan lawan.',
                'Berdasarkan cerita tersebut, pilihlah 2 pernyataan yang benar!',
                ['Bat digunakan untuk memukul bola.', 'Glove digunakan untuk menendang bola.', 'Pitcher bertugas melempar bola kepada pemukul.', 'Pemukul harus menangkap bola dengan kedua kaki.'],
                ['A', 'C']
            ),
            // 22 (A, C)
            $this->kompleks(
                'Dalam latihan softball di SMP Negeri 01 Namrole, Andi dan Budi berlatih menangkap bola. Andi mengarahkan pandangan ke bola yang datang, kemudian menggunakan glove untuk menangkapnya. Budi juga berlatih mengatur posisi tubuh agar dapat menerima bola dengan baik.',
                'Berdasarkan cerita tersebut, pilihlah 2 tindakan yang benar!',
                ['Memperhatikan arah datangnya bola.', 'Menutup mata ketika bola mendekat.', 'Menggunakan glove untuk membantu menangkap bola.', 'Menendang bola ketika datang.'],
                ['A', 'C']
            ),
            // 23 (A, C)
            $this->kompleks(
                'Pada pertandingan antarkelas, seorang pemain berhasil memukul bola dan segera berlari menuju base pertama. Regu bertahan berusaha mengambil bola dan mengirimkannya kepada teman yang menjaga base agar dapat menghentikan pelari.',
                'Pilihlah 2 pernyataan yang benar!',
                ['Pemain yang memukul bola dapat berlari menuju base pertama.', 'Pemain bertahan harus membiarkan pelari mencapai seluruh base.', 'Regu bertahan berusaha menghentikan kemajuan pelari sesuai aturan permainan.', 'Pemain hanya boleh berlari setelah pertandingan selesai.'],
                ['A', 'C']
            ),
            // 24 (A, C)
            $this->kompleks(
                'Pak Abdul menjelaskan posisi pemain softball kepada murid. Beliau menerangkan bahwa setiap pemain mempunyai tugas berbeda. Ada pemain yang bertugas melempar bola, ada yang menangkap bola di belakang pemukul, dan ada pula yang menjaga daerah lapangan.',
                'Pilihlah 2 pernyataan yang benar!',
                ['Pitcher bertugas melempar bola kepada pemukul.', 'Catcher bertugas menjaga gawang.', 'Catcher berada di belakang pemukul untuk menerima lemparan.', 'Batter bertugas menjadi wasit pertandingan.'],
                ['A', 'C']
            ),
            // 25 (B, C)
            $this->kompleks(
                'Dalam pertandingan softball di SMP Negeri 01 Namrole, tim kelas IX mengalami kekalahan. Beberapa pemain merasa kecewa karena melakukan kesalahan. Namun, kapten tim mengajak seluruh anggota untuk menerima hasil pertandingan, menghormati lawan, dan berlatih lebih giat.',
                'Pilihlah 2 sikap positif yang ditunjukkan dalam cerita tersebut!',
                ['Menyalahkan teman satu tim.', 'Menerima hasil pertandingan dengan sportif.', 'Menghargai lawan dan keputusan wasit.', 'Meninggalkan lapangan tanpa menghormati lawan.'],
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
            // 26 : B, S, B
            $this->bs(
                'Pada kegiatan pertandingan olahraga antarkelas di SMP Negeri 01 Namrole, tim kelas IX bertanding melawan kelas VIII. Pertandingan berlangsung sangat menarik. Andi sebagai pemain tengah berhasil menguasai bola. Ia tidak langsung menendang bola ke arah gawang, tetapi memperhatikan posisi teman-temannya. Setelah melihat Budi berada di sisi kanan tanpa penjagaan lawan, Andi mengoper bola menggunakan kaki bagian dalam. Budi menerima bola dengan baik, kemudian menggiringnya mendekati daerah pertahanan lawan.',
                [
                    ['Mengoper bola menggunakan kaki bagian dalam merupakan teknik passing dalam sepak bola.', true],
                    ['Pemain sepak bola harus selalu menggiring bola dan tidak boleh mengoper kepada teman.', false],
                    ['Memperhatikan posisi teman merupakan bagian dari strategi permainan.', true],
                ]
            ),
            // 27 : B, S, B
            $this->bs(
                'Dalam pertandingan berikutnya, tim kelas IX menghadapi serangan cepat dari lawan. Pemain bertahan bernama Rudi berusaha menghentikan serangan dengan memperhatikan pergerakan lawan. Ia menghalangi arah bola dan berusaha merebutnya tanpa mendorong atau menjatuhkan pemain lawan. Setelah berhasil menguasai bola, Rudi segera mengoper kepada teman satu timnya untuk memulai serangan balik.',
                [
                    ['Pemain bertahan bertugas membantu menghalangi serangan lawan.', true],
                    ['Mendorong lawan merupakan teknik bertahan yang selalu diperbolehkan.', false],
                    ['Mengoper bola setelah berhasil merebutnya dapat membantu membangun serangan balik.', true],
                ]
            ),
            // 28 : B, B, S
            $this->bs(
                'Pada pembelajaran PJOK, Pak Abdul membagi murid menjadi dua kelompok untuk bermain bola basket. Tim pertama dipimpin oleh Dika. Dalam pertandingan, Dika menggiring bola menggunakan satu tangan sambil memperhatikan posisi teman. Ketika mendekati daerah lawan, ia memberikan operan kepada Rina menggunakan teknik chest pass. Rina kemudian melakukan tembakan ke arah ring dan berhasil memasukkan bola dari luar garis tiga angka.',
                [
                    ['Menggiring bola dalam permainan basket disebut dribbling.', true],
                    ['Chest pass merupakan teknik mengoper bola dari depan dada.', true],
                    ['Tembakan yang sah dari luar garis tiga angka memperoleh dua poin.', false],
                ]
            ),
            // 29 : B, S, B
            $this->bs(
                'Pada pelajaran PJOK, siswa kelas IX SMP Negeri 01 Namrole mempelajari olahraga lompat jauh. Pak Abdul menjelaskan bahwa lompat jauh bertujuan untuk melompat sejauh mungkin. Andi melakukan awalan dengan berlari, kemudian menolak menggunakan satu kaki, melayang di udara, dan mendarat dengan kedua kaki di bak pasir. Sebelum berlatih, murid melakukan pemanasan agar terhindar dari cedera.',
                [
                    ['Seorang siswa melakukan lompat jauh bertujuan melompat sejauh mungkin.', true],
                    ['Salah satu siswa melakukan tolakan yang dilakukan menggunakan dua kaki.', false],
                    ['Murid melakukan teknik awalan lompat jauh yang dilakukan dengan berlari.', true],
                ]
            ),
            // 30 : B, S, B
            $this->bs(
                'Pada pelajaran PJOK, siswa kelas IX SMP Negeri 01 Namrole mempelajari permainan softbol. Guru menjelaskan bahwa softbol merupakan permainan bola kecil yang dimainkan oleh dua regu. Dalam permainan ini, pemain melakukan lemparan, menangkap bola, memukul bola dengan tongkat pemukul, dan berlari menuju base untuk memperoleh poin. Setiap pemain harus bekerja sama dengan tim agar dapat memenangkan pertandingan.',
                [
                    ['Salah satu pemain berlari menuju base untuk memperoleh poin.', true],
                    ['Seorang pemain softbol tidak perlu bekerja sama dengan tim.', false],
                    ['Menangkap bola merupakan salah satu teknik dasar softbol.', true],
                ]
            ),
        ];
    }
}