<?php
namespace NINACORE\Core\Support\Facades;
class Config extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'config';
    }
}