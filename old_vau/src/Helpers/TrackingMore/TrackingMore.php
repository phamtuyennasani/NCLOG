<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Helpers\TrackingMore;

use NINACORE\Helpers\TrackingMore\Requests\Courier;
use NINACORE\Helpers\TrackingMore\Requests\Tracking;

class TrackingMore
{
    public function __construct(protected Tracking $tracking, protected Courier $courier)
    {
    }
    public function courier(): Courier
    {
        return $this->courier;
    }
    public function tracking(): Tracking
    {
        return $this->tracking;
    }
}