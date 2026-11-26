<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_pembelian', function (Blueprint $table) {
            // Menambahkan kolom status dengan nilai default 'selesai'
            $table->string('status', 20)->default('selesai')->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_pembelian', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};