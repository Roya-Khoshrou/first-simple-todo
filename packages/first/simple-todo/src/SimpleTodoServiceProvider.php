<?php

namespace First\SimpleTodo;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class SimpleTodoServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        
        $this->loadRoutesFrom(__DIR__ . '/Http/Routes/web.php');

        
        $this->loadViewsFrom(__DIR__ . '/Views', 'simple-todo');

        
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');

        
        $this->publishes([
            __DIR__ . '/Database/Migrations' => database_path('migrations'),
        ], 'migrations');

        
        if ($this->app->runningInConsole()) {
            $this->commands([
                
            ]);
        }
    }
}