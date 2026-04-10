<?php

namespace NINACORE\Core\Support;

class DefaultProviders
{
    protected array $providers;
    public function __construct(?array $providers = null)
    {
        $this->providers = $providers ?: [
            \NINACORE\Core\Session\SessionServiceProvider::class,
            \NINACORE\Providers\DatabaseServiceProvider::class,
            \NINACORE\Core\Hashing\HashServiceProvider::class,
            \NINACORE\Core\Translator\TranslatorServiceProvider::class,
            \NINACORE\Core\Config\ConfigServiceProvider::class,
            \NINACORE\Providers\FlashServiceProvider::class,
            \NINACORE\Core\Validator\ValidationServiceProvider::class,
            \NINACORE\Core\Auth\AuthenticationServiceProvider::class,
            \NINACORE\Providers\ViewServiceProvider::class,
            \NINACORE\Core\Agent\AgentServiceProvider::class,
            \NINACORE\Core\CacheHtml\CacheHtmlServiceProvider::class,
            \NINACORE\Providers\BreadCrumbsServiceProvider::class,
            \NINACORE\Providers\SeoServiceProvider::class,
            \NINACORE\Providers\FuncServiceProvider::class,
            \NINACORE\Core\FileSystem\FileSystemServiceProvider::class,
            \NINACORE\Core\Statistic\StatisticServiceProvider::class,
            \NINACORE\Core\Intervention\ImageServiceProvider::class,
            \NINACORE\Core\Cookie\CookieServiceProvider::class,
            \NINACORE\Core\Firewall\FirewallServiceProvider::class,
        ];
    }
    public function merge(array $providers): static
    {
        $this->providers = array_merge($this->providers, $providers);
        return new static($this->providers);
    }
    public function replace(array $replacements): static
    {
        $current = collect($this->providers);
        foreach ($replacements as $from => $to) {
            $key = $current->search($from);

            $current = is_int($key) ? $current->replace([$key => $to]) : $current;
        }
        return new static($current->values()->toArray());
    }
    public function except(array $providers): static
    {
        return new static(collect($this->providers)
            ->reject(fn ($p) => in_array($p, $providers))
            ->values()
            ->toArray());
    }
    public function toArray(): array
    {
        return $this->providers;
    }
}