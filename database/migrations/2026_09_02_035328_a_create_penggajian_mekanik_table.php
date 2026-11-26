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
        // Tabel: penggajian_mekanik
        Schema::create('penggajian_mekanik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mekanik')->constrained('mekanik');
            $table->date('periode_awal')->nullable();
            $table->date('periode_akhir');
            $table->decimal('total_komisi', 12, 2);
            $table->dateTime('tanggal_cair');
            $table->foreignId('id_user')->constrained('users');
            $table->boolean('terkirim_whatsapp')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian_mekanik');
    }
};
