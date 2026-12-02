<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            // Waktu reset terakhir oleh pengawas/guru. Pelanggaran sebelum waktu ini tidak dihitung lagi.
            $table->timestamp('reset_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->dropColumn('reset_at');
        });
    }
};