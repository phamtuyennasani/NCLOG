<?php
namespace NINACORE\Core\Intervention;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use NINACORE\Core\ServiceProvider;

class ImageServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $this->app->singleton('image', function () {
            return new ImageManager(new Driver());
        });
    }
    public function provides(): array
    {
        return ['image'];
    }
}