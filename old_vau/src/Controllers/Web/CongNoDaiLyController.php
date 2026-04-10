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

use NINACORE\Controllers\Controller;
use Illuminate\Http\Request;
use NINACORE\Models\CongNoDaiLy as CongNoModel;
use NINACORE\Models\NewsModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Core\Support\Facades\View;
use NINACORE\DatabaseCore\Capsule\Manager as DB;
use Carbon\Carbon;
use NINACORE\Traits\TraitSave;
use NINACORE\Models\CongNoDaiLyDetail as CongNoDetail;

class CongNoDaiLyController extends Controller
{
    use TraitSave;
    public $com = 'quan-ly-cong-no-dai-ly';
    public function index(Request $request)
    {
        $this->seoPage('Quản Lý Công Nợ Đại Lý', null);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER,CTV])){
            return response()->redirect(url('manager'));
        }
        $statusCongno = NewsModel::whereType('trang-thai-thanh-cong-no')->whereIn('id',[CONG_NO_MOI_TAO,CONG_NO_DA_THANH_TOAN,CONG_NO_DA_CHOT,CONG_NO_HUY])->orderBy('numb')->get();
        $listSale =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', SALE);
        })->get();
        $listDaily = NewsModel::whereType('dai-ly')->orderBy('numb')->get();
        $listCongtacvien =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', CTV);
        })
        ->get();
        $statusBillChange = $statusCongno
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        return View::with('com', $this->com)->view('congnodaily.index', compact('statusCongno', 'listSale', 'listCongtacvien', 'statusBillChange','listDaily'));
    }
    public function detail(Request $request,$id)
    {
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->redirect(url('manager'));
        }
        $item = CongNoModel::find($id);
        $this->seoPage('Chi Tiết Công Nợ '.$item->sohoadon, null);
        if(!$item){
            return response()->redirect(url('congno.index'));
        }
        $orderItems = $item->details()->with('order')->get();
        $listStatus = NewsModel::whereType('trang-thai-thanh-cong-no')->whereIn('id',[CONG_NO_MOI_TAO,CONG_NO_DA_THANH_TOAN,CONG_NO_HUY])->orderBy('numb')->get();
        return View::with('com', $this->com)->view('congnodaily.detail', compact('item', 'orderItems', 'listStatus'));
    }

    public function api(Request $request, $method = ''){
        match ($method) {
            'load-cong-no' => $this->loadCongNo($request),
            'create-cong-no' => $this->CreateCongNo($request),
            'get-cong-no-by-ctv' => $this->getCongNoByCTV($request),
            'add-order-to-debit' => $this->AddOrderToDebit($request),
            'load-detail-cong-no' => $this->loadDetailCongNo($request),
            'update-detail-cong-no' => $this->UpdateDetailCongNo($request),
            'chot-cong-no' => $this->ChotCongNo($request),
            'thanh-toan-cong-no' => $this->ThanhToanCongNo($request),
            'cap-nhat-cong-no-qua-han' => $this->CapNhatCongNoQuaHan($request),
            'huy-cong-no' => $this->HuyCongNo($request),
            'xoa-cong-no' => $this->XoaCongNo($request),
            'edit-price-cong-no' => $this->EditPriceCongNo($request),
            'remove-order' => $this->RemoveOrderFromCongNo($request),
            'lam-moi-cong-no' => $this->LamMoiCongNo($request),
            default => response()->json(['status' => 'error', 'message' => 'Method not found']),
        };
    }

    public function LamMoiCongNo(Request $request){
        $id_cong_no = $request->input('id_cong_no', null);
        $congNo = CongNoModel::find($id_cong_no);
        if(!$congNo){
            return response()->json(['status' => 'error', 'message' => 'Công nợ không tồn tại, vui lòng thử lại']);
        }
        $congNo->details()->delete();
        $orders = OrdersModel::whereBetween('created_at', [$congNo['tungay'], $congNo['denngay']])
           ->when(!empty($congNo['id_daily']), function($q) use ($congNo){
                    $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(dichvu, '$.id_daily')) = ?", [$congNo['id_daily']]);
                })
            ->where('payment_status_ncc', CHUA_THANH_TOAN_NCC)
            ->where('bill_status','!=', HUY)
            ->get();
        $congNo->details()->createMany($orders->map(function($order){
            return ['id_order' => $order->id];
        })->toArray());
        $congNo->status = CONG_NO_MOI_TAO;
        $congNo->id_success = 0;
        $congNo->ngaychothoadon = null;
        $congNo->ngaythanhtoan = null;
        $congNo->created_at = Carbon::now();
        $congNo->updated_at = Carbon::now();
        if(request()->userLogin()->hasRole(KETOAN)){
            $congNo->id_ketoan = request()->userLogin()->id;
        }
        $congNo->save();
        return response()->json(['status' => 'success', 'message' => 'Làm mới công nợ thành công', 'data' => $congNo]);
    }
    public function RemoveOrderFromCongNo(Request $request){
        $idOrder = $request->input('id_order', null);
        $idCongNo = $request->input('id', null);
        $item = CongNoDetail::where('id_order', $idOrder)->where('id_congno', $idCongNo)->first();
        if(!$item){
            return response()->json(['status' => 'error', 'message' => 'Đơn hàng không tồn tại trong công nợ, vui lòng thử lại']);
        }
        $item->delete();
        return response()->json(['status' => 'success', 'message' => 'Xóa đơn hàng khỏi công nợ thành công']);
    }
    public function EditPriceCongNo(Request $request){
        $idOrder = $request->input('id_order', null);
        $item = OrdersModel::find($idOrder);
        if(!$item){
            return response()->json(['status' => 'error', 'message' => 'Đơn hàng không tồn tại, vui lòng thử lại']);
        }
        $paymentDefault = [
            'cuocban'=>[
                'don_gia' => 0,
                'ppxd' => 0,
                'ppxd_calc' => 0,
                'vat' => 0,
                'vat_calc' => 0,
                'tong_cuoc_ban_dau' => 0,
                'tong_cuoc_ban' => 0,
                'chi_phi_khac' => [],
                'hh_khach_hang' => [],
                'total_hhkh' =>0,
                'total_chi_phi_khac' =>0,
                'tong_cuoc_truoc_vat' => 0,
                'tong_cuoc' => 0,
                'tong_vat' => 0,
                'ghichu_cuocban' => '',
            ],
            'cuocvon' => [
                'don_gia' => 0,
                'ppxd' => 0,
                'ppxd_calc' => 0,
                'vat' => 0,
                'vat_calc' => 0,
                'tong_cuoc_von' => 0,
                'chi_phi_khac' => [],
                'phi_chi_ho' => [],
                'total_phi_chi_ho' =>0,
                'total_chi_phi_khac' =>0,
                'tong_cuoc_truoc_vat' => 0,
                'tong_cuoc' => 0,
                'tong_vat' => 0,
                'net_sale' => 0,
                'phantram_bonus_sale' => floatval($item?->sale?->options['hoahong']?:0),
                'bonus_sale' => 0,
                'ghichu_cuocvon' => '',
            ],
            'cuocvoncongty' => [
                'don_gia' => 0,
                'ppxd' => 0,
                'ppxd_calc' => 0,
                'vat' => 0,
                'vat_calc' => 0,
                'tong_cuoc_von' => 0,
                'chi_phi_khac' => [],
                'total_chi_phi_khac' =>0,
                'tong_cuoc_truoc_vat' => 0,
                'tong_cuoc' => 0,
                'tong_vat' => 0,
                'net_sale' => 0,
                'phantram_bonus_sale' => floatval($item?->sale?->options['hoahong']?:0),
                'bonus_sale' => 0,
                'ghichu_cuocvoncongty' => '',
            ],
            'loi_nhuan_tam_tinh' => 0,
            'loi_nhuan' => 0,
            'ty_suat' => 0,
        ];
        $payment = $item->payment?:[];
        $payment = \Func::clean_array_values(array_merge($paymentDefault, $payment));
        $phuphimua = NewsModel::select('namevi','id')->whereType('phu-phi-mua')->get();
        $phuphiban = NewsModel::select('namevi','id')->whereType('phu-phi-ban')->get();
        $loaichiho = NewsModel::select('namevi','id')->whereType('loai-chi-ho')->get();
        $loaichihhkh = NewsModel::select('namevi','id')->whereType('loai-chi-hhkh')->get();
        $trangthaichiho = NewsModel::select('namevi','id')->whereType('trang-thai-chi-ho')->get();
        $listTyGia = \Func::mergeOptionsIntoArray(\NINACORE\Models\NewsModel::select('photo','namevi as name','options2 as options','id')->where('type','ty-gia-tien-te')->orderBy('numb','asc')->get()->toArray());
        $html = View::render('congnodaily.component.detail.editprice', ['item' => $item,'phuphimua' => $phuphimua,
            'phuphiban' => $phuphiban,
            'loaichihhkh' => $loaichihhkh,
            'listTyGia' => $listTyGia,
            'loaichiho' => $loaichiho,
            'trangthaichiho' =>$trangthaichiho,
            'typecongno' =>'ncc',
            'payment' => $payment]);
        return response()->json(['status' => 'success', 'html' => $html]);
    }
    public function XoaCongNo(Request $request){
        $list_id = $request->input('list_id', []);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách công nợ trống, vui lòng thử lại']);
        }
        $congNos = CongNoModel::whereIn('id', $list_id)->get();
        foreach($congNos as $congNo){
            if(!empty($congNo->photo)){
                File::delete(upload('congno', $congNo->photo, true));
            }
            $congNo->details()->delete();
            $congNo->delete();
        }
        return response()->json(['status' => 'success', 'message' => 'Xóa công nợ thành công']);
    }
    public function HuyCongNo(Request $request){
        $list_id = $request->input('list_id', []);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách công nợ trống, vui lòng thử lại']);
        }
        $query = CongNoModel::whereIn('id', $list_id)->whereIn('status', [CONG_NO_MOI_TAO, CONG_NO_DA_CHOT, CONG_NO_QUA_HAN]);
        if(request()->userLogin()->hasRole(KETOAN)){
            $query->where(function($q){
                $q->whereNull('id_ketoan')->orWhere('id_ketoan', 0)->orWhere('id_ketoan', request()->userLogin()->id);
            });
        }
        $congNos = $query->get();
        foreach($congNos as $congNo){
            $congNo->status = CONG_NO_HUY;
            $congNo->save();
        }
        return response()->json(['status' => 'success', 'message' => 'Hủy công nợ thành công !', 'data' => $congNos]);
    }
    public function CapNhatCongNoQuaHan(Request $request){

        if($request->header('X-CRON-KEY') != env('CRON_SECRET')){
            return response()->json(['status' => 'error', 'message' => 'Access denied'], 403);
        }
        $congNos = CongNoModel::whereIn('status', [CONG_NO_MOI_TAO, CONG_NO_DA_CHOT])
            ->where('hanthanhtoan', '<', Carbon::now())
            ->get();
        foreach($congNos as $congNo){
            $congNo->status = CONG_NO_QUA_HAN;
            $congNo->save();
        }
        return response()->json(['status' => 'success', 'message' => 'Cập nhật công nợ quá hạn thành công', 'data' => $congNos]);
    }
    public function ThanhToanCongNo(Request $request){
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        $list_id = $request->input('list_id', []);
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách công nợ trống, vui lòng thử lại']);
        }
        $query = CongNoModel::whereIn('id', $list_id)->whereStatus(CONG_NO_DA_CHOT);
        if(request()->userLogin()->hasRole(KETOAN)){
            $query->where(function($q){
                $q->whereNull('id_ketoan')->orWhere('id_ketoan', 0)->orWhere('id_ketoan', request()->userLogin()->id);
            });
        }
        
        $congNos = $query->get();
        foreach($congNos as $congNo){
            $congNo->status = CONG_NO_DA_THANH_TOAN;
            $congNo->id_success = request()->userLogin()->id;
            $congNo->ngaythanhtoan = Carbon::now();
            $congNo->save();
            $congNo->orders()->update(['payment_status' => DA_THANH_TOAN]);
        }
        return response()->json(['status' => 'success', 'message' => 'Thanh toán công nợ thành công', 'data' => $congNos]);
    }
    public function ChotCongNo(Request $request){
        $id_cong_no = $request->input('id_cong_no', null);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        $congNo = CongNoModel::find($id_cong_no);
        if(!$congNo){
            return response()->json(['status' => 'error', 'message' => 'Công nợ không tồn tại, vui lòng thử lại']);
        }
        $congNo->status = CONG_NO_DA_CHOT;
        $congNo->id_success = request()->userLogin()->id;
        $congNo->ngaychothoadon = Carbon::now();
        //$congNo->hanthanhtoan = Carbon::now()->addDays($congNo->songaythanhtoan)->startOfDay();
        $congNo->save();
        $congNo->orders()->update(['payment_status' => DA_CHOT_CONG_NO]);
        return response()->json(['status' => 'success', 'message' => 'Chốt công nợ thành công', 'data' => $congNo]);
    }
    public function UpdateDetailCongNo(Request $request){
        $id_cong_no = $request->input('id_cong_no', null);
        $data = $request->input('data', []);
        $file = $request->file('photo');
        $congNo = CongNoModel::find($id_cong_no);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        if (!$congNo) {
            return response()->json(['status' => 'error', 'message' => 'Công nợ không tồn tại, vui lòng thử lại']);
        }
        try {
            DB::transaction(function() use ($request, $congNo, &$data, $file) {
                $newStatus = $data['status'] ?? null;
                if ($newStatus == CONG_NO_DA_THANH_TOAN ) {
                    $data['ngaythanhtoan'] = Carbon::now();
                }
                if ($newStatus == CONG_NO_DA_CHOT ) {
                    $data['ngaychothoadon'] = Carbon::now();
                }
                $congNo->update($data);
                if ($newStatus == CONG_NO_DA_THANH_TOAN) {
                    $congNo->orders()->update(['payment_status_ncc' => DA_THANH_TOAN_NCC]);
                } else {
                    $congNo->orders()->update(['payment_status_ncc' => CHUA_THANH_TOAN_NCC]);
                }
                if (!empty($file)) {
                    $this->insertImge(CongNoModel::class, $request, $file, $congNo->id, 'congno', 'photo');
                }
                $congNo->refresh();
            });
            return response()->json(['status' => 'success', 'message' => 'Cập nhật công nợ thành công']);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Hệ thống gặp lỗi khi cập nhật công nợ', 'error' => $e->getMessage()], 500);
        }
    }
    public function loadDetailCongNo(Request $request){
        $id_cong_no = $request->input('id_congno', null);
        $data = [];
        $congno = CongNoModel::find($id_cong_no);
        if(!empty($id_cong_no)){
            $order = $congno->orders;
        }
        $cuocban=number_format($congno->dongia, 0, ',', '.');
        $ppxd=number_format($congno->ppxd, 0, ',', '.');
        $phuphi=number_format($congno->phuphi, 0, ',', '.');
        $tongvat=number_format($congno->tongvat, 0, ',', '.');
        $tongcuoc=number_format($congno->tongcuoc, 0, ',', '.').' VNĐ';
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => count($order),
            'recordsTotal' => count($order),
            'detail' => [
                'dongia' => $cuocban,
                'ppxd' => $ppxd,
                'phuphi' => $phuphi,
                'tongvat' => $tongvat,
                'tongcuoc' => $tongcuoc,
            ],
            'data' => $order->map(function($item, $k){
                return [
                    'DT_RowId' => 'row_' . $item->id,
                    'stt' => View::render('congnodaily.component.detail.stt', ['stt' => $k + 1]),
                    'madonhang' => View::render('congnodaily.component.detail.madonhang', ['item' => $item]),
                    'nuocden' => View::render('congnodaily.component.detail.nuocden', ['item' => $item]),
                    'ngaytao' => View::render('congnodaily.component.detail.ngaytao', ['item' => $item]),
                    'tongcuoc' => View::render('congnodaily.component.detail.tongcuoc', ['item' => $item]),
                    'trangthai' => View::render('congnodaily.component.detail.trangthai', ['item' => $item]),
                    'dichvu' => View::render('congnodaily.component.detail.dichvu', ['item' => $item]),
                    'dataview' => View::render('congnodaily.component.detail.dataview', ['item' => $item]),
                ];
            })->toArray(),
        ];
        return response()->json($dataJson);
    }
    public function AddOrderToDebit(Request $request){
        $id_cong_no = $request->input('id_cong_no', null);
        $id_orders = $request->input('id_orders', '');
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        if(empty($id_cong_no) || empty($id_orders)){
            return response()->json(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ, vui lòng thử lại']);
        }
        $congNo = CongNoModel::find($id_cong_no);
        if(!$congNo){
            return response()->json(['status' => 'error', 'message' => 'Công nợ không tồn tại, vui lòng thử lại']);
        }
        $existingOrderIds = CongNoDetail::whereIn('id_order', explode(',', $id_orders))->pluck('id_order')->toArray();
        $newOrderIds = array_diff(explode(',', $id_orders), $existingOrderIds);
        foreach($newOrderIds as $orderId){
            $congNo->details()->create(['id_order' => $orderId]);
        }
        return response()->json(['status' => 'success', 'message' => 'Thêm đơn hàng vào công nợ thành công']);
    }
    public function getCongNoByCTV(Request $request){
        $id_ctv = $request->input('id_ctv', null);
        $data = [];
        if(!empty($id_ctv)){
            $data = CongNoModel::where('id_ctv', $id_ctv)->whereNull('ngaychothoadon')->get();
        }
        return response()->json(['status' => 'success', 'data' => $data]);
    }
    public function CreateCongNo(Request $request){
        $data = $request->input('data', []);
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        $data['ngaytaohoadon'] = Carbon::now();
        $data['tungay'] = Carbon::createFromFormat('d/m/Y', $data['tungay'])->startOfDay();
        $data['denngay'] = Carbon::createFromFormat('d/m/Y', $data['denngay'])->endOfDay();
        $data['sohoadon'] = CongNoModel::generateSoHoaDon(Carbon::parse($data['tungay'])->format('dm'), Carbon::parse($data['denngay'])->format('dm'));
        $data['id_user'] = request()->userLogin()->id;
        $data['status'] = CONG_NO_MOI_TAO;
        if(request()->userLogin()->hasRole(KETOAN)){
            $data['id_ketoan'] = request()->userLogin()->id;
        }
        $congNo = CongNoModel::create($data);
        if ($congNo) {
            $orders = OrdersModel::whereBetween('created_at', [$data['tungay'], $data['denngay']])
                ->when(!empty($data['id_daily']), function($q) use ($data){
                    $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(dichvu, '$.id_daily')) = ?", [$data['id_daily']]);
                })
                ->where('payment_status_ncc', CHUA_THANH_TOAN_NCC)
                ->where('bill_status','!=', HUY)
                ->get();
            $congNo->details()->createMany($orders->map(function($order){
                return ['id_order' => $order->id];
            })->toArray());
            return response()->json(['status' => 'success', 'message' => 'Công nợ được tạo thành công', 'data' => $congNo]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Hệ thống gặp lỗi, vui lòng thử lại sau']);
        }
    }
    public function loadCongNo(Request $request){
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-thanh-cong-no')->orderBy('numb', 'asc')->get()->pluck('id')->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $keyword = $request->input('keywords', null);
        $fromdate = $request->input('fromdate', Carbon::now()->subMonth()->format('d/m/Y'));
        $todate = $request->input('todate', Carbon::now()->format('d/m/Y'));
        $status = $request->input('status', null);
        $id_sale = $request->input('id_sale', null);
        $id_daily = $request->input('id_daily', null);
        $start = $request->input('start');
        $length = $request->input('length');
        $query = CongNoModel::query()
            ->when(!empty($fromdate), function($q) use ($fromdate){
                $q->whereDate('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromdate)->startOfDay());
            })
            ->when(!empty($todate), function($q) use ($todate){
                $q->whereDate('created_at','<=',Carbon::createFromFormat('d/m/Y',$todate)->endOfDay());
            })
            ->when(!empty($id_daily), function($q) use ($id_daily){
                $q->where("id_daily", $id_daily);
            });
        $dataClone = clone $query;
        
        $pickupStatus['all'] = $dataClone->count();
        $statusCounts = $dataClone
            ->reorder()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn($row) => ["key_{$row->status}" => $row->total])
            ->toArray();
        array_merge($statusCounts, $pickupStatus);
        $statusCounts = array_merge($pickupStatus, $statusCounts);
        $totalOrders = $query->get();
        $query->when(!empty($keyword), function($q) use ($keyword){
            $q->where('sohoadon', 'like', '%' . $keyword . '%')
            ->orWhereHas('daily', function($q2) use ($keyword){
                $q2->where('namevi', 'like', '%' . $keyword . '%');
            })
            ->orWhere('sohoadon_thamchieu', 'like', '%' . $keyword . '%');
        });
        $query->when(!empty($status), function($q) use ($status){
            $q->whereStatus($status);
        });
        $totalRecords = $query->count();
        $query->skip($start)->take($length);
        $dataOrder = $query->orderBy('ngaytaohoadon', 'desc')->get();
        $dataCount = $dataOrder->count();
        $data = [];
        foreach($dataOrder as $k => $v){
            $data[] = [
                'DT_RowId' => 'row_' . $v->id,
                'stt' => View::render('congnodaily.component.stt', ['stt' => $k + 1 + (int)$start,'id' => $v->id]),
                'tenkhachhang' => View::render('congnodaily.component.tenkhachhang', ['item' => $v]),
                'macongno' => View::render('congnodaily.component.macongno', ['item' => $v]),
                'ngaytao' => View::render('congnodaily.component.ngaytao', ['item' => $v]),
                'ketoanphutrach' => View::render('congnodaily.component.ketoanphutrach', ['item' => $v]),
                'trangthaithanhtoan' => View::render('congnodaily.component.trangthaithanhtoan', ['item' => $v]),
                'tongtien' => View::render('congnodaily.component.tongtien', ['item' => $v]),
                'ngaythanhtoan' => View::render('congnodaily.component.ngaythanhtoan', ['item' => $v]),
                'thaotac' => View::render('congnodaily.component.thaotac', ['item' => $v]),
                'dataview'=>View::render('congnodaily.component.dataview', ['item' => $v])
            ];
        }
        $listboxCongno = [
            'tongcongno' => [
                'count' => $totalOrders->count(),
                'totalPrice' => $totalOrders->map(function($item) {
                    return @$item->tongcuoc?:0;
                })->sum(),
            ],
            'dathanhtoan' => [
                'count' => $totalOrders->where('status', CONG_NO_DA_THANH_TOAN)->count(),
                'totalPrice' => $totalOrders->map(function($item) {
                    return (($item->tongcuoc?:0) - ($item->tongcuocchuathanhtoan?:0));
                })->sum(),
            ],
            'chuathanhtoan' => [
                'count' => $totalOrders->whereIn('status',[CONG_NO_MOI_TAO,CONG_NO_DA_CHOT,CONG_NO_QUA_HAN,CONG_NO_HUY])->count(),
                'totalPrice' => $totalOrders->whereIn('status',[CONG_NO_MOI_TAO,CONG_NO_DA_CHOT,CONG_NO_QUA_HAN,CONG_NO_HUY])->map(function($item) {
                    return $item->tongcuocchuathanhtoan?:0;
                })->sum(),
            ],
        ];
        
        $recordsTotal = CongNoModel::when(request()->userLogin()->hasRole(CTV), function($q){
                $q->where('id_ctv', request()->userLogin()->id);
            })->count();
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $totalRecords,
            'recordsTotal' => $recordsTotal,
            'data' => $data,
            'statusCounts' => $statusCounts,
            'listboxCongno' => $listboxCongno,
        ];
        
        return response()->json($dataJson);
    }
}