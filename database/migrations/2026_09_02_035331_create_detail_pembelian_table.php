<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id();
            // Target constrained diubah menjadi transaksi_pembelian
            $table->foreignId('id_transaksi_pembelian')->constrained('transaksi_pembelian')->onDelete('cascade');
            $table->foreignId('id_barang')->constrained('barang_servis')->onDelete('cascade');
            
            $table->string('nama_barang', 150);
            $table->integer('harga_modal');
            $table->integer('qty');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembelian');
    }
};