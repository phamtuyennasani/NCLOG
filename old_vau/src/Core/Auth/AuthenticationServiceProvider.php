<?php

namespace NINACORE\Core\Auth;

use NINACORE\Core\ServiceProvider;

class AuthenticationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('auth', function () {
            return $this->app->make(\NINACORE\Core\Auth\Authenticatable::class);
        });
    }
}