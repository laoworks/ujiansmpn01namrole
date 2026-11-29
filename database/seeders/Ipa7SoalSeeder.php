<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - IPA Kelas VII.
 * Sumber : SOAL_SAS_IPA_KELAS_VII_2026_2027__2_.docx
 * Kunci  : KUNCI_JAWABAN_SAS_IPA_KELAS_VII_GANJIL__1_.docx (semua kunci sudah diperiksa dan cocok dengan isi soal)
 *
 * GAMBAR: soal pg 1, 2, 4, 11 dan BS 2 memakai gambar. Seeder hanya menyimpan keterangan teks
 * "[GAMBAR - unggah manual: ...]" di kolom stimulus; gambar diunggah manual lewat aplikasi, lalu
 * baris keterangan itu boleh dihapus dari stimulus.
 *
 * Jalankan: php artisan db:seed --class=Ipa7SoalSeeder
 */
class Ipa7SoalSeeder extends BaseSoalSeeder
{
    // sesuai mapel.nama di database
    private const MAPEL = "IPA";

    // users.username (role guru, aktif). Di dump: Hj. Dahlia Nurdin, S.Ag., M.Pd., Gr. (id 37).
    private const GURU  = '197507072009042002';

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
            $this->buatPg("Ilmu yang mempelajari benda-benda langit seperti planet, bintang, dan galaksi pada gambar di atas adalah ....", [
                "Geologi",
                "Astronomi",
                "Biologi",
                "Kimia",
            ], 'B', "[GAMBAR - unggah manual: ilustrasi tata surya (Matahari dan planet-planet pada orbitnya)]"),

            // 2
            $this->buatPg("Fungsi alat laboratorium pada gambar di atas adalah ....", [
                "Mengukur suhu benda",
                "Mengukur massa benda",
                "Mengukur panjang benda",
                "Menampung dan mencampur larutan",
            ], 'D', "[GAMBAR - unggah manual: tabung reaksi (tabung kaca berisi cairan berwarna biru)]"),

            // 3
            $this->buatPg("Variabel yang sengaja diubah oleh Ira adalah ....", [
                "Jumlah air",
                "Jumlah tanaman",
                "Pertumbuhan tanaman",
                "Jenis wadah tanaman",
            ], 'A', "Ira ingin mengetahui pengaruh jumlah air terhadap pertumbuhan kacang hijau. Ia menyiapkan tiga tanaman dengan jumlah air yang berbeda."),

            // 4
            $this->buatPg("Panjang pensil tersebut adalah ....", [
                "4 cm",
                "5 cm",
                "6 cm",
                "7 cm",
            ], 'A', "[GAMBAR - unggah manual: sebuah pensil diletakkan pada mistar]\n\nSebuah pensil diletakkan pada mistar. Ujung kiri pensil berada pada angka 2 cm dan ujung kanannya pada angka 6 cm."),

            // 5
            $this->buatPg("Bagian laporan yang berisi hasil pengamatan dan data yang diperoleh selama percobaan disebut ....", [
                "Judul",
                "Tujuan",
                "Kesimpulan",
                "Hasil dan Pembahasan",
            ], 'D', "Setelah melakukan percobaan, seorang siswa mencatat hasil pengamatan dalam tabel dan kemudian membuat laporan."),

            // 6
            $this->buatPg("Pernyataan yang merupakan sifat zat padat adalah ....", [
                "1), 2), dan 3)",
                "1), 2), dan 4)",
                "1) dan 4)",
                "2) dan 4)",
            ], 'A', "Perhatikan pernyataan berikut!\n1) Memiliki bentuk tetap.\n2) Memiliki volume tetap.\n3) Partikel-partikelnya tersusun sangat rapat.\n4) Partikel dapat bergerak bebas meninggalkan kelompoknya."),

            // 7
            $this->buatPg("Berdasarkan peristiwa tersebut, air yang terdapat pada bagian luar gelas berasal dari ....", [
                "Es yang berubah menjadi gas",
                "Air yang menembus dinding gelas",
                "Air di dalam gelas yang merembes keluar",
                "Uap air di udara yang mengalami pengembunan",
            ], 'D', "Pada siang hari, Rina meletakkan sebuah gelas berisi air dingin di atas meja. Beberapa menit kemudian, Rina mengamati adanya titik-titik air pada permukaan luar gelas. Padahal, gelas tersebut tidak bocor dan air di dalamnya tidak tumpah."),

            // 8
            $this->buatPg("Benda yang mengalami perubahan kimia adalah ....", [
                "Es batu dan gula",
                "Kertas dan besi",
                "Es batu dan kertas",
                "Gula dan besi",
            ], 'B', "Perhatikan tabel hasil pengamatan berikut!\n\nBENDA | PERISTIWA YANG TERJADI\nEs batu | Menjadi air\nKertas | Dibakar menjadi abu\nBesi | Mengalami perkaratan\nGula | Larut dalam air"),

            // 9
            $this->buatPg("Sebuah benda memiliki massa 200 gram dan volume 50 cm³. Kerapatan benda tersebut adalah ....", [
                "5 gr/cm³",
                "4 gr/cm³",
                "3 gr/cm³",
                "2 gr/cm³",
            ], 'B'),

            // 10. Opsi C dan D di dokumen sumber identik; ditulis apa adanya.
            $this->buatPg("Pengertian suhu yang paling tepat adalah ....", [
                "Jumlah energi yang dimiliki oleh suatu benda",
                "Ukuran derajat panas atau dinginnya suatu benda",
                "Kemampuan benda untuk menghasilkan panas",
                "Kemampuan benda untuk menghasilkan panas",
            ], 'B', "Suhu merupakan salah satu besaran dalam IPA."),

            // 11
            $this->buatPg("Pada gambar di atas, jika suhu air yang terukur pada termometer Celcius adalah 30°C, suhu yang ditunjukkan pada termometer Fahrenheit adalah ....", [
                "54°F",
                "68°F",
                "86°F",
                "100°F",
            ], 'C', "[GAMBAR - unggah manual: dua termometer berdampingan. Termometer Celcius (0°C titik beku sampai 100°C titik didih) menunjukkan suhu air 30°C; termometer Fahrenheit (32°F titik beku sampai 212°F titik didih) menunjukkan suhu air yang sama dengan nilai \"... °F\" yang ditanyakan]\n\nPerhatikan gambar pengukuran suhu air berikut!"),

            // 12
            $this->buatPg("Berapakah kalor yang diperlukan untuk menaikkan suhu air tersebut?", [
                "21.000 J",
                "42.000 J",
                "84.000 J",
                "168.000 J",
            ], 'C', "Ibu memanaskan 2 kg air dari suhu 25°C menjadi 35°C. Jika kalor jenis air adalah 4.200 J/kg°C."),

            // 13
            $this->buatPg("Peristiwa tersebut menunjukkan bahwa ....", [
                "Air mengalami pemuaian karena menerima kalor",
                "Air mengalami penyusutan karena menerima kalor",
                "Massa air bertambah akibat pemanasan",
                "Air berubah menjadi zat padat",
            ], 'A', "Ketika sebuah botol berisi air berwarna dipanaskan, permukaan air dalam pipa kecil yang terpasang pada botol mengalami kenaikan."),

            // 14
            $this->buatPg("Total panjang lintasan yang ditempuh Azizah adalah ....", [
                "550 m",
                "600 m",
                "650 m",
                "700 m",
            ], 'C', "Azizah melakukan olahraga lari pagi di taman. Ia berlari sejauh 250 meter pada putaran pertama dan 250 meter pada putaran kedua. Setelah itu, Azizah berlari lagi sejauh 150 meter."),

            // 15
            $this->buatPg("Berikut ini yang merupakan contoh gerak lurus beraturan dalam kehidupan sehari-hari adalah ....", [
                "Sepeda direm hingga berhenti",
                "Buah kelapa jatuh dari pohon",
                "Bola menggelinding kemudian berhenti",
                "Mobil bergerak pada jalan lurus dengan kelajuan tetap",
            ], 'D'),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 15+1) -> AC
            $this->buatKompleks("Berdasarkan stimulus tersebut, pilihlah dua pernyataan yang benar!", [
                "Satuan SI untuk besaran panjang adalah meter (m)",
                "Satuan SI untuk besaran massa adalah gram (gr)",
                "Satuan SI untuk besaran waktu adalah sekon (s)",
                "Satuan SI untuk besaran suhu adalah derajat Celsius (°C)",
            ], 'AC', "Dalam sebuah praktikum, peserta didik melakukan pengukuran panjang, massa, waktu, dan suhu. Guru menjelaskan bahwa hasil pengukuran harus menggunakan satuan standar agar dapat dipahami dan dibandingkan oleh orang lain. Satuan standar tersebut dikenal sebagai Satuan Internasional (SI)."),

            // K2 (soal 15+2) -> AB
            $this->buatKompleks("Berdasarkan stimulus tersebut, pilihlah dua pernyataan yang benar tentang perubahan wujud zat.", [
                "Air pada pakaian mengalami proses menguap",
                "Air menerima kalor ketika mengalami penguapan",
                "Pakaian menjadi kering karena air berubah menjadi es",
                "Menguap merupakan perubahan wujud dari gas menjadi cair",
            ], 'AB', "Pakaian basah yang dijemur di bawah sinar Matahari lama-kelamaan menjadi kering. Air yang terdapat pada pakaian berubah menjadi uap air karena menerima kalor dari lingkungan. Peristiwa serupa juga terjadi ketika air dipanaskan hingga mendidih."),

            // K3 (soal 15+3) -> BD
            $this->buatKompleks("Berdasarkan peristiwa pada stimulus di atas, pilihlah dua pernyataan yang benar!", [
                "Gagang ceret aluminium menjadi panas karena partikel-partikel logam berpindah dari bawah ke atas secara konveksi.",
                "Air di dalam ceret yang bergolak naik dan turun saat dipanaskan menunjukkan perpindahan kalor secara konveksi.",
                "Panas api unggun merambat melalui udara di sekitar perkemahan secara konduksi hingga mengenai tubuh Celo.",
                "Tubuh Celo terasa hangat di sekitar api unggun karena kalor berpindah secara radiasi tanpa zat perantara.",
            ], 'BD', "Saat berkemah di pegunungan pada malam hari, Celo dan teman-temannya menyalakan api unggun untuk menghangatkan tubuh. Meskipun tidak menyentuh api secara langsung, tubuh mereka terasa hangat saat duduk di sekitar api unggun. Di saat yang sama, Celo memanaskan air menggunakan ceret aluminium di atas bara api. Tidak lama kemudian, gagang ceret yang tidak dilapisi plastik terasa panas saat dipegang, sementara air di dalam ceret tampak bergolak naik dan turun hingga mendidih."),

            // K4 (soal 15+4) -> BD
            $this->buatKompleks("Berdasarkan kedua peristiwa tersebut, pilihlah 2 jawaban yang benar tentang Gerak Lurus Berubah Beraturan (GLBB)!", [
                "Bola yang dilempar ke atas mengalami GLBB dipercepat karena kecepatannya berkurang",
                "Bola yang dilempar ke atas mengalami GLBB diperlambat karena kecepatannya berkurang",
                "Buah mangga yang jatuh mengalami GLBB diperlambat karena pengaruh gravitasi",
                "Buah mangga yang jatuh mengalami GLBB dipercepat karena kecepatannya bertambah",
            ], 'BD', "Dalam kehidupan sehari-hari, kita dapat mengamati berbagai peristiwa gerak benda yang dipengaruhi oleh gaya gravitasi. Perhatikan dua peristiwa berikut!\n1) Sebuah buah mangga terlepas dari tangkainya dan jatuh ke tanah. Selama jatuh, kecepatan buah semakin bertambah akibat pengaruh gaya gravitasi.\n2) Sebuah bola dilempar vertikal ke atas. Ketika bergerak naik, kecepatan bola semakin berkurang hingga sesaat berhenti di titik tertinggi, kemudian bola bergerak turun kembali."),

            // K5 (soal 15+5) -> BC
            $this->buatKompleks("Berdasarkan data hasil pengamatan pada tabel tersebut, pilihlah 2 jawaban yang benar mengenai kelajuan kedua mobil.", [
                "Mobil B memiliki kelajuan lebih besar daripada mobil A",
                "Kelajuan mobil A adalah 5 m/s",
                "Kelajuan mobil A dan B sama",
                "Kelajuan mobil B adalah 10 m/s",
            ], 'BC', "Perhatikan tabel hasil pengamatan perjalanan dua kendaraan berikut!\n\nKENDARAAN | JARAK | WAKTU\nMobil A | 100 m | 20 s\nMobil B | 150 m | 30 s"),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3)
        // Di file kunci nomor "2" tertulis dua kali; baris ke-3 (S, B, B) cocok dengan soal 3 (udara memuai).
        return [
            // BS1 -> BSB
            $this->buatBs(
                "Kelas VIIE melakukan praktikum, kelompok Astri mengukur panjang meja, massa buku, dan waktu yang diperlukan untuk menyelesaikan percobaan. Selain itu, mereka menghitung luas permukaan meja berdasarkan hasil pengukuran panjang dan lebarnya.",
                [
                    "Panjang dan massa termasuk besaran pokok",
                    "Luas permukaan meja termasuk besaran pokok",
                    "Waktu merupakan salah satu besaran pokok",
                ],
                'BSB'
            ),

            // BS2 -> BBS
            $this->buatBs(
                "[GAMBAR - unggah manual: tiga benda dan wujudnya: es batu (padat), air putih (cair), dan udara di dalam balon (gas)]\n\nIbu menyiapkan tiga benda, yaitu es batu, air putih, dan udara di dalam balon. Es batu memiliki bentuk yang tetap meskipun dipindahkan ke wadah lain. Air putih akan mengikuti bentuk wadah yang ditempatinya, sedangkan udara dapat mengisi seluruh ruang di dalam balon. Perbedaan sifat ketiga zat tersebut berkaitan dengan susunan, jarak, dan gerak partikel penyusunnya.",
                [
                    "Partikel es batu tersusun rapat dan teratur sehingga memiliki bentuk tetap",
                    "Partikel air putih dapat bergerak dan bergeser sehingga bentuknya mengikuti wadah",
                    "Partikel udara di dalam balon tersusun rapat dan teratur sehingga memiliki bentuk tetap",
                ],
                'BBS'
            ),

            // BS3 -> SBB
            $this->buatBs(
                "Pada siang hari, sebuah botol berisi udara ditutup dengan balon pada bagian mulutnya. Ketika botol dimasukkan ke dalam wadah berisi air panas, balon perlahan mengembang. Sebaliknya, ketika botol dimasukkan ke dalam air dingin, balon mengempis.",
                [
                    "Udara tidak mengalami perubahan volume meskipun suhunya berubah",
                    "Udara mengalami penyusutan ketika didinginkan",
                    "Udara di dalam botol memuai ketika dipanaskan",
                ],
                'SBB'
            ),

            // BS4 -> BBS. TEBAKAN: di sumber "Andi membandingkan" padahal tokohnya Rian; disamakan menjadi Rian.
            $this->buatBs(
                "Rian melakukan pengamatan terhadap suhu air pada dua gelas yang berbeda menggunakan termometer. Hasil pengukuran menunjukkan bahwa air dalam gelas A memiliki suhu 20°C, sedangkan air dalam gelas B memiliki suhu 50°C. Berdasarkan hasil pengukuran tersebut, Rian membandingkan suhu air pada kedua gelas dan menghitung selisih suhunya.",
                [
                    "Suhu air dalam gelas B lebih tinggi daripada gelas A",
                    "Perbedaan suhu kedua gelas adalah 30°C",
                    "Suhu air dalam gelas A lebih tinggi daripada gelas B",
                ],
                'BBS'
            ),

            // BS5 -> BSB. TEBAKAN: di sumber "Putri berjalan..." padahal pernyataan membahas Andi; disamakan menjadi Andi.
            $this->buatBs(
                "Andi berjalan dari rumah menuju sekolah yang berjarak 500 meter. Selama perjalanan, kedudukan Andi terus berubah jika dibandingkan dengan rumahnya sebagai titik acuan. Ketika Andi semakin dekat dengan sekolah, jaraknya terhadap rumah semakin jauh.",
                [
                    "Andi dikatakan bergerak karena kedudukannya berubah terhadap rumah",
                    "Andi dikatakan diam karena posisinya berubah selama perjalanan",
                    "Rumah dapat dijadikan sebagai titik acuan untuk menentukan gerak Andi",
                ],
                'BSB'
            ),

        ];
    }

    /* ---------- Helper (menghasilkan format yang dibaca BaseSoalSeeder::simpan) ---------- */

    /** Pilihan ganda: 4 opsi (A-D), tepat 1 kunci, poin 1. */
    private function buatPg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        return $this->buatSoal('pg', $stimulus, $pertanyaan, 1, $this->buatOpsi($opsi, [strtoupper($kunci)], [4]));
    }

    /** PG kompleks: 4-5 opsi, minimal 2 kunci (mis. 'AB'), poin 2. */
    private function buatKompleks(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        $daftar = str_split(strtoupper($kunci));
        if (count($daftar) < 2) {
            throw new \InvalidArgumentException("PG kompleks minimal 2 kunci: {$pertanyaan}");
        }

        return $this->buatSoal('pg_kompleks', $stimulus, $pertanyaan, 2, $this->buatOpsi($opsi, $daftar, [4, 5]));
    }

    /** Benar/Salah: $kunci 'BSB' = P1 Benar, P2 Salah, P3 Benar. Poin 3. */
    private function buatBs(string $stimulus, array $pernyataan, string $kunci): array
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

        return $this->buatSoal('benar_salah', $stimulus, 'Tentukan Benar atau Salah untuk setiap pernyataan.', 3, $opsi);
    }

    /**
     * Format yang dibaca BaseSoalSeeder: 'opsi' berindeks kode (A, B, ... / P1, P2, P3)
     * dan 'kunci' berisi daftar kode yang benar.
     */
    private function buatSoal(string $tipe, ?string $stimulus, string $pertanyaan, int $poin, array $opsi): array
    {
        $opsiPerKode = [];
        $kunci = [];
        foreach ($opsi as [$kode, $teks, $benar]) {
            $opsiPerKode[$kode] = $teks;
            if ($benar) {
                $kunci[] = $kode;
            }
        }

        return [
            'tipe'       => $tipe,
            'stimulus'   => $stimulus,
            'gambar'     => null, // gambar diunggah manual lewat aplikasi
            'pertanyaan' => $pertanyaan,
            'poin'       => $poin,
            'opsi'       => $opsiPerKode,
            'kunci'      => $kunci,
        ];
    }

    /** @return array<int, array{0:string,1:string,2:bool}> */
    private function buatOpsi(array $teks, array $kunci, array $jumlahBoleh): array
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