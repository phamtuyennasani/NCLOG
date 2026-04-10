<?php

namespace NINACORE\Helpers;

final class ImageOptions
{
    public function __construct(private array $cfg) {}

    public function get(string $path, $default = null)
    {
        return data_get($this->cfg, $path, $default);
    }

    public function __get($name)
    {
        return is_array($this->cfg[$name] ?? null) ? new self($this->cfg[$name]) : ($this->cfg[$name] ?? null);
    }
}
