<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Helpers\TrackingMore\Facade;
use NINACORE\Helpers\TrackingMore\Requests\Courier;
use NINACORE\Helpers\TrackingMore\Requests\Tracking;
use NINACORE\Core\Support\Facades\Facade;
class TrackingMore extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \NINACORE\Helpers\TrackingMore\TrackingMore::class;
    }
}