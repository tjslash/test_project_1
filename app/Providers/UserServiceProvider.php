<?php

namespace App\Providers;

use App\Contracts\UserServiceInterface;
use App\Services\RedisUserService;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, RedisUserService::class);
    }
}
