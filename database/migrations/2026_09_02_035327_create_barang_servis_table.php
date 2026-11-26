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
        // Tabel: barang_servis
        Schema::create('barang_servis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 15)->unique();
            $table->enum('tipe', ['barang', 'servis']);
            $table->string('nama', 150);
            $table->string('satuan', 20)->nullable();
            $table->string('barcode', 50)->unique()->nullable();
            $table->decimal('harga_modal', 12, 2)->nullable();
            $table->decimal('harga_jual', 12, 2);
            $table->integer('stok')->nullable();
            $table->integer('stok_minimum')->default(5)->nullable();
            $table->enum('jenis_komisi_mekanik', ['nominal', 'persen']);
            $table->decimal('nilai_komisi_mekanik', 12, 2);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_servis');
    }
};
