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
        // Tabel: transaksi_penjualan
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 20)->unique();
            $table->date('tanggal');
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggan');
            $table->foreignId('id_mekanik_global')->nullable()->constrained('mekanik');
            $table->foreignId('id_user')->constrained('users');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->enum('metode_pembayaran', ['tunai', 'transfer']);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->decimal('kembalian', 12, 2);
            $table->enum('status', ['selesai', 'dibatalkan'])->default('selesai');
            $table->foreignId('id_user_pembatalan')->nullable()->constrained('users');
            $table->timestamp('waktu_pembatalan')->nullable();
            $table->boolean('dicetak_struk')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualan');
    }
};
