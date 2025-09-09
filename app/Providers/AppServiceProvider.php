<?php

namespace App\Providers;

use Illuminate\Support\Facades\Session;
use MongoDB\Laravel\Connection;
use App\Extensions\MongoSessionHandler;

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
        if (config('session.driver') === 'mongodb') {
            $connection = app('db')->connection(config('session.connection', 'mongodb'));
            $collection = $connection->getCollection(config('session.table', 'sessions'));

            $handler = new \App\Extensions\MongoSessionHandler($collection);

            \Illuminate\Support\Facades\Session::extend('mongodb', fn() => $handler);
        }
    }
}
