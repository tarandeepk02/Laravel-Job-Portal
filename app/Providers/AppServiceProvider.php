<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Sanctum::ignoreMigrations();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
	{
		if ($this->app->runningInConsole()) {
			return;
		}
		if (Schema::hasTable('settings')) {
			$setting = DB::table('settings')->first();
			View::share('setting', $setting);
		}
	}
}
