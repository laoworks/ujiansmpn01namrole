<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aman dijalankan ulang bila tabel sudah ada
        if (Schema::hasTable('ujian_siswa')) {
            return;
        }

        // Siswa yang dipilih per orang sebagai peserta ujian (di luar kelas yang dicentang).
        // Tanpa foreign key supaya tidak gagal karena tipe kolom id berbeda.
        Schema::create('ujian_siswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ujian_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->unique(['ujian_id', 'user_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian_siswa');
    }
};