<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class FakeRedisConnection
{
    public function get($key)
    {
        return cache()->get($key);
    }

    public function set($key, $value)
    {
        cache()->put($key, $value, 86400 * 30); // cache for 30 days
        return true;
    }
}

class FakeRedisManager
{
    protected $connection;

    public function __construct()
    {
        $this->connection = new FakeRedisConnection();
    }

    public function connection($name = null)
    {
        return $this->connection;
    }

    public function __call($method, $parameters)
    {
        return $this->connection->$method(...$parameters);
    }
}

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
        $this->app->extend('redis', function ($service, $app) {
            return new FakeRedisManager();
        });
    }
}
