<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.0
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */
namespace NINACORE\Controllers;

use NINACORE\Core\Routing\NINAController;
use NINACORE\Core\Support\Facades\Seo;
use NINACORE\Models\SeoPageModel;
use NINACORE\Models\SlugModel;

class Controller extends NINAController
{
    protected string $lang;
    protected string $seolang;
    protected ?string $type;
    public function __construct()
    {
    }
    public function seoPage($titleMain = '', $type = null): void
    {
        $seoPage['titlevi'] = 'VAU TRANS - '.$titleMain;
        $seoPage['type'] = 'website';
        Seo::setSeoData($seoPage, 'seopage', 'seopage');
    }
}
