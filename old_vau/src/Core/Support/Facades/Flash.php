<?php

namespace NINACORE\Core\Support\Facades;

class Flash extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'flash';
    }
}