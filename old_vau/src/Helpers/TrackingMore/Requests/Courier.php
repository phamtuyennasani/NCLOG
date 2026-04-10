<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Helpers\TrackingMore\Requests;

use TrackingMore\Couriers;
use TrackingMore\Interfaces\CouriersInterface;
use Trackingmore\TrackingMoreException;

class Courier implements CouriersInterface
{
    public function __construct(private Couriers $couriers)
    {
    }

    public function getAllCouriers(): array
    {
        return $this->couriers->getAllCouriers();
    }
    public function detect($params = []): array
    {
        return $this->couriers->detect($params);
    }
}