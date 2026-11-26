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
        // Tabel: users (Modifikasi file bawaan Laravel)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('kode_user', 10)->unique();
            $table->string('nama', 50);
            $table->string('username', 255)->unique();
            $table->string('password');
            $table->string('password_default', 20);
            $table->enum('role', ['admin', 'kasir'])->default('kasir');
            $table->string('nomor_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
