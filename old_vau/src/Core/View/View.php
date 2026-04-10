<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.1.1 
 * Date 18-09-2024
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Core\View;

// use NINACORE\Controllers\Admin\AllController;
// use NINACORE\Core\Singleton;
// use RecursiveDirectoryIterator;
// use RecursiveIteratorIterator;
// use Illuminate\Support\Str;
use NINACORE\Core\Routing\NINARouter;
use NINACORE\Traits\BladeOneHtml;   
class View extends BladeOne
{
    use BladeOneCache;
    public string $viewPath;
    public string $viewPathLayout;
    public function __construct()
    {
        parent::__construct();

        $this->setPathView();
    }
    protected function bootstrap(): void
    {
        $this->templatePath = [$this->viewPath, $this->viewPathLayout];
        $this->compiledPath = config('view.compiled');
        $this->setBaseUrl(config('app.asset') . config('view.asset'));
    }
    protected function setPathView(): void
    {
        \NINACORE\Facade\EventHandler::addEventListener(\NINACORE\Core\Routing\EventHandler::EVENT_RENDER_ROUTE, function () {
            clock()->event('Router Render Middlewares')->color('grey')->end();

            $nina_router = NINARouter::router()->getCurrentProcessingRoute();

            if ($nina_router->getName() == 'watermark' || $nina_router->getName() == 'thumbs') {
                return;
            }
            $composer = '';
            $view_type  = '';

            if ($nina_router->getNamespace() == '\NINACORE\Controllers\Admin') {
                $this->mode = config('view.mode.admin');
                $view_type = 'admin';
                $composer = config('view.composer_admin');
                $this->viewPath = base_path('src/Views/admin');
            } else if (preg_match('#/amp(?:/|$)#i', $nina_router->getUrl())) {
                $this->mode = config('view.mode.web');
                $view_type = 'amp';
                $composer = config('view.composer_amp');
                $this->viewPath = config('view.view_amp');
            } else {
                $this->mode = config('view.mode.web');
                $view_type = 'web';
                $composer = config('view.composer');
                if (agent()->isMobile() || agent()->isTablet()) {
                    $this->viewPath = config('view.view_templates');
                } else {
                    $this->viewPath = config('view.view_templates');
                }
            }
            try {
                clock()->event('All Controller ' . $view_type)->color('green')->begin();
                (new $composer())->composer($this);
                clock()->event('All Controller ' . $view_type)->end();
            } catch (\Exception $e) {
                throw $e;
            }
            $this->viewPathLayout = ROOT_PATH . '/src/Views/layout';
            $this->bootstrap();
        });
    }
    /**
     * @throws \Exception
     */
    public function view($path, $data = []): void
    {
        $result = $this->run($path, $data);
        echo $result;
    }
    public function render($path, $data = [])
    {
        return $this->run($path, $data);
    }
}
