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

use Illuminate\Http\Request;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Models\MemberModel;
use NINACORE\Traits\TraitSave;
use NINACORE\Models\OrderPhotoModel;
use NINACORE\Models\OrderPhotoThucTeModel;
use NINACORE\Models\OrderPhotoXuatKhoModel;
use NINACORE\Models\VSVXModel;
use NINACORE\Models\UserModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Models\OrderPackageThucTeModel;
use NINACORE\Helpers\TrackingMore\Facade\TrackingMore;
use Carbon\Carbon;
use NINACORE\DatabaseCore\Capsule\Manager as DB;
class ApiOrder
{
    use TraitSave;
    public function index(Request $request, $method = '')
    {
        match ($method) {
            'get-receiver' => $this->getReceiver($request),
            'getInfoCTV' => $this->getInfoCTV($request),
            'get-ward-by-province' => $this->getWardByProvince($request),
            'get-ctv-by-sale' => $this->getCtvBySale($request),
            'get-khachhang-by-ctv' => $this->getKhachHangByCtv($request),
            'load-manager' => $this->loadManager($request),
            'lock-order' => $this->lockOrder($request),
            'fetch-data-edit-thong-tin-nguoi-gui' => $this->fetchDataEditThongTinNguoiGui($request),
            'update-thong-tin-nguoi-gui-nhan' => $this->updateThongTinNguoiGuiNhan($request),
            'fetch-info-dich-vu' => $this->fetchInfoDichVu($request),
            'update-thong-tin-dich-vu' => $this->updateThongTinDichVu($request),
            'check-vsvx' => $this->checkVSVX($request),
            'fetch-data-package-thuc-te' => $this->fetchDataPackageThucTe($request),
            'fetch-data-package-ban-dau' => $this->fetchDataPackageBanDau($request),
            'fetch-data-package-dai-ly' => $this->fetchDataPackageDaiLy($request),
            'update-can-nang-order' => $this->updateCanNangOrder($request),
            'fetch-invoice-package' => $this->fetchInvoicePackage($request),
            'khai-invoice' => $this->khaiInvoice($request),
            'khai-invoice-daily' => $this->khaiInvoiceDaiLy($request),
            'update-can-nang-xuat-kho' => $this->updateCanNangXuatKho($request),
            'fetch-invoice-package-daily' => $this->fetchInvoicePackageDaily($request),
            'update-payment' => $this->updatePayment($request),
            'chot-cuoc-ban' => $this->ChotCuocBan($request),
            'fetch-gia-ban-sale' => $this->fetchGiaBanSale($request),
            'cap-nhat-gia-sale' => $this->capNhatGiaSale($request),
            'update-status-payment' => $this->updateStatusPayment($request),
            'update-xuat-hang' => $this->updateXuatHang($request),
            'update-huy-don-hang' => $this->updateHuyDonHang($request),
            'update-xoa-don-hang' => $this->deleteDonHang($request),
            'update-tracking-history' => $this->updateTrackingHistory($request),
            'update-bill-status' => $this->updateBillStatus($request),
            'load-photo-template' => $this->loadPhotoTemplate($request),
            'load-photo-template-thucte' => $this->loadPhotoTemplateThucTe($request),
            'load-photo-template-xuatkho' => $this->loadPhotoTemplateXuatKho($request),
            'delete-photo' => $this->deletePhotoOrder($request),
            'delete-photo-thucte' => $this->deletePhotoOrderThucTe($request),
            'delete-photo-xuatkho' => $this->deletePhotoOrderXuatKho($request),
            'update-tracking' => $this->updateTracking($request),
            'view-payment' => $this->ViewPayment($request),
            'update-ghi-chu-noi-bo' => $this->updateGhiChuNoiBo($request),
            'view-notes' => $this->viewNotes($request),
            'delete-tracking-history' => $this->deleteTrackingHistory($request),
            default => json_encode(['status' => 'error', 'message' => 'Method không tồn tại']),
        };
    }
    public function deleteTrackingHistory(Request $request){
        $id = $request->input('id',null);
        \NINACORE\Models\OrderHistoryModel::where('id',$id)->delete();
        echo json_encode(['status' => 'success', 'message' => 'Xóa lịch sử vận chuyển thành công'], JSON_UNESCAPED_UNICODE);
    }
    public function viewNotes(Request $request){
        $id_order = $request->input('id_bill',null);
        $item = OrdersModel::find($id_order);
        $item_notes = $item->notes()->count();
        if($item && $item_notes > 0){
            $notes = $item->notes()->orderBy('created_at','desc')->get();
            $html = View::render('manager.compoment.notes', compact('notes'));
            echo json_encode(['status' => 'success', 'html' => $html], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không có ghi chú']);
            exit;
        }
    }
    public function updateGhiChuNoiBo(Request $request){
        $id_order = $request->input('id_order',null);
        $ghichu_noibo = $request->input('ghichunoibo',null);
        $item = OrdersModel::find($id_order);
        if($item){
            $item->notes()->create([
                'id_order' => $item->id,
                'id_user' => request()->userLogin()->id,
                'note' => $ghichu_noibo,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật ghi chú nội bộ thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function ViewPayment(Request $request){
        $id_bill = $request->input('id_bill',null);
        $type = $request->input('type',null);
        $item = OrdersModel::find($id_bill);
        if($item){
            if($type=='cuocban')
            {
                $html = View::render('manager.compoment.cuocban_payment_popup', compact('item','type'));
            }else{
                $html = View::render('manager.compoment.cuocvon_payment_popup', compact('item','type'));
            }
            header('Content-Type: text/html; charset=utf-8');
            echo $html;
            exit;
        }
    }
    public function updateTracking(Request $request){
        $id_order = $request->input('id_order',null);
        $dichvu = $request->input('dichvu',null);
        $data = $request->input('data',null);
        $tracking = $request->input('tracking',[]);
        $validItems = array_filter($tracking, function ($item) {
            return !empty($item['id_thamchieu']) && !empty($item['mathamchieu']);
        });
        $flag = false;
        if (count($validItems) === 1) {
            $flag = true;
        }
        elseif (
            count(array_unique(array_column($validItems, 'id_thamchieu'))) === 1 &&
            count(array_unique(array_column($validItems, 'mathamchieu'))) === 1
        ) {
            $flag = true;
        }
        $item = OrdersModel::find($id_order);
        if($item){
            $dichvu_data = $item->dichvu?:[];
            $dichvu = array_merge($dichvu_data, $dichvu);
            $dichvu = \Func::clean_array_values($dichvu);
            $item->dichvu = $dichvu;
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if(!empty($data['bill_status'])){
                $item->bill_status = $data['bill_status'];
                if($data['bill_status'] == DANG_PHAT_HANG){
                    $item->ngayxuathang = Carbon::now();
                    $ngaygiaodukien = $item?->getdichvu->options2['ngaygiao']?:5;
                    if($ngaygiaodukien){
                        $item->ngaygiaodukien = Carbon::now()->addDays(intval($ngaygiaodukien));
                    }
                }
                if($data['bill_status'] == DA_NHAN_HANG){
                    $item->ngaynhanhang = Carbon::now();
                }
                 if($data['bill_status'] == DA_GIAO){
                    $item->ngaygiaohang = Carbon::now();
                }
            }
            if(!empty($data['ref_code'])){
                $item->ref_code = $data['ref_code'];
            }
            if(empty($validItems)){
                $item->id_thamchieu = null;
                $item->mathamchieu = null;
                $item->trackingmore_id = null;
                $item->packages_thucte()->update(['id_thamchieu' => null, 'mathamchieu' => null,'tracking_id' => null]);
            }
            if($flag && !empty($validItems[0]['mathamchieu']) && !empty($validItems[0]['id_thamchieu'])){
                $item->id_thamchieu = $validItems[0]['id_thamchieu'];
                $item->mathamchieu = $validItems[0]['mathamchieu'];
                $trackingMoreData = TrackingMore::tracking()->createTracking(['tracking_number' => $validItems[0]['mathamchieu'], 'courier_code' => $validItems[0]['id_thamchieu'],'tracking_postal_code' => $item->info_receiver['postcode']]);
                if($trackingMoreData['meta']['code']==4101){
                    $item->trackingmore_id = $trackingMoreData['data']['id'];
                    $trackingMoreData = TrackingMore::tracking()->updateTrackingByID($trackingMoreData['data']['id'],['courier_code' => $validItems[0]['id_thamchieu']]);
                }else if($trackingMoreData['meta']['code']==200){
                    $item->trackingmore_id = $trackingMoreData['data']['id'];
                }
                $item->packages_thucte()->update(['id_thamchieu' => $item->id_thamchieu, 'mathamchieu' => $item->mathamchieu,'tracking_id' => $item->trackingmore_id]);
            }else{
                $item->id_thamchieu = null;
                $item->mathamchieu = null;
                $item->trackingmore_id = null;
                foreach($tracking as $k => $v){
                    $package = OrderPackageThucTeModel::find($v['id']);
                    if(!empty($v['mathamchieu']) && !empty($v['id_thamchieu']) && ($v['id_thamchieu'] != $package->id_thamchieu || $v['mathamchieu'] != $package->mathamchieu)){
                        $package->id_thamchieu = $v['id_thamchieu'] ?? null;
                        $package->mathamchieu = $v['mathamchieu'] ?? null;
                        $trackingMoreData = TrackingMore::tracking()->createTracking(['tracking_number' => $v['mathamchieu'], 'courier_code' => $v['id_thamchieu'],'tracking_postal_code' => $item->info_receiver['postcode']]);
                        if($trackingMoreData['meta']['code']==4101){
                            $package->tracking_id = $trackingMoreData['data']['id'];
                            $trackingMoreData = TrackingMore::tracking()->updateTrackingByID($trackingMoreData['data']['id'],['courier_code' => $validItems[0]['id_thamchieu']]);
                        }else if($trackingMoreData['meta']['code']==200){
                            $package->tracking_id = $trackingMoreData['data']['id'];
                        }
                        $package->save();
                    }
                }
            }
            $item->save();
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật mã vận đơn thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function deletePhotoOrder(Request $request){
        $id_photo = $request->input('id_photo',null);
        $id_order = $request->input('id_order',null);
        $photo = OrderPhotoModel::find($id_photo);
        if($photo){
            File::delete(upload('order', $photo->photo, true));
            $photo->delete();
            echo json_encode(['status' => 'success', 'message' => 'Xóa ảnh thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Ảnh không tồn tại']);
        }
    }
    public function deletePhotoOrderThucTe(Request $request){
        $id_photo = $request->input('id_photo',null);
        $id_order = $request->input('id_order',null);
        $photo = OrderPhotoThucTeModel::find($id_photo);
        if($photo){
            File::delete(upload('order', $photo->photo, true));
            $photo->delete();
            echo json_encode(['status' => 'success', 'message' => 'Xóa ảnh thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Ảnh không tồn tại']);
        }
    }
    public function deletePhotoOrderXuatKho(Request $request){
        $id_photo = $request->input('id_photo',null);
        $id_order = $request->input('id_order',null);
        $photo = OrderPhotoXuatKhoModel::find($id_photo);
        if($photo){
            File::delete(upload('order', $photo->photo, true));
            $photo->delete();
            echo json_encode(['status' => 'success', 'message' => 'Xóa ảnh thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Ảnh không tồn tại']);
        }
    }
    public function loadPhotoTemplate(Request $request){
        $id_order = $request->input('id_order',null);
        $item = OrdersModel::find($id_order);
        $photos = $item->photos;
        $html = View::render('vieworder.component.photospackage', compact('photos', 'item'));
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }
    public function loadPhotoTemplateThucTe(Request $request){
        $id_order = $request->input('id_order',null);
        $item = OrdersModel::find($id_order);
        $photos = $item->photos_thucte;
        $html = View::render('vieworder.component.photospackage_thucte', compact('photos', 'item'));
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }
    public function loadPhotoTemplateXuatKho(Request $request){
        $id_order = $request->input('id_order',null);
        $item = OrdersModel::find($id_order);
        $photos = $item->photos_xuatkho;
        $html = View::render('vieworder.component.photospackage_xuatkho', compact('photos', 'item'));
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }
    public function updateBillStatus(Request $request){
        $id_order = $request->input('id_order',null);
        $status = $request->input('status',null);
        $item = OrdersModel::find($id_order);
        if($item){
            $item->bill_status = $status;
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if($status == DA_GIAO){
                $item->ngaygiaohang = Carbon::now();
            }
            if($status == DANG_PHAT_HANG){
                $item->ngayxuathang = Carbon::now();
                $ngaygiaodukien = $item?->getdichvu->options2['ngaygiao']?:null;
                if($ngaygiaodukien){
                    $item->ngaygiaodukien = Carbon::now()->addDays(intval($ngaygiaodukien));
                }
            }
            $item->save();
            if(in_array($status,[MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,DUYET_XUAT_HANG,DANG_PHAT_HANG])){
                $item->history()->create([
                    'thoigian' => Carbon::now()->format('Y-m-d H:i:s'),
                    'diadiem' => $item->chinhanhnhanhang->name.', VN',
                    'trangthai' =>(!empty( $item->status->options2['title']))?$item->status->options2['title']:$item->status->name,
                    'ghichu' => '',
                    'main' => 1,
                ]);
            }
            if(in_array($status,[DA_GIAO,CAUTION,CUSTOM_RELEASING,CAP_BEN,RETURN_ORDER])){
                $item->history()->create([
                    'thoigian' => Carbon::now()->format('Y-m-d H:i:s'),
                    'diadiem' => ($item->info_receiver['state']).', '.$item->country->options2['code'],
                    'trangthai' => $item->status->options2['title']?:$item->status->name,
                    'ghichu' => '',
                    'main' => 1,
                ]);
            }
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật trạng thái đơn hàng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function updateTrackingHistory(Request $request){
        $id_order = $request->input('id_order',null);
        $thoigian = $request->input('thoigian',null);
        $diadiem = $request->input('diadiem',null);
        $trangthai = $request->input('trangthai',null);
        $ghichu = $request->input('ghichu',null);
        $listID = $request->input('listID',null);
        $history = [
            'thoigian' => $thoigian,
            'diadiem' => $diadiem,
            'trangthai' => $trangthai,
            'ghichu' => $ghichu,
        ];
        if(empty($listID)){
            $item = OrdersModel::find($id_order);
            if($item){
                if(!empty($history['thoigian']) && !empty($history['diadiem']) && !empty($history['trangthai'])){
                    $history['thoigian'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i:s',$history['thoigian'])->format('Y-m-d H:i:s');
                    $item->history()->create($history);
                    if(request()->userLogin()->hasRole(CS)){
                        $item->id_cs = request()->userLogin()->id;
                        $item->save();
                    }
                }
                echo json_encode(['status' => 'success', 'message' => 'Cập nhật lịch sử vận chuyển thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }else{
                echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
            }
        }else{
            $idList = json_decode($listID,true);
            $items = OrdersModel::whereIn('id',$idList)->get();
            foreach($items as $item){
                $newHistory = $history;
                if(!empty($newHistory['thoigian']) && !empty($newHistory['diadiem']) && !empty($newHistory['trangthai'])){
                    $newHistory['thoigian'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i:s',$newHistory['thoigian'])->format('Y-m-d H:i:s');
                    $item->history()->create($newHistory);
                    if(request()->userLogin()->hasRole(CS)){
                        $item->id_cs = request()->userLogin()->id;
                        $item->save();
                    }
                }
            }
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật lịch sử vận chuyển thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    }
    public function deleteDonHang(Request $request){
        $list_id = $request->input('list_id',[]);
        $items = OrdersModel::whereIn('id',$list_id)->get();
        foreach($items as $item){
            if(!empty($item->photo_payment_khachhang)){
                File::delete(upload('file', $item->photo_payment_khachhang, true));
            }
            if(!empty($item->photo_payment_ncc)){
                File::delete(upload('file', $item->photo_payment_ncc, true));
            }
            foreach($item->photos as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
            foreach($item->photos_xuatkho as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
            foreach($item->photos_thucte as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
            $item->packages()->delete();
            $item->packages_thucte()->delete();
            $item->packages_daily()->delete();
            $item->actions()->delete();
            $item->invoices()->delete();
            $item->invoices_daily()->delete();
            $item->history()->delete();
            $item->notes()->delete();
            $item->delete();
        }
        echo json_encode(['status' => 'success', 'message' => 'Xóa đơn hàng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function updateHuyDonHang(Request $request){
        $list_id = $request->input('list_id',[]);
        $items = OrdersModel::whereIn('id',$list_id)->get();
        foreach($items as $item){
            $item->bill_status = HUY;
            $item->save();
        }
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật trạng thái đơn hàng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function updateXuatHang(Request $request){
        $list_id = $request->input('list_id',[]);
        $items = OrdersModel::whereIn('id',$list_id)->get();
        foreach($items as $item){
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if($item->packages_thucte->isNotEmpty()){
                $item->bill_status = DANG_PHAT_HANG;
                $ngaygiaodukien = $item?->getdichvu->options2['ngaygiao']?:null;
                if($ngaygiaodukien){
                    $item->ngaygiaodukien = Carbon::now()->addDays(intval($ngaygiaodukien));
                }
                $item->ngayxuathang = Carbon::now();
                $item->save();
                $item->actions()->updateOrCreate([
                    'id_order' => $item->id,
                    'type' => request()->userLogin()->roles()->first()->name,
                ],[
                    'id_user' => request()->userLogin()->id,
                    'status' => 'Đã cập nhật',
                    'success' => 1,
                ]);
            }
        }
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật trạng thái đơn hàng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function updateStatusPayment(Request $request){
        $list_id = $request->input('list_id',[]);
        $payment_type = $request->input('payment_type',null);
        $items = OrdersModel::whereIn('id',$list_id)->get();
        foreach($items as $item){
            if($payment_type == 'khachhang'){
                $item->payment_status = DA_THANH_TOAN;
            }
            if($payment_type == 'ncc'){
                $item->payment_status_ncc = DA_THANH_TOAN_NCC;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
                $item->ketoan_success = 1;
            }
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            $item->save();
        }
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật trạng thái thanh toán thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    }
    public function fetchGiaBanSale(Request $request){
        $id_order = $request->input('order_id',null);
        $item = OrdersModel::find($id_order);
        $paymentDefault = [
            'cuocban'=>[
                'cuoc_ban' => 0,
                'vat_cuoc_ban' => 0,
                'vat_cuoc_ban_calc' => 0,
                'tong_cuoc_ban' => 0,
                'chi_phi_khac' => [],
                'bonus_kh' =>0,
                'ghi_chu_hhkh' => '',
                'ma_debit' => '',
                'tong_chi_phi' => 0,
                'tong_vat' => 0,
            ],
            'cuocvon' => [
                'cuoc_von' => 0,
                'vat_cuoc_von' => 0,
                'vat_cuoc_von_calc' => 0,
                'tong_cuoc_von' => 0,
                'phi_noi_bo' => 0,
                'ghi_chu' => '',
                'chi_phi_khac' => [],
                'phi_chi_ho' => [],
                'tong_chi_phi' => 0,
                'tong_vat' => 0,
            ],
            'phantram_hhkd' => floatval($item->sale->options['hoahong']?:0),
            'tien_hhkd' => 0,
            'loi_nhuan_bandau' => 0,
            'vat_loi_nhuan' => floatval($item->sale->options['vat_loinhuan']?:0),
            'vat_loi_nhuan_calc' => 0,
            'loi_nhuan_thuc_te' => 0,
            'loi_nhuan_sau_cung' => 0,
            'ty_suat' => 0,
        ];
        $payment = $item->payment?:[];
        $payment = \Func::clean_array_values(array_merge($paymentDefault, $payment));
        if($item){
            $data = ['payment' => $payment];
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function capNhatGiaSale(Request $request){
        $id_order = $request->input('order_id',null);
        $paymentRaw = $request->input('payment',null);
        $item = OrdersModel::find($id_order);
        if($item){
            $payment = json_decode($paymentRaw,true);
            $payment = json_decode($paymentRaw,true);
            $payment['cuocban']['don_gia'] = Func::convert_doubleval($payment['cuocban']['don_gia']);
            $payment['cuocban']['ppxd_calc'] = Func::convert_doubleval($payment['cuocban']['ppxd_calc']);
            $payment['cuocban']['vat_calc'] = Func::convert_doubleval($payment['cuocban']['vat_calc']);
            $payment['cuocban']['tong_cuoc_ban_dau'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_ban_dau']);
            $payment['cuocban']['tong_cuoc_ban'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_ban']);
            $payment['cuocban']['total_hhkh'] = Func::convert_doubleval($payment['cuocban']['total_hhkh']);
            $payment['cuocban']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocban']['total_chi_phi_khac']);
            $payment['cuocban']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_truoc_vat']);
            $payment['cuocban']['tong_cuoc'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc']);
            $payment['cuocban']['tong_vat'] = Func::convert_doubleval($payment['cuocban']['tong_vat']);
            foreach($payment['cuocban']['chi_phi_khac'] as $k => &$cuocban){
                foreach($cuocban as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocban[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            foreach($payment['cuocban']['hh_khach_hang'] as $k => &$cuocban){
                foreach($cuocban as $kk => &$vv){
                    if(in_array($kk,['so_tien'])){
                        $cuocban[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }

            $payment['cuocvon']['don_gia'] = Func::convert_doubleval($payment['cuocvon']['don_gia']);
            $payment['cuocvon']['ppxd_calc'] = Func::convert_doubleval($payment['cuocvon']['ppxd_calc']);
            $payment['cuocvon']['vat_calc'] = Func::convert_doubleval($payment['cuocvon']['vat_calc']);
            $payment['cuocvon']['tong_cuoc_von'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc_von']);
            $payment['cuocvon']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocvon']['total_chi_phi_khac']);
            $payment['cuocvon']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc_truoc_vat']);
            $payment['cuocvon']['tong_cuoc'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc']);
            $payment['cuocvon']['tong_vat'] = Func::convert_doubleval($payment['cuocvon']['tong_vat']);
            $payment['cuocvon']['net_sale'] = Func::convert_doubleval($payment['cuocvon']['net_sale']);
            $payment['cuocvon']['bonus_sale'] = Func::convert_doubleval($payment['cuocvon']['bonus_sale']);
            foreach($payment['cuocvon']['chi_phi_khac'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            foreach($payment['cuocvon']['phi_chi_ho'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }

            $payment['cuocvoncongty']['don_gia'] = Func::convert_doubleval($payment['cuocvoncongty']['don_gia']);
            $payment['cuocvoncongty']['ppxd_calc'] = Func::convert_doubleval($payment['cuocvoncongty']['ppxd_calc']);
            $payment['cuocvoncongty']['vat_calc'] = Func::convert_doubleval($payment['cuocvoncongty']['vat_calc']);
            $payment['cuocvoncongty']['tong_cuoc_von'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc_von']);
            $payment['cuocvoncongty']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocvoncongty']['total_chi_phi_khac']);
            $payment['cuocvoncongty']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc_truoc_vat']);
            $payment['cuocvoncongty']['tong_cuoc'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc']);
            $payment['cuocvoncongty']['tong_vat'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_vat']);
            $payment['cuocvoncongty']['net_sale'] = Func::convert_doubleval($payment['cuocvoncongty']['net_sale']);
            $payment['cuocvoncongty']['bonus_sale'] = Func::convert_doubleval($payment['cuocvoncongty']['bonus_sale']);
            foreach($payment['cuocvoncongty']['chi_phi_khac'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            $payment['loi_nhuan'] = Func::convert_doubleval($payment['loi_nhuan']);
            $payment['ty_suat'] = round($payment['ty_suat'],2);
            $item->payment = \Func::clean_array_values($payment);
            $item->payment_status = DA_NHAP_CUOC_BAN;
            $item->sale_success = 1;
            $item->save();
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật thông tin cước bán thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function ChotCuocBan(Request $request){
        $id = $request->input('id',null);
        $item = OrdersModel::find($id);
        if($item){
            $item->payment_status = DA_CHOT_CUOC_BAN;
            $item->payment_success = 1;
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
                $item->ketoan_success = 1;
            }
            if(request()->userLogin()->hasRole(SALE)){
                $item->sale_success = 1;
            }
            $item->save();
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 1,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Đã chốt cước bán thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function updatePayment(Request $request){
        $id = $request->input('id',null);
        $paymentRaw = $request->input('payment',null);
        $re_weight = $request->input('re_weight','');
        $data = $request->input('data', []);
        $file_khachhang = $request->file('file-khachhang', null);
        $file_ncc = $request->file('file-ncc', null);
        $item = OrdersModel::find($id);
        if($item){
            $payment = json_decode($paymentRaw,true);
            $payment['cuocban']['don_gia'] = Func::convert_doubleval($payment['cuocban']['don_gia']);
            $payment['cuocban']['ppxd_calc'] = Func::convert_doubleval($payment['cuocban']['ppxd_calc']);
            $payment['cuocban']['vat_calc'] = Func::convert_doubleval($payment['cuocban']['vat_calc']);
            $payment['cuocban']['tong_cuoc_ban_dau'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_ban_dau']);
            $payment['cuocban']['tong_cuoc_ban'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_ban']);
            $payment['cuocban']['total_hhkh'] = Func::convert_doubleval($payment['cuocban']['total_hhkh']);
            $payment['cuocban']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocban']['total_chi_phi_khac']);
            $payment['cuocban']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc_truoc_vat']);
            $payment['cuocban']['tong_cuoc'] = Func::convert_doubleval($payment['cuocban']['tong_cuoc']);
            $payment['cuocban']['tong_vat'] = Func::convert_doubleval($payment['cuocban']['tong_vat']);
            foreach($payment['cuocban']['chi_phi_khac'] as $k => &$cuocban){
                foreach($cuocban as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocban[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            foreach($payment['cuocban']['hh_khach_hang'] as $k => &$cuocban){
                foreach($cuocban as $kk => &$vv){
                    if(in_array($kk,['so_tien'])){
                        $cuocban[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }

            $payment['cuocvon']['don_gia'] = Func::convert_doubleval($payment['cuocvon']['don_gia']);
            $payment['cuocvon']['ppxd_calc'] = Func::convert_doubleval($payment['cuocvon']['ppxd_calc']);
            $payment['cuocvon']['vat_calc'] = Func::convert_doubleval($payment['cuocvon']['vat_calc']);
            $payment['cuocvon']['tong_cuoc_von'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc_von']);
            $payment['cuocvon']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocvon']['total_chi_phi_khac']);
            $payment['cuocvon']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc_truoc_vat']);
            $payment['cuocvon']['tong_cuoc'] = Func::convert_doubleval($payment['cuocvon']['tong_cuoc']);
            $payment['cuocvon']['tong_vat'] = Func::convert_doubleval($payment['cuocvon']['tong_vat']);
            $payment['cuocvon']['net_sale'] = Func::convert_doubleval($payment['cuocvon']['net_sale']);
            $payment['cuocvon']['bonus_sale'] = Func::convert_doubleval($payment['cuocvon']['bonus_sale']);
            foreach($payment['cuocvon']['chi_phi_khac'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            foreach($payment['cuocvon']['phi_chi_ho'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }

            $payment['cuocvoncongty']['don_gia'] = Func::convert_doubleval($payment['cuocvoncongty']['don_gia']);
            $payment['cuocvoncongty']['ppxd_calc'] = Func::convert_doubleval($payment['cuocvoncongty']['ppxd_calc']);
            $payment['cuocvoncongty']['vat_calc'] = Func::convert_doubleval($payment['cuocvoncongty']['vat_calc']);
            $payment['cuocvoncongty']['tong_cuoc_von'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc_von']);
            $payment['cuocvoncongty']['total_chi_phi_khac'] = Func::convert_doubleval($payment['cuocvoncongty']['total_chi_phi_khac']);
            $payment['cuocvoncongty']['tong_cuoc_truoc_vat'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc_truoc_vat']);
            $payment['cuocvoncongty']['tong_cuoc'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_cuoc']);
            $payment['cuocvoncongty']['tong_vat'] = Func::convert_doubleval($payment['cuocvoncongty']['tong_vat']);
            $payment['cuocvoncongty']['net_sale'] = Func::convert_doubleval($payment['cuocvoncongty']['net_sale']);
            $payment['cuocvoncongty']['bonus_sale'] = Func::convert_doubleval($payment['cuocvoncongty']['bonus_sale']);
            foreach($payment['cuocvoncongty']['chi_phi_khac'] as $k => &$cuocvon){
                foreach($cuocvon as $kk => &$vv){
                    if(in_array($kk,['so_tien','vat','tong_tien'])){
                        $cuocvon[$kk] = Func::convert_doubleval($vv);
                    }
                }
            }
            $payment['loi_nhuan'] = Func::convert_doubleval($payment['loi_nhuan']);
            $payment['ty_suat'] = round($payment['ty_suat'],2);
            $item->re_weight = $re_weight;
            $item->payment = \Func::clean_array_values($payment);
            
            if(request()->userLogin()->hasRole(MANAGER)){
                $item->id_manager = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
                $item->ketoan_success = 1;
            }
            if(request()->userLogin()->hasRole(SALE)){
                $item->payment_status = DA_NHAP_CUOC_BAN;
                $item->sale_success = 1;
            }
            if(!empty($data)){
                $item->payment_status = $data['payment_status'];
                $item->payment_status_ncc = $data['payment_status_ncc'];
                $item->hoadon_khachhang = $data['hoadon_khachhang'];
                $item->hoadon_ncc = $data['hoadon_ncc'];
                if($data['payment_status_ncc'] == DA_THANH_TOAN_NCC){
                    $item->payment_ncc_ngaythanhtoan = Carbon::now();
                }
                if($data['payment_status'] == DA_THANH_TOAN){
                    $item->payment_khachhang_ngaythanhtoan = Carbon::now();
                }
            }
            $item->save();
            if(!empty($file_khachhang)){
                $this->insertImge(OrdersModel::class, $request, $file_khachhang, $item->id, 'file', 'photo_payment_khachhang');
            }
            if(!empty($file_ncc)){
                $this->insertImge(OrdersModel::class, $request, $file_ncc, $item->id, 'file', 'photo_payment_ncc');
            }
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật thông tin thanh toán thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function fetchDataPackageDaiLy(Request $request){
        $id = $request->input('id_order',null);
        $item = OrdersModel::find($id);
        if($item){
            $data = \Func::clean_array_values([
                'package' => $item->packages_daily->isNotEmpty() ? $item->packages_daily : $item->packageorder,
                'dim' => $item->dim_daily?:request()->dimxuatkho(),
            ]);
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function khaiInvoice(Request $request){
        $id_order = $request->input('order_id',null);
        $invoice = $request->input('invoice',null);
        $data_invoice = json_decode($invoice,true);
        $itemOrder = OrdersModel::find($id_order);
        if(!empty($itemOrder)){
            $itemOrder->invoices()->delete();
        }
        foreach($data_invoice as $k => $v){
            unset($v['package_code']);
            unset($v['id']);
            unset($v['updated_at']);
            unset($v['created_at']);
            $v['id_order'] = $itemOrder->id;
            $itemOrder->invoices()->create($v);
        }

        $itemOrder->actions()->updateOrCreate([
            'id_order' => $itemOrder->id,
            'type' => request()->userLogin()->roles()->first()->name,
        ],[
            'id_user' => request()->userLogin()->id,
            'status' => 'Đã cập nhật',
            'success' => 0,
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Khai hàng hóa thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function khaiInvoiceDaiLy(Request $request){
        $id_order = $request->input('order_id',null);
        $invoice = $request->input('invoice',null);
        $data_invoice = json_decode($invoice,true);
        $itemOrder = OrdersModel::find($id_order);
        if(!empty($itemOrder)){
            $itemOrder->invoices_daily()->delete();
        }
        foreach($data_invoice as $k => $v){
            unset($v['package_code']);
            unset($v['id']);
            unset($v['updated_at']);
            unset($v['created_at']);
            $v['id_order'] = $itemOrder->id;
            $itemOrder->invoices_daily()->create($v);
        }
        $itemOrder->actions()->updateOrCreate([
            'id_order' => $itemOrder->id,
            'type' => request()->userLogin()->roles()->first()->name,
        ],[
            'id_user' => request()->userLogin()->id,
            'status' => 'Đã cập nhật',
            'success' => 0,
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Khai hàng hóa nhà cung ứng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function fetchInvoicePackage(Request $request){
        $id_order = $request->input('id_order',null);
        $item = OrdersModel::find($id_order);
        $dataResult = \Func::clean_array_values($item->invoices->toArray());
        echo json_encode(['status' => 'success', 'data' => $dataResult], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function fetchInvoicePackageDaily(Request $request){
        $id_order = $request->input('id_order',null);
        $item = OrdersModel::find($id_order);
        $invoices = $item->invoices_daily?:$item->invoices;
        $dataResult = \Func::clean_array_values($invoices->toArray());
        echo json_encode(['status' => 'success', 'data' => $dataResult], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public function updateCanNangXuatKho(Request $request){
        $id_order = $request->input('id_order',null);
        $dichvu = $request->input('dichvu',null);
        $data = $request->input('data',null);
        $package = $request->input('package',null);
        $files_xuatkho = $request->file('files_xuatkho', null);
        $removeID = $request->input('file_remove', null);
        $item = OrdersModel::find($id_order);
        if($item){
            $dichvu = $item->dichvu ?? [];
            $dichvu  = array_merge($dichvu,$dichvu);
            $this->UpdateUser($item);
            if(!empty($files_xuatkho)){
                foreach($files_xuatkho as $file){
                    $itemPhoto = $item->photos_xuatkho()->create([
                        'id_order' => $item->id,
                    ]);
                    $this->insertImge(OrderPhotoXuatKhoModel::class, $request, $file, $itemPhoto->id, 'order', 'photo');
                }
            }
            $item->dim_xuatkho = $data['dim_xuatkho'];
            $item->dichvu = Func::clean_array_values($dichvu);
            $item->save();
            $package = $this->updateCanNang($package,$data['dim_xuatkho']);
            foreach($package as $k => $v){
                $v['id_order'] = $item->id;
                $v['id'] = $v['id'] ?: null;
                if(empty($v['code'])){
                    $v['code'] = \NINACORE\Models\OrderPackageDaiLyModel::generateOrderCode($item->id_bill);
                }
                $checkCode = \NINACORE\Models\OrderPackageDaiLyModel::where('code',$v['code'])->where('id_order',$v['id_order'])->first();
                if(empty($checkCode->id)){
                    $v['code'] = \NINACORE\Models\OrderPackageDaiLyModel::generateOrderCode($item->id_bill);
                    $v['id'] = null;
                }
                if(!empty($removeID)){
                    $listID = explode(',',$removeID);
                    $item->packages_daily()->whereIn('id',$listID)->delete();
                }
                $item->packages_daily()->updateOrCreate(['id'=>$v['id'],'code'=>$v['code'],'id_order'=>$v['id_order']],$v);
            }
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật cân nặng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    protected function UpdateUser($item){
        if(request()->userLogin()->hasRole(KETOAN)){
            $item->id_ketoan = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(MANAGER)){
            $item->id_manager = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(OPS)){
            $item->id_ops = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(CS)){
            $item->id_cs = request()->userLogin()->id;
        }
        
        return $item;
    }
    public function updateCanNangOrder(Request $request){
        $id_order = $request->input('id_order',null);
        $type = $request->input('type',null);
        $dichvu = $request->input('dichvu',null);
        $data = $request->input('data',null);
        $package = $request->input('package',null);
        $files = $request->file('files', null);
        $files_thucte = $request->file('files_thucte', null);
        $removeID_thucte = $request->input('file_remove_thucte', null);
        $removeID_bandau = $request->input('file_remove_bandau', null);
        $item = OrdersModel::find($id_order);
        if($item){
            $dichvu = $item->dichvu ?? [];
            $dichvu  = array_merge($dichvu,$dichvu);
            $this->UpdateUser($item);
            if(!empty($files)){
                foreach($files as $file){
                    $itemPhoto = $item->photos()->create([
                        'id_order' => $item->id,
                    ]);
                    $this->insertImge(OrderPhotoModel::class, $request, $file, $itemPhoto->id, 'order', 'photo');
                }
            }
            if(!empty($files_thucte)){
                foreach($files_thucte as $file){
                    $itemPhoto = $item->photos_thucte()->create([
                        'id_order' => $item->id,
                    ]);
                    $this->insertImge(OrderPhotoThucTeModel::class, $request, $file, $itemPhoto->id, 'order', 'photo');
                }
            }
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if($type=='update-cannang-bandau'){
                $item->dim = $data['dim'];
                $item->dichvu = Func::clean_array_values($dichvu);
                $item->save();
                $package = $this->updateCanNang($package,$data['dim']);
                foreach($package as $k => $v){
                    $v['id_order'] = $item->id;
                    $v['id'] = $v['id'] ?: null;
                    if(empty($v['code'])){
                        $v['code'] = \NINACORE\Models\OrderPackageModel::generateOrderCode($item->id_bill);
                    }
                    if(!empty($removeID_bandau)){
                        $listID_bandau = explode(',',$removeID_bandau);
                        $item->packages()->whereIn('id',$listID_bandau)->delete();
                    }
                    $item->packages()->updateOrCreate(['id'=>$v['id'],'code'=>$v['code'],'id_order'=>$v['id_order']],$v);
                }
            }
            if($type=='update-cannang-thucte'){
                $item->dim_thucte = $data['dim_thucte'];
                $item->dichvu = Func::clean_array_values($dichvu);
                $item->save();
                $package = $this->updateCanNang($package,$data['dim_thucte']);
                foreach($package as $k => $v){
                    $v['id_order'] = $item->id;
                    $v['id'] = (int)$v['id'] ?: null;
                    if(empty($v['code'])){
                        $v['code'] = \NINACORE\Models\OrderPackageThucTeModel::generateOrderCode($item->id_bill);
                    }
                    $checkCode = \NINACORE\Models\OrderPackageThucTeModel::where('code',$v['code'])->where('id_order',$v['id_order'])->first();
                    if(empty($checkCode->id)){
                        $v['code'] = \NINACORE\Models\OrderPackageThucTeModel::generateOrderCode($item->id_bill);
                        $v['id'] = null;
                    }
                    if(!empty($removeID_thucte)){
                        $listID_thucte = explode(',',$removeID_thucte);
                        $item->packages_thucte()->whereIn('id',$listID_thucte)->delete();
                    }
                    $item->packages_thucte()->updateOrCreate(['id'=>$v['id'],'code'=>$v['code'],'id_order'=>$v['id_order']],$v);
                }
            }
            $item->actions()->updateOrCreate([
                'id_order' => $item->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật cân nặng thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    protected function updateCanNang($package,$dim){
         if(!empty($package)){
            foreach($package as $k => $vs){
                $v = $vs;
                $v_weight = (float)$v['length'] * (float)$v['width'] * (float)$v['height'] / $dim;
                $c_weight = max($v_weight, (float)$v['g_weight']);
                if($c_weight < 21){
                    $flood = ceil($c_weight / 0.5) * 0.5;
                    $c_weight = $flood;
                }else{
                    $c_weight = ceil($c_weight);
                }
                $package[$k]['c_weight'] = round($c_weight, 3);
                $package[$k]['v_weight'] = round($v_weight, 3);
            }
        }
        return $package;
    }
    public function fetchDataPackageBanDau(Request $request){
        $id = $request->input('id_order',null);
        $item = OrdersModel::find($id);
        if($item){
            $data = \Func::clean_array_values([
                'package' => $item->packages,
                'dim' => $item->dim,
            ]);
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }   
    public function fetchDataPackageThucTe(Request $request){
        $id = $request->input('id_order',null);
        $item = OrdersModel::find($id);
        if($item){
            $data = \Func::clean_array_values([
                'package' => $item->packages_thucte->isNotEmpty() ? $item->packages_thucte : $item->packages,
                'dim' => (!empty($item->dim_thucte))?$item->dim_thucte:(!empty($item->dim)?$item->dim:request()->dim()),
            ]);
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function updateThongTinDichVu(Request $request){
        $id_order = $request->input('id_order',null);
        $dichvu = $request->input('dichvu',[]);
        $data = $request->input('data',[]);
        $item = OrdersModel::find($id_order);
        $oldDichVu = $item->dichvu ?? [];
        $dichvu = array_merge($oldDichVu,$dichvu);
        $last_update_info = [
            'id_user' => request()->userLogin()->id,
            'time' => Carbon::now()->timezone('Asia/Ho_Chi_Minh'),
        ];
        if($item){
            $item->dichvu = Func::clean_array_values($dichvu);
            $item->last_update_dichvu = $last_update_info;
            foreach($data as $k => $v){
                $item->$k = $v;
            }
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if($item->save()){
                $item->actions()->updateOrCreate([
                    'id_order' => $item->id,
                    'type' => request()->userLogin()->roles()->first()->name,
                ],[
                    'id_user' => request()->userLogin()->id,
                    'status' => 'Đã cập nhật',
                    'success' => 1,
                ]);
                echo json_encode(['status' => 'success', 'message' => 'Cập nhật thông tin dịch vụ thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function fetchInfoDichVu(Request $request){
        $id = $request->input('id_order',null);
        $item = OrdersModel::find($id);
        if($item){
            $data = \Func::clean_array_values([
                'dichvu' => $item->dichvu ?? [],
            ]);
            $data['dichvu']['id_cs'] = $item->id_cs;
            $data['dichvu']['id_ops'] = $item->id_ops;
            $data['dichvu']['id_ketoan'] = $item->id_ketoan;
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function checkVSVX(Request $request){
        $code = $request->input('code',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $item = VSVXModel::where('code',$code)->where('id_dichvu',$id_dichvu)->first();
        if($item){
            echo json_encode(['status' => 'success','code'=>1]);
        }else{
            echo json_encode(['status' => 'error', ]);
        }
    }
    public function updateThongTinNguoiGuiNhan(Request $request){
        $id_order = $request->input('id_order',null);
        $sender = $request->input('sender',[]);
        $receiver = $request->input('receiver',[]);
        $last_update_info = [
            'id_user' => request()->userLogin()->id,
            'time' => Carbon::now(),
        ];
        $item = OrdersModel::find($id_order);
        if($item){
            $item->info_sender = Func::clean_array_values($sender);
            $item->info_receiver = Func::clean_array_values($receiver);
            $item->last_update_info = $last_update_info;
            if(request()->userLogin()->hasRole(CS)){
                $item->id_cs = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(OPS)){
                $item->id_ops = request()->userLogin()->id;
            }
            if(request()->userLogin()->hasRole(KETOAN)){
                $item->id_ketoan = request()->userLogin()->id;
            }
            if($item->save()){
                $item->actions()->updateOrCreate([
                    'id_order' => $item->id,
                    'type' => request()->userLogin()->roles()->first()->name,
                ],[
                    'id_user' => request()->userLogin()->id,
                    'status' => 'Đã cập nhật',
                    'success' => 0,
                ]);
                echo json_encode(['status' => 'success', 'message' => 'Cập nhật thông tin người gửi/nhận thành công'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function fetchDataEditThongTinNguoiGui(Request $request){
        $idOrder = $request->input('id_order',null);
        $item = OrdersModel::find($idOrder);
        if($item){
            $data = \Func::clean_array_values([
                'info_sender' => $item->info_sender ?? [],
                'info_receiver' => $item->info_receiver ?? [],
            ]);
            echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
        }
    }
    public function lockOrder(Request $request)
    {
        $id = $request->input('id');
        if ($id) {
            $orderItem = OrdersModel::find($id);
            if ($orderItem) {
                if ($orderItem->lock_order == 0) {
                    $orderItem->lock_order = 1;
                    $orderItem->save();
                    echo json_encode(['status' => 'success', 'message' => 'Khóa xử lí đơn hàng thành công']);
                } else {
                    $orderItem->lock_order = 0;
                    $orderItem->save();
                    echo json_encode(['status' => 'success', 'message' => 'Mở khóa xử lí đơn hàng thành công']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tồn tại']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function getKhachHangByCtv(Request $request)
    {
        $id_ctv = $request->input('id_ctv',null);
        $getCongTacVien = \Func::mergeOptionsIntoArray(UserModel::find($id_ctv)->toArray());
        $getCongTacVien['type'] = 'ctv';
        $data = \Func::mergeOptionsIntoArray(
            MemberModel::where('type','sender')->where('id_ctv',$id_ctv)->get()->map(function($item) use ($getCongTacVien) {
                $item->dim = $getCongTacVien['dim'] ?? request()->dim();
                return $item;
            })->toArray()
        );
        $result = [$getCongTacVien,...$data];
        if ($result) {
            echo json_encode(['status' => 'success', 'data' => \Func::clean_array_values($result),'uuid'=> $getCongTacVien['uuid']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Không có dữ liệu.']);
        }
    }
    public function getReceiver(Request $request)
    {
       $id_sale = $request->input('id_sale');
       $id_ctv = $request->input('id_ctv');
       $id_khachhang = $request->input('id_customer');
       $data = \Func::mergeOptionsIntoArray(MemberModel::whereType('receiver')->where('id_sale', $id_sale)
                ->when(!empty($id_ctv), function($query) use ($id_ctv){
                    $query->where('id_ctv', $id_ctv);
                })
                ->when(!empty($id_khachhang), function($query) use ($id_khachhang){
                    $query->where('id_khachhang', $id_khachhang);
                })
                ->orderBy('id', 'desc')->get()->map(function($item){
                    $item->company = $item->fullname ?? '';
                    return $item;
                })->toArray());
       if($data){
            echo json_encode(['status' => 'success', 'data' => \Func::clean_array_values($data)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
       }else{
            echo json_encode(['status' => 'error', 'message' => 'Không có dữ liệu']);
       }
    }
    public function getInfoCTV(Request $request){
        $id = $request->input('id_ctv');
        $loaitaikhoan = $request->input('loaitaikhoan','ctv');
        if($id){
            if($loaitaikhoan == 'ctv'){
                $ctvItem = \Func::mergeOptionsIntoArray(UserModel::find($id)->toArray());
            }else{
                $ctvItem = \Func::mergeOptionsIntoArray(MemberModel::find($id)->toArray());
                $getDIM = UserModel::find($ctvItem['id_ctv']);
                $ctvItem['dim'] = $getDIM->options['dim'] ?? request()->dim();
            }
            $data['company'] = $ctvItem['fullname'] ?? '';
            $data['phone'] = $ctvItem['phone'] ?? '';
            $data['email'] = $ctvItem['email'] ?? '';
            $data['address'] = $ctvItem['address'] ?? '';
            $data['province_id'] = $ctvItem['id_province'] ?? '';
            $data['ward_id'] = $ctvItem['id_ward'] ?? '';
            $data['fullname'] = $ctvItem['tenlienhe'] ?? '';
            $data['country'] = 'VIET NAM';
            $data['id'] = $id;
            $data['type'] = $loaitaikhoan;
            $data['dim'] = $ctvItem['dim'] ?? request()->dim();
            if($data){
                echo json_encode(['status' => 'success', 'data' => \Func::clean_array_values($data)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }else{
                echo json_encode(['status' => 'error', 'message' => 'Cộng tác viên không tồn tại']);
            }
        }else{
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function getWardByProvince(Request $request)
    {
        $id_province = $request->input('id_province');
        if ($id_province) {
            $wardItems = \NINACORE\Models\WardModel::where('parent_code', $id_province)->orderBy('id', 'asc')->get()->toArray();
            echo json_encode(['status' => 'success', 'data' => \Func::clean_array_values($wardItems)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function getCtvBySale(Request $request)
    {
        $id_sale = $request->input('id_sale');
        if ($id_sale) {
            $saleItem = UserModel::find($id_sale);
            if ($saleItem) {
                $ctvItems = \Func::mergeOptionsIntoArray(
                    $saleItem->congTacVien()->orderBy('id', 'desc')->get()->toArray()
                );
                echo json_encode(['status' => 'success', 'data' => \Func::clean_array_values($ctvItems)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Nhân viên không tồn tại']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function loadManager(Request $request)
    {
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-xu-ly')->orderBy('numb', 'asc')->get()->pluck('id')->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $keyword = $request->input('keywords', null);
        $fromdate = $request->input('fromdate', Carbon::now()->subMonth()->format('d/m/Y'));
        $todate = $request->input('todate', Carbon::now()->format('d/m/Y'));
        $bill_status = $request->input('idbillstatus', null);
        $id_dichvu = $request->input('id_dichvu', null);
        $id_chinhanh = $request->input('id_chinhanh', null);
        $id_daily = $request->input('id_daily', null);
        $id_sale = $request->input('id_sale', null);
        $id_ctv = $request->input('id_ctv', null);
        $id_congno = $request->input('id_congno', null);
        $id_taihang = $request->input('id_taihang', null);
        $payment_khachhang = $request->input('payment_khachhang', null);
        $payment_ncc = $request->input('payment_ncc', null);
        $start = $request->input('start');
        $length = $request->input('length');
        $kiemhang = $request->input('kiemhang', null);
        $query = OrdersModel::query()
            ->when(!empty($fromdate), function($q) use ($fromdate){
                $q->whereDate('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromdate)->startOfDay());
            })
            ->when(!empty($todate), function($q) use ($todate){
                $q->whereDate('created_at','<=',Carbon::createFromFormat('d/m/Y',$todate)->endOfDay());
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
            ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(dichvu, '$.id_dichvu')) = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(dichvu, '$.id_daily')) = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(dichvu, '$.id_chinhanh_nhanhang')) = ?", [$id_chinhanh]);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })
            ->when(request()->userLogin()->hasRole(CTV), function($q){
                $q->where('id_ctv', request()->userLogin()->id);
            })
            ->when(request()->userLogin()->hasRole(SALE), function($q){
                $q->where('id_sale', request()->userLogin()->id);
            })
            ->when(!empty($id_congno), function($q) use ($id_congno){
                $q->whereHas('congnos', function($q2) use ($id_congno){
                    $q2->where('congno.id', $id_congno);
                });
            })
            ->when($kiemhang==0, function($q) use ($kiemhang){
                $q->where('kiemhang_status', 0);
            })
            ->when($kiemhang>0, function($q) use ($kiemhang){
                $q->where('kiemhang_status', $kiemhang);
            })
            ->when(!empty($id_taihang), function($q) use ($id_taihang){
                $q->whereHas('taihangs', function($q2) use ($id_taihang){
                    $q2->where('packages.id', $id_taihang);
                });
            })
            ->when(!empty($keyword), function($query) use ($keyword){
                $query->where(function($q) use ($keyword){
                    $q->where('id_bill', $keyword)
                    ->orWhere('ref_code', $keyword)
                    ->orWhereHas('country', function($q) use ($keyword){
                        $q->where('namevi', 'like', '%' . trim($keyword) . '%');
                    })
                    ->orWhereHas('sale', function($q) use ($keyword){
                        $q->where('fullname', 'like', '%' . trim($keyword) . '%');
                    })
                    ->when(request()->userLogin()->hasAnyRole([ADMIN, CS, OPS, MANAGER, KETOAN]),function($q) use ($keyword){
                        $q->orWhereHas('ctv', function($q2) use ($keyword){
                            $q2->where('fullname', 'like', '%' . trim($keyword) . '%')
                            ->orWhere('code', 'like', '%' . trim($keyword) . '%');
                        });
                        $q->orWhereHas('sale', function($q3) use ($keyword){
                            $q3->where('fullname', 'like', '%' . trim($keyword) . '%')
                            ->orWhere('code', 'like', '%' . trim($keyword) . '%');
                        });
                    })
                    ->when(request()->userLogin()->hasAnyRole([SALE]),function($q) use ($keyword){
                        $q->orWhereHas('ctv', function($q2) use ($keyword){
                            $q2->where('fullname', 'like', '%' . trim($keyword) . '%')
                            ->orWhere('code', 'like', '%' . trim($keyword) . '%');
                        });
                    })
                    ->orWhere(DB::raw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(info_sender, '$.company')) USING utf8mb4)"), 'like', '%' . trim($keyword) . '%')
                    ->orWhere(DB::raw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(info_sender, '$.fullname')) USING utf8mb4)"), 'like', '%' . trim($keyword) . '%')
                    ->orWhere(DB::raw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(info_receiver, '$.tenlienhe')) USING utf8mb4)"), 'like', '%' . trim($keyword) . '%')
                    ->orWhere(DB::raw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(info_receiver, '$.postcode')) USING utf8mb4)"), 'like', '%' . trim($keyword) . '%')
                    ->orWhere(DB::raw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(info_receiver, '$.company')) USING utf8mb4)"), 'like', '%' . trim($keyword) . '%');
                });
            });
        $dataClone = clone $query;
        
        $pickupStatus['all'] = $dataClone->count();
        $statusCounts = $dataClone
            ->reorder()
            ->select('bill_status', DB::raw('COUNT(*) as total'))
            ->groupBy('bill_status')
            ->get()
            ->mapWithKeys(fn($row) => ["key_{$row->bill_status}" => $row->total])
            ->toArray();
        
        array_merge($statusCounts, $pickupStatus);
        $statusCounts = array_merge($pickupStatus, $statusCounts);

        $query->when(!empty($bill_status), function($q) use ($bill_status){
            $q->where('bill_status', $bill_status);
        });
        $recordsFiltered = $query->count();
        $query->skip($start)->take($length);
        $dataOrder = $query->orderBy('created_at', 'desc')->get();
        $recordsTotalQuery = OrdersModel::query();
        if (!request()->userLogin()->hasAnyRole([ADMIN, MANAGER])) {
            $userId = request()->userLogin()->id;
            $recordsTotalQuery->where(function ($q) use ($userId) {
                if (request()->userLogin()->hasRole(CTV)) {
                    $q->orWhere('id_ctv', $userId);
                }
                if (request()->userLogin()->hasRole(SALE)) {
                    $q->orWhere('id_sale', $userId);
                }
            });
        }

        $recordsTotal = $recordsTotalQuery->count();
        $data = [];
        foreach($dataOrder as $key => $v){
            $data[] = [
                'DT_RowId' => 'row_' . $v->id,
                'stt' =>View::render('manager.compoment.stt', ['stt' => ($start+$key + 1),'id'=>$v->id]),
                'id_bill' => View::render('manager.compoment.idbill', ['item'=>$v]),
                'tenkhachhang' => View::render('manager.compoment.tenkhachhang', ['item'=>$v]),
                'trangthaixuly' => View::render('manager.compoment.trangthaixuly', ['item'=>$v]),
                'tencongty' => View::render('manager.compoment.tencongty', ['item'=>$v]),
                'tencongty_nguoigui' => View::render('manager.compoment.tencongty_nguoigui', ['item'=>$v]),
                'diachi_nguoinhan' => View::render('manager.compoment.diachi_nguoinhan', ['item'=>$v]),
                'nuocden' => View::render('manager.compoment.nuocden', ['item'=>$v]),
                'loaihang' => View::render('manager.compoment.loaihang', ['item'=>$v]),
                'cannangtinhphi' => View::render('manager.compoment.cannangtinhphi', ['item'=>$v]),
                'cannanghangxuat' => View::render('manager.compoment.cannanghangxuat', ['item'=>$v]),
                'dichvu' => View::render('manager.compoment.dichvu', ['item'=>$v]),
                'ghichu' => View::render('manager.compoment.ghichu', ['item'=>$v]),
                'madebit' => View::render('manager.compoment.madebit', ['item'=>$v]),
                'tinhtrangthuno' => View::render('manager.compoment.tinhtrangthuno', ['item'=>$v]),
                'thanhtoandoitac' => View::render('manager.compoment.thanhtoandoitac', ['item'=>$v]),
                'tongcuocphuphi' => View::render('manager.compoment.tongcuocphuphi', ['item'=>$v]),
                'hoahongsale' => View::render('manager.compoment.hoahongsale', ['item'=>$v]),
                'bonussale' => View::render('manager.compoment.bonussale', ['item'=>$v]),
                'loinhuan' => View::render('manager.compoment.loinhuan', ['item'=>$v]),
                'thaotac' => View::render('manager.compoment.thaotac', ['item'=>$v]),
                'ngaytao_ngayxuat' => View::render('manager.compoment.ngaytao_ngayxuat', ['item'=>$v]),
                'ngaygiao' => View::render('manager.compoment.ngaygiao', ['item'=>$v]),
                'ngaytao' => View::render('manager.compoment.ngaytao', ['item'=>$v]),
                'trangthaipickup' => View::render('manager.compoment.trangthaipickup', ['item'=>$v]),
                'madebit' => View::render('manager.compoment.madebit', ['item'=>$v]),
                'doitac' => View::render('manager.compoment.doitac', ['item'=>$v]),
                'kiemhang' => View::render('manager.compoment.kiemhang', ['item'=>$v]),
            ];
        }
        
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $recordsFiltered,
            'recordsTotal' => (int)$recordsTotal,
            'data' => $data,
            'statusCounts' => $statusCounts,
            'allStatus' => [],
        ];
        echo json_encode($dataJson);
    }
   
}
