<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\PengaturanBengkel;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

    public function boot(): void
    {
        // Cek apakah tabel sudah ada (mencegah error saat migrate:fresh)
        if (Schema::hasTable('pengaturan_bengkel')) {
            // Share ke semua blade dengan variabel $globalBengkel
            $pengaturan = PengaturanBengkel::first();
            View::share('globalBengkel', $pengaturan);
        }
    }
}