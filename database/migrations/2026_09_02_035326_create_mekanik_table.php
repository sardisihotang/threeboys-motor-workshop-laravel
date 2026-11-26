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
        // Tabel: mekanik
        Schema::create('mekanik', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mekanik', 15)->unique();
            $table->string('nama', 100);
            $table->string('nomor_hp', 20)->unique();
            $table->text('alamat')->nullable();
            $table->enum('jenis_gaji', ['bulanan', 'persenan']);
            $table->decimal('nominal_gaji_bulanan', 12, 2)->nullable();
            $table->enum('status', ['bekerja', 'libur'])->default('bekerja');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mekanik');
    }
};
