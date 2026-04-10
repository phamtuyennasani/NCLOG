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

use TrackingMore\Interfaces\TrackingsInterface;
use Trackingmore\TrackingMoreException;
use TrackingMore\Trackings;

class Tracking implements TrackingsInterface
{
    public function __construct(private Trackings $trackings)
    {
    }
    public function createTracking($params = []): array
    {
        return $this->trackings->createTracking($params);
    }

    public function getTrackingResults($params = []): array
    {
        return $this->trackings->getTrackingResults($params);
    }
    public function batchCreateTrackings($params = []): array
    {
        return $this->trackings->batchCreateTrackings($params);
    }
    public function updateTrackingByID($idString = '', $params = []): array
    {
        return $this->trackings->updateTrackingByID($idString, $params);
    }
    public function deleteTrackingByID($idString = ''): array
    {
        return $this->trackings->deleteTrackingByID($idString);
    }
    public function retrackTrackingByID($idString = ''): array
    {
        return $this->trackings->retrackTrackingByID($idString);
    }
}