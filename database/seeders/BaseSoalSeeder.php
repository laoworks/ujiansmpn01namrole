<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

/**
 * Basis seeder soal ujian.
 *
 * CATATAN: file ini hanya REFERENSI. Kalau proyek Anda sudah punya
 * BaseSoalSeeder, JANGAN timpa. Pakai versi Anda dan sesuaikan
 * tanda tangan helper pg(), kompleks(), bs() di seeder mapel.
 *
 * - Tidak membuat mapel/guru baru (gagal dengan pesan jelas bila tidak ada).
 * - Aman dijalankan berulang: duplikat dicek lewat mapel_id + pertanyaan + stimulus.
 * - Tidak bergantung pada cascade/transaksi (aman untuk MyISAM): semua soal
 *   divalidasi dulu sebelum ada yang ditulis, dan soal yang tertinggal tanpa
 *   opsi (mis. proses sebelumnya terputus) dilengkapi opsinya saat dijalankan ulang.
 */
abstract class BaseSoalSeeder extends Seeder
{
    // ---------------------------------------------------------------
    // Helper pembuat soal
    // ---------------------------------------------------------------

    /** Pilihan ganda: tepat 1 kunci, poin 1. */
    protected function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null, ?string $gambar = null): array
    {
        return [
            'tipe'       => 'pg',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => $pertanyaan,
            'poin'       => 1,
            'opsi'       => $opsi,
            'kunci'      => [$kunci],
        ];
    }

    /** PG kompleks: 2 atau lebih kunci, poin 2. */
    protected function kompleks(string $pertanyaan, array $opsi, array $kunci, ?string $stimulus = null, ?string $gambar = null): array
    {
        return [
            'tipe'       => 'pg_kompleks',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => $pertanyaan,
            'poin'       => 2,
            'opsi'       => $opsi,
            'kunci'      => $kunci,
        ];
    }

    /**
     * Benar/Salah: poin 3.
     * $pernyataan = [['teks', true|false], ...] -> kode P1, P2, P3, ...
     * true = pernyataan Benar.
     */
    protected function bs(string $stimulus, array $pernyataan, ?string $gambar = null): array
    {
        $opsi = [];
        $kunci = [];
        foreach (array_values($pernyataan) as $i => [$teks, $benar]) {
            $kode = 'P' . ($i + 1);
            $opsi[$kode] = $teks;
            if ($benar) {
                $kunci[] = $kode;
            }
        }

        return [
            'tipe'       => 'benar_salah',
            'stimulus'   => $stimulus,
            'gambar'     => $gambar,
            'pertanyaan' => 'Tentukan Benar atau Salah untuk setiap pernyataan.',
            'poin'       => 3,
            'opsi'       => $opsi,
            'kunci'      => $kunci,
        ];
    }

    /**
     * Salin gambar dari database/seeders/files/<$sumber> ke disk "public"
     * (storage/app/public/soal/<nama file>) dan kembalikan path untuk kolom `gambar`.
     * Butuh `php artisan storage:link` agar gambar terbaca dari web.
     */
    protected function gambar(string $sumber): ?string
    {
        $asal = database_path('seeders/files/' . $sumber);
        if (!File::exists($asal)) {
            $this->command?->warn("Gambar tidak ditemukan: {$asal} (soal disimpan tanpa gambar)");
            return null;
        }

        $tujuan = 'soal/' . basename($sumber);
        if (!Storage::disk('public')->exists($tujuan)) {
            Storage::disk('public')->put($tujuan, File::get($asal));
        }

        return $tujuan;
    }

    // ---------------------------------------------------------------
    // Penyimpanan
    // ---------------------------------------------------------------

    protected function simpan(string $namaMapel, array $daftarSoal, string $usernameGuru): void
    {
        $mapelId = DB::table('mapel')->where('nama', $namaMapel)->value('id');
        if (!$mapelId) {
            throw new RuntimeException("Mapel '{$namaMapel}' tidak ditemukan di tabel mapel. Seeder tidak membuat mapel baru.");
        }

        $guruId = DB::table('users')
            ->where('username', $usernameGuru)
            ->where('role', 'guru')
            ->where('is_active', true)
            ->value('id');
        if (!$guruId) {
            throw new RuntimeException("Guru aktif dengan username '{$usernameGuru}' tidak ditemukan. Seeder tidak membuat guru baru.");
        }

        // Validasi semua soal lebih dulu, sebelum ada yang ditulis.
        foreach ($daftarSoal as $no => $soal) {
            $this->validasi($soal, $no + 1);
        }

        $baru = $dilewati = $dilengkapi = $totalOpsi = 0;
        $now = now();

        foreach ($daftarSoal as $soal) {
            $existing = DB::table('soal')
                ->where('mapel_id', $mapelId)
                ->where('pertanyaan', $soal['pertanyaan'])
                ->where(fn ($q) => $soal['stimulus'] === null
                    ? $q->whereNull('stimulus')
                    : $q->where('stimulus', $soal['stimulus']))
                ->first();

            if ($existing) {
                // Soal sudah ada. Lengkapi opsi hanya kalau kosong (sisa proses yang terputus).
                if (DB::table('opsi_jawaban')->where('soal_id', $existing->id)->exists()) {
                    $dilewati++;
                    continue;
                }
                $soalId = $existing->id;
                $dilengkapi++;
            } else {
                $soalId = DB::table('soal')->insertGetId([
                    'mapel_id'   => $mapelId,
                    'guru_id'    => $guruId,
                    'tipe'       => $soal['tipe'],
                    'stimulus'   => $soal['stimulus'],
                    'gambar'     => $soal['gambar'],
                    'pertanyaan' => $soal['pertanyaan'],
                    'poin'       => $soal['poin'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $baru++;
            }

            foreach ($soal['opsi'] as $kode => $teks) {
                DB::table('opsi_jawaban')->insert([
                    'soal_id'    => $soalId,
                    'kode'       => (string) $kode,
                    'teks'       => $teks,
                    'is_benar'   => in_array((string) $kode, $soal['kunci'], true) ? 1 : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $totalOpsi++;
            }
        }

        $this->command?->info(
            "{$namaMapel}: {$baru} soal baru, {$dilewati} dilewati (sudah ada), {$dilengkapi} dilengkapi opsinya, {$totalOpsi} opsi ditambahkan."
        );
    }

    private function validasi(array $soal, int $no): void
    {
        $kodeOpsi = array_map('strval', array_keys($soal['opsi']));
        $kunci = $soal['kunci'];

        foreach ($kunci as $k) {
            if (!in_array($k, $kodeOpsi, true)) {
                throw new InvalidArgumentException("Soal #{$no}: kunci '{$k}' tidak ada di opsi.");
            }
        }
        if (count($kunci) !== count(array_unique($kunci))) {
            throw new InvalidArgumentException("Soal #{$no}: kunci ganda.");
        }

        switch ($soal['tipe']) {
            case 'pg':
                if (count($kunci) !== 1) {
                    throw new InvalidArgumentException("Soal #{$no} (pg): harus tepat 1 kunci.");
                }
                if (count($kodeOpsi) !== 4) {
                    throw new InvalidArgumentException("Soal #{$no} (pg): harus 4 opsi (A-D).");
                }
                break;

            case 'pg_kompleks':
                if (count($kunci) < 2) {
                    throw new InvalidArgumentException("Soal #{$no} (pg_kompleks): minimal 2 kunci.");
                }
                if (!in_array(count($kodeOpsi), [4, 5], true)) {
                    throw new InvalidArgumentException("Soal #{$no} (pg_kompleks): harus 4 atau 5 opsi.");
                }
                break;

            case 'benar_salah':
                foreach ($kodeOpsi as $kode) {
                    if (!preg_match('/^P\d+$/', $kode)) {
                        throw new InvalidArgumentException("Soal #{$no} (benar_salah): kode opsi harus P1, P2, ...");
                    }
                }
                break;
        }
    }
}