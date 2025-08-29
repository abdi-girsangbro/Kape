<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // 1. Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 2. Tambahkan logika pemilih layout di sini
        View::composer('*', function ($view) {
            $layout = 'layouts.app'; // Layout default untuk pengguna biasa (navbar atas)

            // Jika pengguna login dan adalah seorang admin
            if (auth()->check() && auth()->user()->isAdmin()) {
                $layout = 'layouts.admin'; // Ganti ke layout admin (dengan sidebar)
            }
            
            // Kirim variabel `$layout` ke semua view yang akan di-render
            $view->with('layout', $layout);
        });
    }
}