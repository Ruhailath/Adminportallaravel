<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
      //  Paginator::useBootstrap();
       // Paginator::useBootstrapFive();//laravel9+
        // You can also use Paginator::useBootstrapFive(); for Bootstrap 5
        // This will ensure that pagination links are styled according to Bootstrap's design.
    }
}
