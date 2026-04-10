<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Controllers\Web;

use NINACORE\Core\Support\Facades\View;
use Illuminate\Http\Request;
use NINACORE\Controllers\Controller;
use NINACORE\Models\OrdersModel;
use Carbon\Carbon;
use NINACORE\Helpers\TrackingMore\Facade\TrackingMore;
use NINACORE\Core\Routing\NINARouter;

class TrackingController extends Controller
{
    public $com = 'tracking';
    public function index(Request $request, $idbill)
    {
        if (empty($idbill)) {
            return response()->json(['status' => 'error', 'message' => 'Mã đơn hàng không được để trống.']);
        }
        $header = request()->headers->all();
        $domain = $header['x-domain'][0] ?? null;
        $perfix = 'AVN';
        $refCode = $idbill;
        if (substr($idbill, 0, strlen($perfix)) !== $perfix) {
            $idbill = $perfix . $idbill;
        }
        $order = OrdersModel::where('id_bill', $idbill)->orWhere('ref_code', $refCode)->orWhereHas('packages_thucte', function ($query) use ($refCode) {
            $query->where('code', $refCode);
        })->first();
        if (empty($order)) {
            return response()->json(['status' => 'error', 'message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        $infoCTV = $order?->ctv?->toArray() ?? [];
        $CodeisOrder = OrdersModel::where('id_bill', $idbill)->orWhere('ref_code', $refCode)->first() ? true : false;
        $listPackage = $order->packages_thucte()->get()->map(function ($package) use ($order) {
            return [
                'code' => $package->code,
                'ref_code' => $package->mathamchieu,
                'active' => (($package->mathamchieu != $order->ref_code) ? true : false),
            ];
        })->toArray();
        $historyTracking = $order->history()->select(['trangthai','thoigian','diadiem','ghichu','main'])->get();
        $packageHistory = [];
        $dataInfoPackage = [];
        
        if(!$CodeisOrder){
            $packageItem = $order->packages_thucte()->where('code', $refCode)->first();
            $mathamchieu = $packageItem->mathamchieu;
            $id_thamchieu = $packageItem->id_thamchieu;
            $dataInfoPackage = [
                'weight' => $packageItem->c_weight,
                'dimension' => $packageItem->length.' x '.$packageItem->width.' x '.$packageItem->height,
            ];
        }else{
            $packageItem = null;
            $mathamchieu = $order->ref_code;
            $id_thamchieu = $order->id_thamchieu;
        }
        $courierName = '';
        
        if(!empty($id_thamchieu) && !empty($mathamchieu)){
            $packageHistory = TrackingMore::tracking()->getTrackingResults(['tracking_numbers' => $mathamchieu,'courier_code' => $id_thamchieu]);
        }
        if(@$packageHistory['meta']['code']==200 && !empty(@$packageHistory['data'][0]['origin_info']['trackinfo'])){
            foreach(@$packageHistory['data'][0]['origin_info']['trackinfo'] as $v){
                try {
                    $thoigian = \Carbon\Carbon::parse($v['checkpoint_date'])->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    $thoigian = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                }
                $historyOrderNew = new \NINACORE\Models\OrderHistoryModel();
                $historyOrderNew->trangthai = $v['checkpoint_delivery_status'];
                $historyOrderNew->thoigian = $thoigian;
                $historyOrderNew->main = 0;
                $historyOrderNew->diadiem = $v['location'] ?? '';
                $historyOrderNew->ghichu = $v['tracking_detail'] ?? '';
                $historyTracking->push($historyOrderNew);
            }
        }
        $historyTracking->map(function($item){
            $item->thoigian_timestamp = Carbon::parse($item->thoigian)->timestamp;
            $item->date = Carbon::parse($item->thoigian)->format('d-m-Y');
            $item->time = Carbon::parse($item->thoigian)->format('H:i A');
            return $item;
        });

        $baseHistory = $historyTracking->sortByDesc('thoigian_timestamp')->values()->toArray();

        $historyTracking = $historyTracking->sortByDesc('thoigian_timestamp')->values()->groupBy('date')->toArray();
        $status = 1;
        if(in_array($order->bill_status,[DA_NHAN_HANG,DUYET_XUAT_HANG])){
            $status = 2;
        }
        if(in_array($order->bill_status,[DANG_PHAT_HANG,CAP_BEN,CAUTION,CUSTOM_RELEASING,RETURN_ORDER,DA_GIAO])){
            $status = 3;
        }
        $setting = \NINACORE\Models\SettingModel::first()->toArray();
        $result = [
            'photo_shipment' => (!empty($infoCTV['avatar']))?assets_photo('user','85x85x1', $infoCTV['avatar'],'thumbs'):assets_photo('photo','85x85x2', $setting['photo'],'thumbs'),
            'infoCTV' => [
                'name' => $infoCTV['fullname'] ?? $setting['namevi'],
                'shortname' => $infoCTV['options']['shortname'] ?? $setting['options']['copyright'],
            ],
            'status' => $status,
            'id_bill' => $order->id_bill,
            'id' => $order->id,
            'id_thamchieu' => $order->id_thamchieu,
            'date_created' => Carbon::parse($order->created_at)->format('d-m-Y'),
            'order_code' => ($CodeisOrder)?$order->id_bill:$packageItem->code,
            'tracking_code' => $order->ref_code,
            'weight' => $order->cannangc,
            'country' => $order?->country?->name ?? '',
            'ship_category' => $order?->loaibuugui?->name ?? '',
            'ngaygiaohang' => $order->ngaygiaohang ? Carbon::parse($order->ngaygiaohang)->format('d-m-Y H:i A') : '',
            'ngayxuathang' => $order->ngayxuathang ? Carbon::parse($order->ngayxuathang)->format('d-m-Y H:i A') : '',
            'listPackage' => ($CodeisOrder)?$listPackage:[],
            'history' => (!empty($domain) && $domain == 'avnlogs.com')?$baseHistory:$historyTracking,
            'info_package' => $dataInfoPackage,
            'courierName' => '',
        ];

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);

    }
}