<?php

namespace NINACORE\Core\Session;

use NINACORE\Core\ServiceProvider;

class SessionServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $this->app->singleton('session', function () {
            return $this->app->make(\NINACORE\Core\Session\Session::class);
        });
    }
    public function provides()
    {
        return ['session'];
    }
}