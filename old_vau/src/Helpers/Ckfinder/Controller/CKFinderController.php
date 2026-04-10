<?php

namespace NINACORE\Helpers\Ckfinder\Controller;

use CKSource\CKFinder\CKFinder;
use Psr\Container\ContainerInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * Controller for handling requests to CKFinder connector.
 */
class CKFinderController 
{
    /**
     * Use custom middleware to handle custom authentication and redirects.
     */
    public $container;
    public function __construct()
    {
        $this->container = app()->make('ckfinder.connector');
    }

    /**
     * Action that handles all CKFinder requests.
     *
     * @param ContainerInterface $container
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function requestAction(Request $request)
    {
        /** @var CKFinder $connector */
        $connector = $this->container;
        return $connector->run();
    }

    /**
     * Action that displays CKFinder browser.
     *
     * @return string
     */
    public function browserAction(Request $request)
    {
        return view('ckfinder.browser');
    }

    /**
     * Action for CKFinder usage examples.
     *
     * To browse examples, please uncomment ckfinder_examples route in
     * vendor/ckfinder/ckfinder-laravel-package/src/routes.php
     *
     * @param string|null $example
     */
    public function examplesAction($example = null)
    {
        $example = strtolower($example);

        $knownExamples = [
            'integration'     => ['widget', 'popups', 'modals', 'full-page', 'full-page-open'],
            'ckeditor'        => ['ckeditor'],
            'skins'           => ['skins-moono', 'skins-jquery-mobile'],
            'user-interface'  => ['user-interface-default', 'user-interface-compact', 'user-interface-mobile', 'user-interface-listview'],
            'localization'    => ['localization'],
            'other'           => ['other-read-only', 'other-custom-configuration'],
            'plugin-examples' => ['plugin-examples'],
        ];

        $navInfo = ['section' => null, 'sample' => null];

        foreach ($knownExamples as $section => $examples) {
            if (in_array($example, $examples)) {
                $navInfo['section'] = $section;
                $navInfo['sample'] = $example;

                return view('ckfinder::samples/'.$example, $navInfo);
            }
        }

        return view('ckfinder::samples/index', $navInfo);
    }
}
