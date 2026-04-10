<?php

namespace NINACORE\Core\Contracts\Filesystem;

interface FilesystemFactory
{
    public function disk($name = null);
}