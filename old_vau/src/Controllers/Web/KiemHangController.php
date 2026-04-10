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
use NINACORE\Models\KiemHangModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Models\OrderPackageThucTeModel;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Models\KiemHangPhoto;
use NINACORE\Traits\TraitSave;
class KiemHangController extends Controller
{
    use TraitSave;
    public $com = 'kiemhang';
    public function index(Request $request,$idbill)
    {
        $this->seoPage('Kiểm hàng', null);
        if(empty($idbill)){
            return response()->redirect(url('scan'));
        }
        $orderItem = OrdersModel::where('id_bill', $idbill)->first();
        if(empty($orderItem)){
            return response()->redirect(url('scan'));
        }
        $listPackages = $orderItem->packages_thucte;
        if(empty($listPackages)){
            return response()->redirect(url('scan'));
        }
        return View::share(['com' => $this->com])->view('kiemhang.index', compact('listPackages','orderItem'));
    }
    public function api(Request $request,$method)
    {
        match ($method) {
            'load-info-kiem-hang' => $this->loadData($request),
            'delete-photo' => $this->deletePhoto($request),
            'save-kiem-hang' => $this->save($request),
            default => response()->json(['status' => 'error', 'message' => 'Method not found']),
        };
    }
    public function deletePhoto($request)
    {
        $photo_id = $request->input('id_photo');
        $kiemhang_photo = KiemHangPhoto::find($photo_id);
        if ($kiemhang_photo) {
            File::delete(upload('kiemhang', $kiemhang_photo->photo, true));
            $kiemhang_photo->delete();
            return response()->json(['status' => 'success', 'message' => 'Xóa ảnh thành công']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Ảnh không tồn tại']);
        }
    }
    public function loadData($request)
    {
        $package = OrderPackageThucTeModel::find($request->input('id'));
        $order = $package->order;
        $list_danh_sach_kiem_hang = $package->kiemhangs()->select('note as ghichu')->get()->toJson(JSON_UNESCAPED_UNICODE|JSON_HEX_QUOT);
        $list_photo_kiem_hang = $package->kiemhang_photos;
        $html = View::render('kiemhang.components.info', compact('package', 'list_danh_sach_kiem_hang','list_photo_kiem_hang','order'));
        return response()->json(['status' => 'success', 'html' => $html]);
    }
    public function save(Request $request)
    {
        $action = $request->input('action');
        $ghichu = $request->input('ghichu');
        $id_package = $request->input('id_package');
        $package = OrderPackageThucTeModel::find($id_package);
        $order = $package->order;
        if (empty($package)) {
            return response()->json(['status' => 'error', 'message' => 'Gói hàng không tồn tại']);
        }
        if(!empty($ghichu)){
            $package->kiemhangs()->delete();
            foreach($ghichu as $note){
                $package->kiemhangs()->create([
                    'id_package' => $package->id,
                    'note' => $note,
                ]);
            }
        }
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $photo) {
                $itemPhoto = $package->kiemhang_photos()->create([
                    'id_package' => $package->id,
                ]);
                $this->insertImge(KiemHangPhoto::class, $request, $photo, $itemPhoto->id, 'kiemhang', 'photo');
            }
        }
        if($action =='capnhat'){
            $order->kiemhang_status = 1;
            $order->save();
        }
        if($action =='chotbill'){
            $order->kiemhang_status = 2;
            $order->save();
        }
        return response()->json(['status' => 'success', 'message' => 'Lưu kiểm hàng thành công']);
    }
}