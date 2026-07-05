<?php

namespace First\SimpleTodo;

use Illuminate\Support\ServiceProvider;

class SimpleTodoServiceProvider extends ServiceProvider
{
    public function register()
    {
        // ثبت کنفیگ در آینده
    }

    public function boot()
    {
        // 1. بارگذاری routes
        $this->loadRoutesFrom(__DIR__ . '/Http/Routes/web.php');

        // 2. بارگذاری views
        $this->loadViewsFrom(__DIR__ . '/Views', 'simple-todo');

        // 3. بارگذاری migrations
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');

        // 4. انتشار migration برای پروژه اصلی (اختیاری)
        $this->publishes([
            __DIR__ . '/Database/Migrations' => database_path('migrations'),
        ], 'migrations');
    }
}