<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Helpers\TrackingMore\Providers;
use NINACORE\Core\ServiceProvider;
use TrackingMore\Couriers;
use TrackingMore\Trackings;
use NINACORE\Helpers\TrackingMore\Requests\Courier;
use NINACORE\Helpers\TrackingMore\Requests\Tracking;
class TrackingMoreServiceProvider extends ServiceProvider
{
   public function register(): void
    {
        $apiKey = config('trackingmore.api_key');
        $this->app->bind(Tracking::class, function () use ($apiKey) {
            return new Tracking(new Trackings($apiKey));
        });
        $this->app->bind(Courier::class, function () use ($apiKey) {
            return new Courier(new Couriers($apiKey));
        });
        $this->app->bind(TrackingMore::class, function ($app) {
            return new TrackingMore(tracking: $app->make(Tracking::class), courier: $app->make(Courier::class));
        });
    }
}