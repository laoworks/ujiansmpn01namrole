<?php

namespace App\Models;

use App\Services\Penilai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SesiUjian extends Model
{
    /**
     * Masa tunggu (detik) setelah waktu habis sebelum sesi ditutup dan dinilai.
     * Dipakai agar jawaban yang tertahan karena jaringan buruk masih sempat masuk.
     */
    public const TOLERANSI_TUTUP_DETIK = 120;

    protected $table = 'sesi_ujian';

    protected $fillable = [
        'ujian_id',
        'user_id',
        'jadwal_id',    // sesi jadwal tempat siswa masuk
        'mulai_at',
        'batas_selesai_at',
        'selesai_at',
        'reset_at',     // waktu reset terakhir; pelanggaran sebelumnya tidak dihitung
        'urutan',
        'kunci',
        'klien',        // app | seb | browser | lain
        'status',
        'skor',
        'skor_maks',
        'nilai',
        'terakhir_ping_at',
    ];

    protected function casts(): array
    {
        return [
            'mulai_at' => 'datetime',
            'batas_selesai_at' => 'datetime',
            'selesai_at' => 'datetime',
            'reset_at' => 'datetime',
            'urutan' => 'array',
            'nilai' => 'float',
        ];
    }

    public function ujian(): BelongsTo
    {
        return $this->belongsTo(Ujian::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(Jawaban::class, 'sesi_ujian_id');
    }

    // Relasi pesan WhatsApp untuk sesi ujian
    public function pesanWa(): HasOne
    {
        return $this->hasOne(PesanWa::class, 'sesi_ujian_id');
    }

    public function sisaDetik(): int
    {
        return max(
            0,
            $this->batas_selesai_at->getTimestamp() - now()->getTimestamp()
        );
    }

    public function berakhir(): bool
    {
        return $this->batas_selesai_at->getTimestamp()
            < now()->getTimestamp();
    }

    /** Waktu habis DAN masa tunggu untuk jawaban tertunda sudah lewat */
    public function lewatToleransi(): bool
    {
        return $this->batas_selesai_at->getTimestamp() + self::TOLERANSI_TUTUP_DETIK
            < now()->getTimestamp();
    }

    /**
     * Apakah sesi masih boleh menerima jawaban (termasuk jawaban tertunda
     * selama masa tunggu). Pakai ini di controller simpan jawaban agar
     * selaras dengan periksaKedaluwarsa().
     */
    public function masihMenerimaJawaban(): bool
    {
        return $this->status === 'berlangsung' && ! $this->lewatToleransi();
    }

    public function selesaikan(): void
    {
        if ($this->status === 'selesai') {
            return;
        }

        $this->update([
            'status' => 'selesai',
            'selesai_at' => now()->min($this->batas_selesai_at),
        ]);

        // Sesi yatim (ujiannya sudah dihapus) cukup ditutup, tidak dinilai
        if ($this->ujian) {
            Penilai::nilai($this);
        }
    }

    /**
     * Tutup sesi bila waktunya habis (setelah masa tunggu), ujian sudah tidak aktif,
     * atau ujiannya sudah dihapus.
     * true = sesi baru saja ditutup.
     */
    public function periksaKedaluwarsa(): bool
    {
        if ($this->status !== 'berlangsung') {
            return false;
        }

        if (
            ! $this->ujian
            || $this->lewatToleransi()
            || $this->ujian->status !== 'aktif'
        ) {
            $this->selesaikan();

            return true;
        }

        return false;
    }

    public function log(): HasMany
    {
        return $this->hasMany(
            LogPelanggaran::class,
            'sesi_ujian_id'
        );
    }

    /**
     * Jumlah pelanggaran yang dihitung sejak reset terakhir
     * (atau sejak awal bila sesi belum pernah direset).
     * Log tidak pernah dihapus atau diubah, jadi riwayat tetap utuh untuk pengawas.
     */
    public function pelanggaranAktif(): int
    {
        return $this->log()
            ->where('dihitung', true)
            ->when($this->reset_at, fn ($q) => $q->where('created_at', '>', $this->reset_at))
            ->count();
    }
}