<?php

namespace NINACORE\Core\Support\Response;

use NINACORE\Core\ServiceProvider;

class DataResponseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('baseResponse', function () {
            return new \NINACORE\Core\Support\Response\Response;
        });
    }
}