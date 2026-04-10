<?php

namespace NINACORE\Helpers\Ckfinder;

use NINACORE\Core\ServiceProvider;
use Symfony\Component\HttpKernel\HttpKernel;
use CKSource\CKFinder\Event\CKFinderEvent;
use Symfony\Component\HttpKernel\Kernel;

class CKFinderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        app()->make('config')->set('ckfinder', require __DIR__ . '/../../../config/ckfinder.php');
        $this->app->singleton('ckfinder.connector', function() {
            if (!class_exists('\CKSource\CKFinder\CKFinder')) {
                throw new \Exception(
                    "Couldn't find CKFinder conector code. "
                );
            }
            $ckfinderConfig = config('ckfinder');
            if (is_null($ckfinderConfig)) {
                throw new \Exception(
                    "Couldn't load CKFinder configuration file. "
                );
            }
            $ckfinder = new \CKSource\CKFinder\CKFinder($ckfinderConfig);
            $ckfinder->on(CKFinderEvent::BEFORE_COMMAND_FILE_UPLOAD, function(CKFinderEvent $appvent) {
                $workingFolder = $appvent->getContainer()->getWorkingFolder();
                $currentFolderPath = $workingFolder->getPath();
                $backend = $workingFolder->getBackend();
                $config = $appvent->getContainer()->getConfig()->get('backends');
                $maxFile = $config['default']['maxFilesDir'];
                $files = $backend->listContents($currentFolderPath, true);
                $imageCount = 0;
                foreach ($files as $file) $imageCount++;
                if ($imageCount >= $maxFile) {
                    header('Content-Type: application/json');
                    echo json_encode(array(
                        'error' => [
                            'message' => 'Số lượng file trong thư mục đã tối đa. Vui lòng tạo thư mục mới và upload!'
                        ]
                    ));
                    die();
                }
                return true;
            });
            return $ckfinder;
        });
    }
}
