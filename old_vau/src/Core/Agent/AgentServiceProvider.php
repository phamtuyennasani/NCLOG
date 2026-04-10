<?php

namespace NINACORE\Core\Agent;
use NINACORE\Core\ServiceProvider;
class AgentServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $this->app->singleton('agent', function () {
            return new \Jenssegers\Agent\Agent();
        });
    }
    public function provides()
    {
        return ['agent'];
    }
}