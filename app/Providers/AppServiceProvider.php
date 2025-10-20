<?php

namespace App\Providers;

use App\Models\Jadmapel;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
            View::composer('*', function ($view) {
                if (Auth::guard('guru')->check()) {
                    $guru = Auth::guard('guru')->user();
                    $kelas = Jadmapel::with('kelas')
                        ->where('guru_id', $guru->id)
                        ->get()
                        ->pluck('kelas')
                        ->unique('id');
                    $view->with('kelas', $kelas);
                }
            });

            Paginator::useTailwind();

    }
}
