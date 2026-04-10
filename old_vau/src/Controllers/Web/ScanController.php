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
use NINACORE\Core\Support\Facades\Seo;
use NINACORE\Models\OrderPackageThucTeModel;
use NINACORE\Models\OrderPackageModel;
use NINACORE\Models\OrdersModel;
use Carbon\Carbon;
use NINACORE\Core\Routing\NINARouter;

class ScanController extends Controller
{
    public $com = 'scan';
    public function index(Request $request, $type)
    {
        $this->seoPage('Quét mã đơn hàng', null);
        return View::with('com', $this->com)->view('scan.index');
    }
    public function handle(Request $request, $handle)
    {
        match ($handle) {
            'process-barcode' => $this->processBarcode($request),
            'update-order-status' => $this->updateOrderStatus($request),
            'fetch-packages' => $this->fetchPackages($request),
            'update-package' => $this->updatePackage($request),
            'fetch-packages-xuat-kho' => $this->fetchPackagesXuatKho($request),
            'update-package-xuatkho' => $this->updatePackageXuatKho($request),
            default => response()->json(['status' => 'error', 'message' => 'Yêu cầu không hợp lệ.']),
        };
    }
    public function updatePackageXuatKho(Request $request){
        $dichvu = $request->input('dichvu',[]);
        $data = $request->input('data',[]);
        $package = $request->input('package',[]);
        $id_order = $request->input('id_order',null);
        $removeID_thucte = $request->input('removeID', null);
        $order = OrdersModel::find($id_order);
        if(empty($order)){
            return response()->json(['status' => 'error','message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        $dichvuOld = $order->dichvu;
        $newDichvu = array_merge($dichvuOld, $dichvu);
        $order->dichvu = \Func::clean_array_values($newDichvu);
        $order->dim_xuatkho = $data['dim_xuatkho'];
        $package = $this->updateCanNang($package,$data['dim_xuatkho']);
        foreach($package as $k => $v){
            $v['id_order'] = $order->id;
            $v['id'] = @$v['id'] ?: null;
            if(empty($v['code'])){
                $v['code'] = \NINACORE\Models\OrderPackageDaiLyModel::generateOrderCode();
            }
            $checkCode = \NINACORE\Models\OrderPackageDaiLyModel::where('code',$v['code'])->where('id_order',$v['id_order'])->first();
            if(empty($checkCode->id)){
                $v['code'] = \NINACORE\Models\OrderPackageDaiLyModel::generateOrderCode();
                $v['id'] = null;
            }
            if(!empty($removeID_thucte)){
                $listID_thucte = explode(',',$removeID_thucte);
                $order->packages_daily()->whereIn('id',$listID_thucte)->delete();
            }
            $order->packages_daily()->updateOrCreate(['id'=>$v['id'],'code'=>$v['code'],'id_order'=>$v['id_order']],$v);
        }
        if(request()->userLogin()->hasRole(CS)){
            $order->id_cs = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(OPS)){
            $order->id_ops = request()->userLogin()->id;
        }
        $order->save();
        $order->actions()->updateOrCreate([
            'id_order' => $order->id,
            'type' => request()->userLogin()->roles()->first()->name,
        ],[
            'id_user' => request()->userLogin()->id,
            'status' => 'Đã cập nhật',
            'success' => 0,
        ]);
        if(in_array($order->bill_status, [DA_NHAN_HANG])){
            $order->bill_status = DANG_PHAT_HANG;
            $order->ngayxuathang = \Carbon\Carbon::now();
            $ngaygiaodukien = $order?->getdichvu->options2['ngaygiao']?:null;
            if($ngaygiaodukien){
                $order->ngaygiaodukien = Carbon::now()->addDays(intval($ngaygiaodukien));
            }
            $order->save();
            $order->history()->create([
                'thoigian' => Carbon::now()->format('Y-m-d H:i:s'),
                'diadiem' => $order->chinhanhnhanhang->name.', VN',
                'trangthai' =>(!empty( $order->status->options2['title']))?$order->status->options2['title']:$order->status->name,
                'ghichu' => ''
            ]);
            return response()->json(['status' => 'success','code'=>'03', 'message' => 'Cập nhật trạng thái đơn hàng thành "Đang phát hàng" thành công.']);
        }
    }
    public function updatePackage(Request $request){
        $dichvu = $request->input('dichvu',[]);
        $data = $request->input('data',[]);
        $package = $request->input('package',[]);
        $id_order = $request->input('id_order',null);
        $removeID_thucte = $request->input('removeID', null);
        $order = OrdersModel::find($id_order);
        if(empty($order)){
            return response()->json(['status' => 'error','message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        $dichvuOld = $order->dichvu;
        $newDichvu = array_merge($dichvuOld, $dichvu);
        $order->dichvu = \Func::clean_array_values($newDichvu);
        $order->dim_thucte = $data['dim_thucte'];
        $package = $this->updateCanNang($package,$data['dim_thucte']);
        foreach($package as $k => $v){
            $v['id_order'] = $order->id;
            $v['id'] = @$v['id'] ?: null;
            if(empty($v['code'])){
                $v['code'] = \NINACORE\Models\OrderPackageThucTeModel::generateOrderCode();
            }
            $checkCode = \NINACORE\Models\OrderPackageThucTeModel::where('code',$v['code'])->where('id_order',$v['id_order'])->first();
            if(empty($checkCode->id)){
                $v['code'] = \NINACORE\Models\OrderPackageThucTeModel::generateOrderCode();
                $v['id'] = null;
            }
            if(!empty($removeID_thucte)){
                $listID_thucte = explode(',',$removeID_thucte);
                $order->packages_thucte()->whereIn('id',$listID_thucte)->delete();
            }
            $order->packages_thucte()->updateOrCreate(['id'=>$v['id'],'code'=>$v['code'],'id_order'=>$v['id_order']],$v);
        }
        if(request()->userLogin()->hasRole(CS)){
            $order->id_cs = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(OPS)){
            $order->id_ops = request()->userLogin()->id;
        }
        $order->save();
        $order->actions()->updateOrCreate([
            'id_order' => $order->id,
            'type' => request()->userLogin()->roles()->first()->name,
        ],[
            'id_user' => request()->userLogin()->id,
            'status' => 'Đã cập nhật',
            'success' => 0,
        ]);
        return response()->json(['status' => 'success','code'=>'02', 'message' => 'Cập nhật trạng thái đơn hàng thành "Đã nhận hàng" thành công.']);
    }
    public function fetchPackagesXuatKho(Request $request)
    {
        $id_bill = $request->input('id_bill', '');
        $order = OrdersModel::where('id_bill', $id_bill)->first();
        if(empty($order)){
            return response()->json(['status' => 'error','message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        $packages = $order->packages_thucte->map(function($package) use ($order) {
            return [
                'id' => $package->id,
                'c_weight' => $package->c_weight,
                'code' => $package->code,
                'package_type' => $package->package_type,
                'g_weight' => $package->g_weight,
                'v_weight' => $package->v_weight,
                'height' => $package->height ?? null,
                'width' => $package->width ?? null,
                'id_order' => $package->id_order ?? null,
                'length' => $package->length ?? null,
            ];
        });
        
        return response()->json(['status' => 'success','data' => $packages]);
    }
    public function fetchPackages(Request $request)
    {
        $id_bill = $request->input('id_bill', '');
        $order = OrdersModel::where('id_bill', $id_bill)->first();
        if(empty($order)){
            return response()->json(['status' => 'error','message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        $packages = $order->packageorder->map(function($package) use ($order) {
            return [
                'id' => $package->id,
                'c_weight' => $package->c_weight,
                'code' => $package->code,
                'package_type' => $package->package_type,
                'g_weight' => $package->g_weight,
                'v_weight' => $package->v_weight,
                'height' => $package->height ?? null,
                'width' => $package->width ?? null,
                'id_order' => $package->id_order ?? null,
                'length' => $package->length ?? null,
            ];
        });
        
        return response()->json(['status' => 'success','data' => $packages]);
    }
    public function updateOrderStatus(Request $request)
    {
        $barcode = $request->input('code', '');
        $order = OrdersModel::where('id_bill', $barcode)->first();
        if(empty($order)){
            return response()->json(['status' => 'error','code'=>'00', 'message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        if($order->package_thucte->isEmpty()){
            return response()->json(['status' => 'error','code'=>'01', 'message' => 'Đơn hàng chưa có khối lượng thực tế. Vui lòng cập nhật khối lượng trước khi quét mã.']);
        }
        if(!in_array($order->bill_status, [MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG])){
            return response()->json(['status' => 'error','code'=>'00', 'message' => 'Đơn hàng đã được xử lý, không thể quét mã.']);
        }
        if(request()->userLogin()->hasRole(CS)){
            $order->id_cs = request()->userLogin()->id;
        }
        if(request()->userLogin()->hasRole(OPS)){
            $order->id_ops = request()->userLogin()->id;
        }
       
        if(in_array($order->bill_status, [MOI_TAO,DA_XAC_NHAN])){
            $order->bill_status = DA_NHAN_HANG;
            $order->save();
            $order->history()->create([
                'thoigian' => Carbon::now()->format('Y-m-d H:i:s'),
                'diadiem' => $order->chinhanhnhanhang->name.', VN',
                'trangthai' =>(!empty( $order->status->options2['title']))?$order->status->options2['title']:$order->status->name,
                'ghichu' => ''
            ]);
            $order->actions()->updateOrCreate([
                'id_order' => $order->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            return response()->json(['status' => 'success','code'=>'02', 'message' => 'Cập nhật trạng thái đơn hàng thành "Đã nhận hàng" thành công.']);
        }
        if(in_array($order->bill_status, [DA_NHAN_HANG])){
            $order->bill_status = DANG_PHAT_HANG;
            $order->ngayxuathang = \Carbon\Carbon::now();
            $ngaygiaodukien = $order?->getdichvu->options2['ngaygiao']?:null;
            if($ngaygiaodukien){
                $order->ngaygiaodukien = Carbon::now()->addDays(intval($ngaygiaodukien));
            }
            $order->save();
            $order->actions()->updateOrCreate([
                'id_order' => $order->id,
                'type' => request()->userLogin()->roles()->first()->name,
            ],[
                'id_user' => request()->userLogin()->id,
                'status' => 'Đã cập nhật',
                'success' => 0,
            ]);
            $order->history()->create([
                'thoigian' => Carbon::now()->format('Y-m-d H:i:s'),
                'diadiem' => $order->chinhanhnhanhang->name.', VN',
                'trangthai' =>(!empty( $order->status->options2['title']))?$order->status->options2['title']:$order->status->name,
                'ghichu' => ''
            ]);
            return response()->json(['status' => 'success','code'=>'03', 'message' => 'Cập nhật trạng thái đơn hàng thành "Đang phát hàng" thành công.']);
        }
    }
    public function processBarcode(Request $request)
    {
        $barcode = $request->input('code', '');
        $order = OrdersModel::where('id_bill', $barcode)->first();
        if(empty($order)){
            return response()->json(['status' => 'error','code'=>'00', 'message' => 'Đơn hàng không tồn tại trong hệ thống.']);
        }
        if($order->packages_thucte->isEmpty()){
            $data['id'] = $order->id;
            $data['id_bill'] = $order->id_bill;
            $data['ten_san_pham'] = $order->dichvu['tensanpham'] ?? '';
            $data['dim'] = !empty($order->dim_thucte) ? $order->dim_thucte : $order->dim;
            return response()->json(['status' => 'success','code'=>'01', 'message' => 'Đơn hàng chưa có khối lượng thực tế. Vui lòng cập nhật khối lượng trước khi nhận hàng.', 'data' => $data]);
        }
        if(!in_array($order->bill_status, [MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,DUYET_XUAT_HANG])){
            return response()->json(['status' => 'success','code'=>'00', 'message' => 'Quét mã đơn hàng thành công. Chọn thao tác xử lý tiếp theo.']);
        }
        if(in_array($order->bill_status, [MOI_TAO,DA_XAC_NHAN])){
            return response()->json(['status' => 'success','code'=>'02', 'message' => 'Xác nhận chuyển đổi trạng thái đơn hàng thành "Đã nhận hàng".']);
        }
        if($order->packages_daily->isEmpty()){
            $data['id'] = $order->id;
            $data['id_bill'] = $order->id_bill;
            $data['ten_san_pham'] = $order->dichvu['tensanpham'] ?? '';
            $data['dim'] = !empty($order->dim_xuatkho) ? $order->dim_xuatkho : $order->dim_thucte;
            return response()->json(['status' => 'success','code'=>'05', 'message' => 'Vui lòng cập nhật cân nặng xuất kho trước khi xuất hàng.', 'data' => $data]);
        }
        if(in_array($order->bill_status, [DA_NHAN_HANG,DUYET_XUAT_HANG])){
            return response()->json(['status' => 'success','code'=>'09', 'message' => 'Quét mã thành công, Bạn xác nhận xuất đơn hàng này khỏi kho?']);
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
}
