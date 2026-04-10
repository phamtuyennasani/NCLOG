<?php

namespace NINACORE\Core\Statistic;

use Illuminate\Contracts\Container\BindingResolutionException;
use NINACORE\Core\ServiceProvider;

class StatisticServiceProvider extends ServiceProvider
{
    /**
     * @throws BindingResolutionException
     */
    public function boot(): void
    {
       // $this->app['statistic']->getCounter();
    }
    public function register(): void
    {
        $this->app->singleton('statistic', function () {
            return new \NINACORE\Core\Statistic\Statistic();
        });
    }
}