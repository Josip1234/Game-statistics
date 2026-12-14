<?php

namespace App\Providers;

use App\Services\GameService;
use App\Services\RandomFolderGeneratorService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GameService::class,function(){
             return new GameService();
        });
        $this->app->singleton(RandomFolderGeneratorService::class,function(){
            return new RandomFolderGeneratorService("","",[],[]);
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
