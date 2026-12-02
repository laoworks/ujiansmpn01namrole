<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
            Schema::table('sesi_ujian', function (Blueprint $t) {
        $t->timestamp('terakhir_ping_at')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('sesi_ujian', function (Blueprint $t) {
        $t->dropColumn('terakhir_ping_at');
    });
    }
};
