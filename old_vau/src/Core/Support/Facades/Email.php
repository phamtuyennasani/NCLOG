<?php

namespace NINACORE\Core\Support\Facades;

class Email extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'email';
    }
}