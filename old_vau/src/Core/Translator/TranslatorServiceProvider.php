<?php
namespace NINACORE\Core\Translator;
use NINACORE\Core\ServiceProvider;

class TranslatorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('translator', function () {
            return $this->app->make(\NINACORE\Core\Translator\Translator::class);
        });
    }
}