<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ThongBao;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton('thongBao', function(){
            return new ThongBao();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
