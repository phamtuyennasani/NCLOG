<?php
namespace NINACORE\Core\Support\Facades;
use NINACORE\Core\Exceptions\NINAExceptions;
abstract class Facade
{
    protected static $app;
    protected static function getFacadeAccessor()
    {
        throw new NINAExceptions("Method " . __METHOD__ . " is not override.");
    }
    public static function __callStatic(string $method, array $arguments)
    {
        return app()->make(static::getFacadeAccessor())->$method(...$arguments);
    }
    public function __call(string $method, array $arguments)
    {
        return app()->make(static::getFacadeAccessor())->$method(...$arguments);
    }
    public static function defaultAliases()
    {
        return collect([
            "View" => \NINACORE\Core\Support\Facades\View::class,
            "Session" => \NINACORE\Core\Support\Facades\Session::class,
            "Translator" => \NINACORE\Core\Support\Facades\Translator::class,
            "Hash" => \NINACORE\Core\Support\Facades\Hash::class,
            "Auth" => \NINACORE\Core\Support\Facades\Auth::class,
            "Func" => \NINACORE\Core\Support\Facades\Func::class,
            "Statistic" => \NINACORE\Core\Support\Facades\Statistic::class,
            "Flash" => \NINACORE\Core\Support\Facades\Flash::class,
            "Seo" => \NINACORE\Core\Support\Facades\Seo::class,
            "File" => \NINACORE\Core\Support\Facades\File::class,
            "BreadCrumbs" => \NINACORE\Core\Support\Facades\BreadCrumbs::class,
            "CacheHtml" => \NINACORE\Core\Support\Facades\CacheHtml::class,
            "DB" => \NINACORE\Core\Support\Facades\DB::class,
            'Config' => \NINACORE\Core\Support\Facades\Config::class,
            'Validator' => \NINACORE\Core\Support\Facades\Validator::class,
            'Image' => \NINACORE\Core\Support\Facades\Image::class,
            'Cookie' => \NINACORE\Core\Support\Facades\Cookie::class
        ]);
    }
}
