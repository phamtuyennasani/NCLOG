<?php
namespace NINACORE\Core\Support\Facades;
class DB extends Facade{
    protected static function getFacadeAccessor(): string
    {
        return 'db';
    }
}