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
        // Tabel: penggajian_mekanik_detail
        Schema::create('penggajian_mekanik_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penggajian')->constrained('penggajian_mekanik');
            $table->foreignId('id_detail_penjualan')->constrained('detail_penjualan');
            $table->decimal('nominal_komisi', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian_mekanik_detail');
    }
};
