<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Informatika | Kelas VIII | SMP Negeri 01 Namrole
 *
 * Komposisi: 20 PG, 5 PG kompleks, 5 benar/salah (kunci diambil dari file
 * KUNCI_JAWABAN_SUMATIF_AKHIR_SEMESTER_GANJIL__3_.docx).
 *
 * Guru  : NIP 199003232025211153
 *
 * GAMBAR: tidak ada soal yang membutuhkan gambar.
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=InformatikaVIIISoalSeeder
 */
class InformatikaVIIISoalSeeder extends Seeder
{
    /** Guru: NIP 199003232025211153. */
    private const USERNAME_GURU = '199003232025211153';

    public function run(): void
    {
        // Nama mapel di tabel `mapel` diasumsikan "Informatika". Sesuaikan jika berbeda.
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
            // 1 (A)
            $this->pg('Memecah masalah besar menjadi beberapa bagian kecil disebut ....',
                ['Dekomposisi', 'Abstraksi', 'Pengenalan pola', 'Simulasi'], 'A'),
            // 2 (B)
            $this->pg('Langkah logis dan berurutan untuk menyelesaikan masalah disebut ....',
                ['Data', 'Algoritma', 'Perangkat lunak', 'Jaringan'], 'B'),
            // 3 (C)
            $this->pg('Memilih informasi penting dan mengabaikan rincian yang tidak diperlukan merupakan ....',
                ['Pengulangan', 'Dekomposisi', 'Abstraksi', 'Pengurutan'], 'C'),
            // 4 (A)
            $this->pg('Mengenali kesamaan atau keteraturan dari beberapa masalah disebut ....',
                ['Pengenalan pola', 'Enkripsi', 'Instalasi', 'Pencadangan'], 'A'),
            // 5 (A)
            $this->pg('Contoh konten digital adalah ....',
                ['Poster digital', 'Papan tulis biasa', 'Buku tulis kosong', 'Meja kelas'], 'A'),
            // 6 (A)
            $this->pg('Aplikasi untuk membuat presentasi adalah ....',
                ['Microsoft PowerPoint', 'File Explorer', 'Device Manager', 'Kalkulator'], 'A'),
            // 7 (B)
            $this->pg('Penggunaan gambar internet secara bertanggung jawab dilakukan dengan ....',
                ['Menghapus nama pembuat', 'Memeriksa izin dan mencantumkan sumber', 'Mengaku sebagai pembuat', 'Menyebarkan tanpa memeriksa'], 'B'),
            // 8 (C)
            $this->pg('Poster yang baik sebaiknya memiliki ....',
                ['Tulisan tidak beraturan', 'Tulisan sangat kecil', 'Pesan jelas dan sesuai gambar', 'Warna sebanyak mungkin'], 'C'),
            // 9 (B)
            $this->pg('Perangkat yang menampilkan hasil pengolahan secara visual adalah ....',
                ['Keyboard', 'Monitor', 'Mouse', 'Mikrofon'], 'B'),
            // 10 (A)
            $this->pg('Komponen yang mengolah instruksi komputer adalah ....',
                ['Prosesor', 'Speaker', 'Printer', 'Flashdisk'], 'A'),
            // 11 (B)
            $this->pg('Perangkat untuk memasukkan huruf dan angka adalah ....',
                ['Monitor', 'Keyboard', 'Proyektor', 'Speaker'], 'B'),
            // 12 (A)
            $this->pg('RAM berfungsi untuk ....',
                ['Menyimpan data sementara saat program berjalan', 'Mencetak dokumen', 'Menampilkan gambar', 'Menyimpan data permanen'], 'A'),
            // 13 (A)
            $this->pg('Perangkat penyimpanan berbasis memori flash adalah ....',
                ['SSD', 'Monitor', 'Keyboard', 'Proyektor'], 'A'),
            // 14 (A)
            $this->pg('Perangkat lunak yang mengatur kerja komputer disebut ....',
                ['Sistem operasi', 'Pengolah kata', 'Pemutar video', 'Kalkulator'], 'A'),
            // 15 (B)
            $this->pg('Perangkat yang menghasilkan cetakan pada kertas adalah ....',
                ['Scanner', 'Printer', 'Mouse', 'Webcam'], 'B'),
            // 16 (A)
            $this->pg('Data yang disusun dalam baris dan kolom disebut ....',
                ['Tabel', 'Animasi', 'Audio', 'Folder'], 'A'),
            // 17 (A)
            $this->pg('Sebelum data survei dianalisis, kita perlu ....',
                ['Memeriksa data kosong dan ganda', 'Mengubah hasil sesuai keinginan', 'Menghapus semua data', 'Menyimpulkan tanpa membaca data'], 'A'),
            // 18 (A)
            $this->pg('Grafik berguna untuk ....',
                ['Melihat perbandingan atau kecenderungan data', 'Mengganti data asli', 'Menyembunyikan hasil survei', 'Membuat kata sandi'], 'A'),
            // 19 (C)
            $this->pg('Kata sandi yang baik seharusnya ....',
                ['Mudah ditebak', 'Tanggal lahir saja', 'Kuat dan tidak dibagikan', 'Sama untuk semua akun'], 'C'),
            // 20 (C)
            $this->pg('Jika pesan tak dikenal meminta kode OTP, tindakan tepat adalah ....',
                ['Mengirim kode', 'Membagikan kata sandi', 'Tidak memberikan kode dan memeriksa pesan', 'Meneruskan pesan ke semua teman'], 'C'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 21 (A, B)
            $this->kompleks(
                'Kelompok siswa membuat majalah digital. Pekerjaan dibagi menjadi penulisan, pencarian gambar, penyuntingan, dan publikasi. Mereka juga menyusun urutan kerja.',
                'Pilih dua pernyataan yang benar!',
                ['Membagi pekerjaan merupakan dekomposisi.', 'Menentukan urutan kerja merupakan penyusunan algoritma.', 'Semua anggota harus mengerjakan tugas yang sama.', 'Urutan kerja tidak berpengaruh terhadap penyelesaian tugas.'],
                ['A', 'B']
            ),
            // 22 (A, B)
            $this->kompleks(
                'Siswa membuat poster hemat energi. Mereka memilih judul, gambar, dan informasi utama. Gambar berasal dari situs yang mengizinkan penggunaan dengan mencantumkan sumber.',
                'Pilih dua pernyataan yang benar!',
                ['Memilih informasi utama merupakan abstraksi.', 'Mencantumkan sumber menghargai karya orang lain.', 'Poster harus dipenuhi tulisan kecil sebanyak mungkin.', 'Izin penggunaan gambar tidak perlu diperiksa.'],
                ['A', 'B']
            ),
            // 23 (A, B)
            $this->kompleks(
                'Komputer laboratorium memiliki prosesor, RAM, SSD, monitor, dan keyboard untuk mengolah dokumen.',
                'Pilih dua pernyataan yang benar!',
                ['Prosesor mengolah instruksi komputer.', 'RAM menyimpan data sementara saat komputer bekerja.', 'Monitor merupakan perangkat utama untuk memasukkan teks.', 'SSD berfungsi mencetak dokumen.'],
                ['A', 'B']
            ),
            // 24 (A, B)
            $this->kompleks(
                'Guru membagikan tugas kepada siswa. Sebelum mengerjakan, siswa diminta membaca petunjuk dan mengisi nama serta kelas pada lembar jawaban.',
                'Pilih dua pernyataan yang benar!',
                ['Membaca petunjuk membantu siswa memahami tugas.', 'Menulis nama dan kelas membantu mengenali pemilik lembar jawaban.', 'Siswa boleh menjawab tanpa membaca soal.', 'Siswa sebaiknya menulis nama orang lain pada lembar jawabannya.'],
                ['A', 'B']
            ),
            // 25 (A, B)
            $this->kompleks(
                'Riko menerima tautan dari orang tak dikenal yang meminta kata sandi dan OTP dengan alasan akun sekolah akan dinonaktifkan.',
                'Pilih dua pernyataan yang benar!',
                ['Riko tidak boleh memberikan kode OTP.', 'Riko perlu memeriksa pesan melalui kanal resmi sekolah.', 'Kata sandi aman dibagikan kepada pengirim.', 'Semua tautan dari orang tak dikenal harus dibuka.'],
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
            // 26 : B, B, S
            $this->bs(
                'Dalam kegiatan piket, siswa membagi tugas menyapu, menghapus papan tulis, dan merapikan meja. Mereka menyusun urutan kegiatan.',
                [
                    ['Membagi tugas merupakan dekomposisi.', true],
                    ['Menyusun urutan kegiatan merupakan bagian algoritma.', true],
                    ['Dekomposisi berarti menghapus semua langkah penyelesaian.', false],
                ]
            ),
            // 27 : B, B, S
            $this->bs(
                'Siswa membuat infografis digital tentang kebersihan sekolah dengan data penting, gambar sesuai, dan sumber informasi.',
                [
                    ['Infografis digital merupakan konten digital.', true],
                    ['Mencantumkan sumber merupakan tindakan bertanggung jawab.', true],
                    ['Semua karya internet boleh disalin tanpa memperhatikan hak cipta.', false],
                ]
            ),
            // 28 : B, B, S
            $this->bs(
                'Komputer memiliki prosesor, RAM, SSD, monitor, dan keyboard untuk mengetik serta menyimpan tugas.',
                [
                    ['Prosesor mengolah instruksi.', true],
                    ['RAM menyimpan data sementara saat komputer bekerja.', true],
                    ['Keyboard merupakan perangkat keluaran untuk menampilkan gambar.', false],
                ]
            ),
            // 29 : B, B, S
            $this->bs(
                'Sekolah mengumpulkan data pilihan ekstrakurikuler, mengelompokkan data, lalu menyajikannya dalam tabel.',
                [
                    ['Pengelompokan data membantu analisis.', true],
                    ['Tabel memudahkan perbandingan jumlah pilihan.', true],
                    ['Kesimpulan tidak perlu didasarkan pada data.', false],
                ]
            ),
            // 30 : B, B, S
            $this->bs(
                'Seorang siswa menerima pesan mencurigakan dari orang tak dikenal yang meminta kata sandi dan kode OTP.',
                [
                    ['Kata sandi dan OTP tidak boleh diberikan kepada orang lain.', true],
                    ['Tautan mencurigakan sebaiknya tidak dibuka sembarangan.', true],
                    ['Memberikan OTP kepada orang tak dikenal mengamankan akun.', false],
                ]
            ),
        ];
    }
}