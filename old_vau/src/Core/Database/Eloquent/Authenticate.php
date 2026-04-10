<?php

namespace NINACORE\DatabaseCore\Eloquent;

use NINACORE\Core\Support\Facades\Hash;
use NINACORE\DatabaseCore\Eloquent\Model;

abstract class Authenticate extends Model
{
    public function setPasswordAttribute(string $password): string
    {
        return Hash::make($password);
    }
}