<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Matematika | Kelas VIII | SMP Negeri 01 Namrole
 *
 * Komposisi: 15 PG, 5 PG kompleks, 5 benar/salah (kunci diambil dari file
 * KUNCI_JAWABAN_MTK_KELAS_8.docx).
 *
 * Guru  : NIP 198405022011012018
 *
 * GAMBAR: ada 3 soal yang membutuhkan gambar. Gambar TIDAK dimasukkan oleh seeder
 * ini (kolom `gambar` dibiarkan null), nanti diunggah manual. Soal-soalnya ditandai
 * dengan komentar "GAMBAR" di kode dan dicetak di akhir proses seeding:
 *   - PG no. 4         : pola lingkaran (gambar pola ke-1, ke-2, dst.)
 *   - PG kompleks no. 1: susunan ubin persegi
 *   - Benar/Salah no. 4: grafik fungsi y = 2x + 1
 *
 * File ini berdiri sendiri. Cukup jalankan: php artisan db:seed --class=MtkVIIISoalSeeder
 */
class MtkVIIISoalSeeder extends Seeder
{
    /** Guru: NIP 198405022011012018. */
    private const USERNAME_GURU = '198405022011012018';

    public function run(): void
    {
        $this->simpan('Matematika', array_merge(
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
     * Soal yang punya penanda 'butuh_gambar' dicatat dan ditampilkan di akhir.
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
        $perluGambar = [];

        DB::transaction(function () use ($mapel, $guru, $daftarSoal, &$baru, &$perluGambar) {
            foreach ($daftarSoal as $s) {
                $ada = DB::table('soal')
                    ->where('mapel_id', $mapel->id)
                    ->where('guru_id', $guru->id)
                    ->where('pertanyaan', $s['pertanyaan'])
                    ->where('stimulus', $s['stimulus'] ?? null)
                    ->first();

                if ($ada) {
                    $soalId = $ada->id;
                } else {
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

                if (! empty($s['butuh_gambar']) && empty($ada?->gambar)) {
                    $perluGambar[] = [$soalId, $s['butuh_gambar']];
                }
            }
        });

        $this->command->info("Soal {$namaMapel}: {$baru} soal baru disimpan dari " . count($daftarSoal) . " soal.");

        if ($perluGambar) {
            $this->command->warn('Soal berikut MASIH PERLU GAMBAR (unggah manual):');
            foreach ($perluGambar as [$id, $ket]) {
                $this->command->warn("  - soal id {$id}: {$ket}");
            }
        }
    }

    /** PG: 4 opsi (A-D), $kunci = huruf jawaban benar. */
    private function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null, ?string $butuhGambar = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $kode = chr(65 + $i); // A, B, C, D
            $hasil[] = [$kode, $teks, $kode === $kunci];
        }

        return [
            'tipe'         => 'pg',
            'stimulus'     => $stimulus,
            'pertanyaan'   => $pertanyaan,
            'opsi'         => $hasil,
            'butuh_gambar' => $butuhGambar,
        ];
    }

    /** PG kompleks: $kunci = array huruf jawaban benar, mis. ['A', 'C']. */
    private function kompleks(string $stimulus, string $pertanyaan, array $opsi, array $kunci, ?string $butuhGambar = null): array
    {
        $hasil = [];
        foreach (array_values($opsi) as $i => $teks) {
            $kode = chr(65 + $i);
            $hasil[] = [$kode, $teks, in_array($kode, $kunci, true)];
        }

        return [
            'tipe'         => 'pg_kompleks',
            'poin'         => 2,
            'stimulus'     => $stimulus,
            'pertanyaan'   => $pertanyaan,
            'opsi'         => $hasil,
            'butuh_gambar' => $butuhGambar,
        ];
    }

    /** Benar/Salah: $pernyataan = [[teks, true|false], ...]. Kode opsi P1, P2, P3. */
    private function bs(string $stimulus, array $pernyataan, ?string $butuhGambar = null): array
    {
        $hasil = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $hasil[] = ['P' . ($i + 1), $teks, $benar];
        }

        return [
            'tipe'         => 'benar_salah',
            'poin'         => 3,
            'gambar'       => null, // gambar diunggah manual
            'stimulus'     => $stimulus,
            'pertanyaan'   => 'Tentukan Benar atau Salah untuk setiap pernyataan.',
            'opsi'         => $hasil,
            'butuh_gambar' => $butuhGambar,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* A. Pilihan Ganda (15 soal)                                         */
    /* ------------------------------------------------------------------ */

    private function soalPg(): array
    {
        return [
            // 1 (D)
            $this->pg('Dua suku berikutnya dari barisan bilangan 50, 43, 36, 29, .... adalah ....',
                ['10 dan 13', '12 dan 15', '21 dan 13', '22 dan 15'], 'D'),
            // 2 (B)
            $this->pg('Dua suku berikutnya dari barisan bilangan 256, 128, 64, 32, .... adalah ....',
                ['14 dan 6', '16 dan 8', '20 dan 10', '22 dan 15'], 'B'),
            // 3 (C)
            $this->pg('Diketahui sebuah barisan bilangan : 3, 5, 7, 9, 11. Suku ke-20 (U₂₀) dari barisan bilangan tersebut adalah ....',
                ['15', '30', '41', '42'], 'C'),
            // 4 (D)  >>> GAMBAR: pola lingkaran, dimasukkan manual <<<
            $this->pg('Banyaknya lingkaran pada pola ke-20 adalah ....',
                ['170', '250', '320', '420'], 'D',
                'Perhatikan gambar berikut!',
                'PG no. 4: gambar pola lingkaran (pola ke-1, ke-2, ke-3, ...)'),
            // 5 (A)
            $this->pg('Tinggi tumpukan kursi pertama adalah 107 cm, tumpukan kedua 113 cm dan tumpukan ketiga 119 cm. Tinggi tumpukan 10 kursi (U₁₀) adalah ....',
                ['161', '132', '125', '120'], 'A'),
            // 6 (A)
            $this->pg('Pada tumpukan air minum kemasan cup, banyak tumpukan paling atas ada 4 cup, tepat di bawahnya ada 7 cup, dan seterusnya selalu bertambah 3 cup dari tumpukan di atasnya. Jika ada 16 tumpukan (dari atas sampai bawah), banyak cup pada tumpukan paling bawah adalah ....',
                ['49', '52', '45', '36'], 'A'),
            // 7 (B)
            $this->pg('Bentuk sederhana dari 2³ × 2⁴ adalah ....',
                ['2⁶', '2⁷', '2⁸', '2⁹'], 'B'),
            // 8 (B)
            $this->pg('Hasil dari 5⁶ ÷ 5⁴ adalah ....',
                ['16', '25', '36', '49'], 'B'),
            // 9 (A)
            $this->pg('Hasil dari 3⁵ × 3³ ÷ 3⁴ adalah ....',
                ['81', '84', '91', '96'], 'A'),
            // 10 (A)
            $this->pg('Hasil dari 27^(2/3) + 16^(3/2) adalah ....',
                ['73', '74', '82', '83'], 'A'),
            // 11 (A)
            $this->pg('Seorang peneliti mengamati sejenis bakteri di laboratorium. Bakteri tersebut membelah diri menjadi 2 bagian setiap 1 jam. Jika pada awal pengamatan terdapat 8 bakteri, jumlah bakteri setelah 5 jam adalah ....',
                ['256 bakteri', '266 bakteri', '321 bakteri', '324 bakteri'], 'A'),
            // 12 (B)  catatan: opsi ditulis apa adanya dari docx (lihat catatan di ringkasan)
            $this->pg('Sebuah server pusat mengirimkan data sebesar 3¹⁰ (KB) ke sebuah sekolah. Data tersebut harus dibagi rata ke 27 komputer milik siswa yang sedang ujian. Besar data (dalam KB) yang diterima oleh masing-masing komputer siswa adalah ....',
                ['26 KB', '27 KB', '28 KB', '29 KB'], 'B'),
            // 13 (C)
            $this->pg('Hasil dari √15 × √3 adalah ....',
                ['5√3', '5√2', '3√5', '3√3'], 'C'),
            // 14 (D)
            $this->pg('Hasil dari 3√2 × √27 ÷ √3 adalah ....',
                ['8√3', '8√2', '9√3', '9√2'], 'D'),
            // 15 (D)
            $this->pg('Bentuk sederhana dari 3/(2√2 + 3) adalah ....',
                ['6√2 - 9', '6√2 + 9', '-6√2 - 9', '-6√2 + 9'], 'D'),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* B. Pilihan Ganda Kompleks (5 soal)                                 */
    /* ------------------------------------------------------------------ */

    private function soalPgKompleks(): array
    {
        return [
            // 16 (A, B)  >>> GAMBAR: susunan ubin persegi, dimasukkan manual <<<
            $this->kompleks(
                'Pak Selun meminta siswa menyusun ubin berbentuk persegi. Susunan pertama terdiri atas 1 ubin, susunan kedua 4 ubin, susunan ketiga 9 ubin, dan susunan keempat 16 ubin.',
                'Berdasarkan stimulus tersebut, dua pernyataan yang benar adalah ....',
                ['Pola bilangan tersebut adalah 1, 4, 9, 16, 25.', 'Rumus suku ke-n adalah Un = n².', 'Suku ke-6 adalah 30.', 'Suku ke-5 adalah 20.'],
                ['A', 'B'],
                'PG kompleks no. 1: gambar susunan ubin persegi (1, 4, 9, 16)'
            ),
            // 17 (A, C)
            $this->kompleks(
                "Safira sedang mengerjakan latihan matematika tentang sifat perkalian bilangan berpangkat. Ia menemukan beberapa bentuk operasi berikut.\n● 2³ × 2⁴\n● 3² × 3³\n● 5² × 5⁴",
                'Berdasarkan sifat bilangan berpangkat, pernyataan yang benar adalah ....',
                ['2³ × 2⁴ = 2⁷ = 128', '3² × 3³ = 3⁵ = 246', '5² × 5⁴ = 5⁶ = 15.625', '2³ × 2⁴ = 2¹²'],
                ['A', 'C']
            ),
            // 18 (B, C)
            $this->kompleks(
                'Rizky sedang mempelajari bilangan berpangkat nol dan negatif. Ia menemukan beberapa bentuk bilangan berikut: 2⁰, 3⁻², 5⁻¹, 4².',
                'Berdasarkan sifat bilangan berpangkat, pernyataan yang benar adalah ....',
                ['2⁰ = 2', '3⁻² = 1/9', '5⁻¹ = 1/5', '4² = 8'],
                ['B', 'C']
            ),
            // 19 (B, C)
            $this->kompleks(
                "Diketahui dua himpunan: A = {1, 2, 3, 4}, B = {2, 4, 6, 8}.\nRelasi dari himpunan A ke himpunan B adalah \"setengah dari\".",
                'Pernyataan yang benar adalah ....',
                ['Banyak pasangan berurutan relasi tersebut adalah 3.', 'Anggota himpunan A merupakan daerah asal (domain).', 'Anggota himpunan B merupakan daerah hasil (range).', 'Pasangan (2, 6) termasuk dalam relasi tersebut.'],
                ['B', 'C']
            ),
            // 20 (A, D)
            $this->kompleks(
                "Diketahui fungsi: f(x) = 3x + 2.\nNadira diminta menentukan nilai fungsi untuk beberapa anggota domain, yaitu 1, 2, 3, dan 4.",
                'Pernyataan yang benar adalah ....',
                ['f(1) = 5', 'f(2) = 7', 'f(3) = 10', 'f(4) = 14'],
                ['A', 'D']
            ),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* C. Benar / Salah (5 soal)                                          */
    /* ------------------------------------------------------------------ */

    private function soalBenarSalah(): array
    {
        return [
            // 21 : B, S, B
            $this->bs(
                'Dalam pelajaran Matematika, siswa diminta menghitung hasil perkalian bilangan bentuk akar. Guru memberikan beberapa contoh perhitungan untuk melatih ketelitian siswa dalam menyelesaikan operasi bilangan bentuk akar. Berdasarkan stimulus di atas, tentukan benar atau salah pernyataan berikut!',
                [
                    ['√5 × √20 = 10', true],
                    ['√72 × √2 = 8', false],
                    ['2√3 × 3√3 = 18', true],
                ]
            ),
            // 22 : B, B, S
            $this->bs(
                "Alam semesta memiliki benda-benda yang ukurannya sangat besar dan jaraknya sangat jauh. Untuk mempermudah penulisan bilangan yang sangat besar, para ilmuwan menggunakan notasi ilmiah.\nPerhatikan informasi berikut!\n● Jarak Bumi ke Matahari sekitar 150.000.000 km.\n● Jarak Bumi ke Bulan sekitar 384.000 km.\n● Jumlah penduduk suatu negara sekitar 275.000.000 jiwa.",
                [
                    ['Bilangan 150.000.000 dapat ditulis menjadi 1,5 × 10⁸', true],
                    ['Notasi ilmiah dari 72.000 adalah 7,2 × 10⁴', true],
                    ['Bilangan 275.000.000 dapat ditulis menjadi 2,75 × 10⁷', false],
                ]
            ),
            // 23 : S, B, B
            $this->bs(
                "Diketahui fungsi dari himpunan A ke himpunan B yang dinyatakan dalam pasangan berurutan sebagai berikut: {(1,3), (2,5), (3,7), (4,9)}.\nPasangan berurutan tersebut menunjukkan hubungan antara bilangan x dan bilangan y dengan aturan: y = 2x + 1.",
                [
                    ['Nilai f(3) adalah 8.', false],
                    ['Range fungsi tersebut adalah 9.', true],
                    ['Pasangan berurutan (1, 3) menunjukkan bahwa f(1) = 3.', true],
                ]
            ),
            // 24 : S, B, B  >>> GAMBAR: grafik y = 2x + 1, dimasukkan manual <<<
            $this->bs(
                "Perhatikan fungsi berikut: y = 2x + 1.\nBerdasarkan fungsi tersebut, diperoleh beberapa pasangan koordinat: (0,1), (1,3), (2,5), (3,7).\nGrafik tersebut merupakan garis lurus yang menunjukkan hubungan antara nilai x dan nilai y.",
                [
                    ['Jika x = 2, maka nilai y adalah 6.', false],
                    ['Grafik fungsi tersebut memotong sumbu Y di titik (0, 1).', true],
                    ['Grafik fungsi tersebut berbentuk garis lurus.', true],
                ],
                'Benar/Salah no. 4: gambar grafik fungsi y = 2x + 1'
            ),
            // 25 : B, S, B
            $this->bs(
                "Sejumlah pengemudi ojek lintas Namrole menuntut kenaikan tarif jasa transportasi dengan mengajukan usulan tarif terbaru melalui Dinas Perhubungan Namrole. Salah satu pengemudi ojek mengemukakan bahwa posisi tarif Rp10.000 batas atas dan Rp5000 batas bawah yang telah menjadi kajian dua tahun lalu dinilai tidak lagi relevan dengan tahun saat ini.\nPara pengemudi ojek Namrole mengusulkan ditetapkan angka Rp10.000 per km sebagai batas atas, sementara itu akan diatur untuk jarak 3 km ke bawah, maka penumpang akan diwajibkan langsung membayar biaya Rp15.000 dengan asumsi 3 km dikali Rp10.000. Sedangkan untuk tarif di atas 3 km, ditetapkan penambahan Rp10.000 per km.",
                [
                    ['Besar tarif ojek yang harus dibayarkan penumpang merupakan fungsi dari jarak.', true],
                    ['Jika jarak tempuh ojek 2 km, besar tarif yang diusulkan adalah Rp3000 karena usulan tarif Rp10.000 per km.', false],
                    ['Jika jarak tempuh ojek 4 km, besar tarif yang diusulkan adalah Rp25000 karena usulan tarif Rp10.000 per km dan jarak lebih dari 3 km.', true],
                ]
            ),
        ];
    }
}