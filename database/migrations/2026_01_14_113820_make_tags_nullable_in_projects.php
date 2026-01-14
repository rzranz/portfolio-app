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
        Schema::table('projects', function (Blueprint $table) {
            // Gue asumsikan tipe data awal lu JSON atau TEXT karena lu nge-cast jadi array di Model.
            // Kita ubah jadi nullable() biar gak wajib diisi.
            $table->text('tags')->nullable()->change(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Balikin jadi wajib diisi (NOT NULL) kalau di-rollback
            // HATI-HATI: Ini bakal error kalau ada data yang tags-nya NULL saat rollback.
            $table->text('tags')->nullable(false)->change();
        });
    }
};