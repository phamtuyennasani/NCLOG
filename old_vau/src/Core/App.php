<?php
namespace NINACORE\Core;
use NINACORE\Core\Routing\NINARouter;
use Pecee\Http\Middleware\Exceptions\TokenMismatchException;
use Pecee\SimpleRouter\Event\EventArgument;
use Pecee\SimpleRouter\Exceptions\HttpException;
use Pecee\SimpleRouter\Exceptions\NotFoundHttpException;
use Pecee\SimpleRouter\Route\IGroupRoute;
use Pecee\SimpleRouter\Route\ILoadableRoute;
use Illuminate\Container\Container;
use Dotenv\Dotenv;
use Dotenv\Repository\RepositoryBuilder;
use Dotenv\Repository\Adapter\PutenvAdapter;
use ErrorException;
class App
{
    use Singleton;
    private $routePaths = array();
    private $d;
    private $arguments = [];
    private $match;
    protected $aliases = [];
    private Container $container;
    public function __construct(Container $container)
    {
        $this->container = $container;
        Dotenv::create(RepositoryBuilder::createWithNoAdapters()->addAdapter(PutenvAdapter::class)->immutable()->make(), base_path())->load();
        $this->registerConfigProvider();
        new AliasLoader();
    }
    private function registerConfigProvider(): void
    {
        $this->container->singleton('config', function () {
            return new \NINACORE\Core\Config\Config();
        });
    }
    private function loadConfiguration(): void
    {
        if (file_exists(cache_path('config.php'))) {
            $configArray = require cache_path('config.php');
            $this->container->make('config')->setConfigCache($configArray);
        } else {
            $configArray = require config_path('config.php');
            $this->container->make('config')->setConfigCache($configArray);
        }
        $this->setDebug();
        $providers = [
            \NINACORE\Core\Request\RequestServiceProvider::class,
            \NINACORE\Providers\EventHandlerServiceProvider::class,
            \NINACORE\Providers\EventServiceProvider::class,
            \NINACORE\Helpers\Clockwork\ClockworkServiceProvider::class,
            \NINACORE\Providers\AppServiceProvider::class
        ];
        if (!empty($providers)) {
            $initializedProviders = [];
            foreach ($providers as $provider) {
                $providerInstance = new $provider($this->container);
                $providerInstance->register();
                $initializedProviders[] = $providerInstance;
            }
            foreach ($initializedProviders as $providerInstance) {
                if (method_exists($providerInstance, 'boot')) {
                    $providerInstance->boot();
                }
            }
        }
        NINARouter::addEventHandler(app('event_handler'));
        \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_INIT, function () {
            if (app('clockwork.support')->isCollectingData()) {
                clock()->event('Router load routes')->color('grey')->end();
                clock()->event('Router Init')->color('grey')->begin();
                clock()->event('App')->color('purple')->begin();
                clock()->event('Router load routes')->color('grey')->begin();
                \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_RENDER_ROUTE, function () {
                    clock()->event('Router Run Route')->color('grey')->begin();
                    clock()->event('Controller')->color('green')->begin();
                });
                \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_FINISH, function () {
                    clock()->event('App')->end();
                    clock()->event('Controller')->end();
                    clock()->event('Router Run Route')->color('grey')->end();
                    clock()->resolveRequest();
                    app()['clockwork.support']->recordRequest();
                });
                app('clockwork.support')->addDataSources()->listenToEvents();
                app('clockwork.support')->processRequest(\request(), \response());
            }
            \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_MATCH_ROUTE, function () {
                clock()->event('Router Init')->color('grey')->end();
                clock()->event('Router Match')->color('grey')->begin();
            });
            \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_RENDER_MIDDLEWARES, function () {
                clock()->event('Router Match')->color('grey')->end();
                clock()->event('Router Render Middlewares')->color('grey')->begin();
            });
        });
    }
    public function registerServiceProvider(): void
    {
        clock()->event("registerServiceProvider")->color('grey')->begin();
        $providers = \NINACORE\Core\ServiceProvider::defaultProviders()
            ->merge(config('app.providers'))
            ->toArray();
        if (!empty($providers)) {
            $initializedProviders = [];
            foreach ($providers as $provider) {
                clock()->event("regist: {$provider}")->color('grey')->begin();
                $providerInstance = new $provider($this->container);
                $providerInstance->register();
                $initializedProviders[] = $providerInstance;
                clock()->event("regist: {$provider}")->end();
            }
            foreach ($initializedProviders as $providerInstance) {
                $class_name = $providerInstance::class;
                clock()->event("boot: {$class_name}")->color('grey')->begin();
                if (method_exists($providerInstance, 'boot')) {
                    $providerInstance->boot();
                }
                clock()->event("boot: {$class_name}")->end();
            }
        }
        clock()->event("registerServiceProvider")->end();
    }
    private function loadRoutes(): void
    {
        $basePath = substr(config('app.site_path'), 0, -1);
        NINARouter::csrfVerifier(new \NINACORE\Middlewares\CsrfVerifier());
        NINARouter::setDefaultNamespace('\NINACORE\Controllers');
        NINARouter::enableMultiRouteRendering(false);
        NINARouter::group(['prefix' => substr(config('app.site_path'), 0, -1)], function () {
            if (app('clockwork.support')->isEnabled()) {
                app('clockwork.support')->registerRoutes();
            }
            NINARouter::get('/thumbs/{thumbsize}/{path}/{folder}/{imageUrl}', 'InterventionController@thumb')->where(['imageUrl' => '.*'])->name('thumb');
            NINARouter::get('/watermarks/{thumbsize}/{path}/{folder}/{imageUrl}', 'InterventionController@watermark')->where(['imageUrl' => '.*'])->name('watermark');
            NINARouter::get('/nina-create-cache', function () {
                execWriteConfigCache();
                createRouterCache();
                transfer('Tạo cache thành công !', 1, PeceeRequest()->getHeader('http_referer'));
            });
            NINARouter::get('/not-found', function () {
                view('error.notfound');
            });
            NINARouter::get('/forbidden', function () {
                view('error.forbidden');
            });
            NINARouter::get('/error500', function () {
                NINARouter::response()->httpCode(500);
            });
        });
        NINARouter::error(function (\Pecee\Http\Request $request, \Exception $exception) {
            switch ($exception->getCode()) {
                case 404:
                    view('error.notfound');
                    NINARouter::response()->httpCode(404);
                    exit();
                case 403:
                    view('error.forbidden');
                    NINARouter::response()->httpCode(403);
                    exit();
            }
        });
        if (file_exists(cache_path('router.php'))) {
            include_once cache_path('router.php');
        } else {
            $routerArray = ['admin', 'api', 'web'];
            foreach ($routerArray as $file) {
                if (file_exists(router_path($file . '.php'))) {
                    include_once router_path($file . '.php');
                }
            }
        }
    }
    protected function setDebug(): void
    {
        if (config('app.environment') == "dev") {
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            \Spatie\Ignition\Ignition::make()->register();
        } else {
            error_reporting(0);
            ini_set('display_errors', 0);
            set_error_handler(function ($errno, $errstr, $errfile, $errline) {
                if (!(error_reporting() & $errno)) {
                    return;
                }
                throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
            });
            set_exception_handler(function ($exception) {
                http_response_code(500);
                echo $exception->getMessage();
                error_log($exception);
            });
        }
    }
    protected function getLinkNoLang(): void
    {
        $configLink = array_merge(
            config('app.linkdefault') ?? [],
            ['thumbs', 'watermarks', 'admin', 'sitemap.xml', 'not-found', 'forbidden']
        );
        $langs = config('app.langs');
        if (count($langs) <= 1) return;
        $langConfig = config('app.langconfig');
        if (empty($langConfig) || $langConfig !== 'link') return;
        $firstSegment = request()->segment(1);
        if (in_array($firstSegment, $configLink) || array_key_exists($firstSegment, $langs)) return;
        response()->redirect(config('app.asset') . config('app.lang_default') . '/');
    }
    /**
     * @throws HttpException
     * @throws NotFoundHttpException
     * @throws TokenMismatchException
     */
    public function run()
    {
        $this->loadConfiguration();
        $this->registerServiceProvider();
        $this->loadRoutes();
        NINARouter::start();
        $this->getLinkNoLang();
        NINARouter::runRouter();
    }
    public function runCommand()
    {
        $this->loadConfiguration();
        $this->registerServiceProvider();
    }
}

