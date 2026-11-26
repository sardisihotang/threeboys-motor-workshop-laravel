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
        // Tabel: detail_penjualan
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_transaksi_penjualan')->constrained('transaksi_penjualan');
            $table->foreignId('id_barang_servis')->nullable()->constrained('barang_servis');
            $table->enum('tipe', ['barang', 'servis'])->nullable();
            $table->string('nama_item', 150);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('harga_modal', 12, 2)->nullable();
            $table->integer('qty')->default(1);
            $table->decimal('subtotal', 12, 2);
            $table->foreignId('id_mekanik')->nullable()->constrained('mekanik');
            $table->enum('jenis_komisi_mekanik', ['nominal', 'persen'])->nullable();
            $table->decimal('nilai_komisi_mekanik', 12, 2)->nullable();
            $table->decimal('nominal_komisi', 12, 2)->nullable();
            $table->foreignId('id_penggajian')->nullable()->constrained('penggajian_mekanik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
