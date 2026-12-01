<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (config('database.default') === 'pgsql') {
            config(['database.connections.pgsql.options' => [
                \PDO::ATTR_EMULATE_PREPARES => true,
            ]]);
        }
    }

    public function boot(): void
    {
        //
    }
}