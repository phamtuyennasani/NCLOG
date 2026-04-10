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
use NINACORE\Models\MemberModel;
use NINACORE\Models\NewsModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Models\OrderPhotoModel;
use NINACORE\Helpers\TrackingMore\Facade\TrackingMore;
class OrderController extends Controller
{
    use \NINACORE\Traits\TraitSave;
    public $com = 'create-order';
    public function index(Request $request, $id = null)
    {
        $this->seoPage('Tạo Order', null);
        $listSale = $this->getUserByRole(SALE);
        $listCity = \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('id', 'asc')->get()->toArray();
        $listCountry = \NINACORE\Models\NewsModel::select('id', 'namevi','options2')->whereType('country')->orderBy('namevi', 'asc')->get()->toArray();
        $listDichVu = \NINACORE\Models\NewsModel::select('id', 'namevi')->whereType('dich-vu')->orderBy('id', 'asc')->get()->toArray();
        $dataDichvu = NewsModel::whereIn('type', ['dich-vu','doi-tac-chung-chuyen','chi-nhanh-nhan-hang','dich-vu-chi-tiet','tinh-trang-don','loai-buu-gui','ly-do-gui-hang','hinh-thuc-gui-hang','delivery-term','hinh-thuc-van-chuyen','dai-ly','hang-bay','tinh-trang-don','dich-vu-di-kem'])->orderBy('numb', 'asc')->get();
        $listDichVu = $dataDichvu->where('type','dich-vu')->toArray();
        $dichvuChitiet = $dataDichvu->where('type','dich-vu-chi-tiet')->toArray();
        $chinhanhNhanhang = $dataDichvu->where('type','chi-nhanh-nhan-hang')->toArray();
        $daily = $dataDichvu->where('type','dai-ly')->toArray();
        $hangbay = $dataDichvu->where('type','hang-bay')->toArray();
        $doitacchungchuyen = $dataDichvu->where('type','doi-tac-chung-chuyen')->toArray();
        return View::share(['com' => $this->com])->view('order.create', compact('listSale', 'id', 'listCity', 'listCountry', 'listDichVu', 'dichvuChitiet', 'chinhanhNhanhang','daily','hangbay','doitacchungchuyen','dataDichvu'));
    }   
    protected function getUserByRole($roleName)
    {
        $users = \NINACORE\Models\UserModel::whereHas('roles', function ($query) use ($roleName) {
            $query->where('name', $roleName);
        })->get();
        return $users;
    }
    public function submit(Request $request)
    {
        $saveinfosender = $request->input('saveinfosender');
        $saveinforeceiver = $request->input('saveinforeceiver');
        $data = $request->input('data');
        $sender = $request->input('sender');
        $dichvu = $request->input('dichvu');
        $receiver = $request->input('receiver');
        $ghichu = $request->input('ghichu');
        $package = $request->input('package');
        $ghichu = $request->input('ghichu');
        $files = $request->file('files');
        if(request()->userLogin()->hasRole(CTV)){
            $data['id_ctv'] = request()->userLogin()->id;
        }
        
        $info_CTV = empty($data['id_ctv']) ? [] : (\Func::mergeOptionsIntoArray(\NINACORE\Models\UserModel::find($data['id_ctv'])->toArray()));
        if(!empty($data['id_ctv'])){
            $member = \NINACORE\Models\UserModel::find($data['id_ctv']);
            $dim = $member->options['dim'] ?? null;
        }
        $dataOrder = [
            ...$data,
            'info_sender' => $sender,
            'dichvu' => $dichvu,
            'info_receiver' => $receiver,
            'bill_status' => MOI_TAO,
            'info_ctv' => $info_CTV,
            'dim' => $dim??request()->dim(),
            'id_create' => request()->userLogin()->id,
            'payment_status' => CHUA_THANH_TOAN,
            'payment_status_ncc' => CHUA_THANH_TOAN_NCC,
            'id_bill' => OrdersModel::generateOrderCode(),
        ];
        $dataOrder['id_ctv'] = @$dataOrder['id_ctv'] ?: 0;
        $dataOrder['id_sale'] = @$dataOrder['id_sale'] ?: 0;
        $dataOrder['id_customer'] = @$dataOrder['id_customer'] ?: 0;
        $dataOrder['id_manager'] = 0;
        $dataOrder['id_ketoan'] = 0;
        $dataOrder['id_ops'] =0;
        $dataOrder['id_cs'] = 0;
        $dataUpdate = \Func::clean_array_values($dataOrder);
        if(!empty($package)){
            foreach($package as $k => $vs){
                $v = $vs;
                $v_weight = (float)$v['length'] * (float)$v['width'] * (float)$v['height'] / ($dim??request()->dim());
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
        $ItemOrder = OrdersModel::create($dataUpdate);
        if($ItemOrder && !empty($package)){
            foreach($package as $k => $v){
                $v['id_order'] = $ItemOrder->id;
                $v['code'] = \NINACORE\Models\OrderPackageModel::generateOrderCode($ItemOrder->id_bill);
                $ItemOrder->packages()->create($v);
            }
        }
        if(!empty($files)){
            foreach($files as $file){
                $itemPhoto = $ItemOrder->photos()->create([
                    'id_order' => $ItemOrder->id,
                ]);
                $this->insertImge(OrderPhotoModel::class, $request, $file, $itemPhoto->id, 'order', 'photo');
            }
        }
        if(isset($saveinfosender)){
            $this->saveSender($ItemOrder);
        }
        if(isset($saveinforeceiver)){
            $this->saveReceiver($ItemOrder);
        }
        if(!empty($ghichu)){
            $ItemOrder->notes()->create([
                'id_order' => $ItemOrder->id,
                'id_user' => request()->userLogin()->id,
                'note' => $ghichu['noidung'],
            ]);
        }
        $ItemOrder->history()->create([
            'thoigian' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
            'diadiem' => ($ItemOrder?->chinhanhnhanhang?->name??'').', VN',
            'trangthai' => $ItemOrder->status->options2['title']?:$ItemOrder->status->name,
            'ghichu' => '',
            'main' => 1,
        ]);
        $ItemOrder->bill_status = DA_XAC_NHAN;;
        $ItemOrder->save();
        $itemNew = OrdersModel::find($ItemOrder->id);
        $ItemOrder->history()->create([
            'thoigian' => \Carbon\Carbon::now()->addMinutes(2)->format('Y-m-d H:i:s'),
            'diadiem' => ($ItemOrder?->chinhanhnhanhang?->name??'').', VN',
            'trangthai' => $itemNew->status->options2['title']?:$itemNew->status->name,
            'ghichu' => '',
            'main' => 1,
        ]);
        return response()->redirect(url('order.view', ['id' => $ItemOrder->id]));
    }
    public function view(Request $request, $id)
    {
        $item = OrdersModel::find($id);
        if(empty($item)){
           return response()->redirect(url('manager'));
        }
        if(request()->userLogin()->hasRole(SALE) && $item->id_sale != request()->userLogin()->id){
            return response()->redirect(url('manager'));
        }
        
        $this->seoPage('Chi tiết đơn hàng '.$item->id_bill, null);
        $listTyGia = \Func::mergeOptionsIntoArray(\NINACORE\Models\NewsModel::select('photo','namevi as name','options2 as options','id')->where('type','ty-gia-tien-te')->orderBy('numb','asc')->get()->toArray());
        $dataDichvu = NewsModel::whereIn('type', ['dich-vu','dich-vu-di-kem','chi-nhanh-nhan-hang','dich-vu-chi-tiet','tinh-trang-don','loai-buu-gui','ly-do-gui-hang','hinh-thuc-gui-hang','delivery-term','hinh-thuc-van-chuyen','dai-ly','hang-bay','tinh-trang-don'])->orderBy('numb', 'asc')->get();
        $listDichVu = $dataDichvu->where('type','dich-vu')->toArray();
        $dichvudikem = $dataDichvu->where('type','dich-vu-di-kem')->values()->toArray();
        $dichvuChitiet = $dataDichvu->where('type','dich-vu-chi-tiet')->toArray();
        $chinhanhNhanhang = $dataDichvu->where('type','chi-nhanh-nhan-hang')->toArray();
        $daily = $dataDichvu->where('type','dai-ly')->toArray();
        $hangbay = $dataDichvu->where('type','hang-bay')->toArray();
        $listOPS = $this->getUserByRole(OPS);
        $loaichiho = NewsModel::select('namevi','id')->whereType('loai-chi-ho')->get();
        $listCity = \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('id', 'asc')->get()->toArray();
        $listCS = $this->getUserByRole(CS);
        $listKT = $this->getUserByRole(KETOAN);
        return View::share(['com' => 'manager'])->view('vieworder.index', compact('item', 'listDichVu', 'dichvuChitiet', 'chinhanhNhanhang','daily','hangbay','dataDichvu','listTyGia', 'listCity', 'listOPS', 'loaichiho','dichvudikem','listCS', 'listKT'));
    }
    public function payment(Request $request, $id)
    {
        if(!request()->userLogin()->hasAnyRole([KETOAN,ADMIN,MANAGER,SALE])){
            return response()->redirect(url('manager'));
        }
        $item = OrdersModel::find($id);
        if(empty($item)){
            return response()->redirect(url('manager'));
        }
        if(request()->userLogin()->hasRole(SALE) && ($item->id_sale != request()->userLogin()->id || $item->packages_thucte->isEmpty()) ){
            return response()->redirect(url('manager'));
        }
        
        $this->seoPage('Cập nhật thông tin thanh toán đơn hàng '.$item->id_bill, null);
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
        $trangthaithanhtoan_khachhang = NewsModel::select('namevi','id')->whereType('trang-thai-thanh-toan-khach-hang')->orderBy('numb','asc')->get()->toArray();
        if($item->payment_success==1){
            $trangthaithanhtoan_khachhang = array_filter($trangthaithanhtoan_khachhang, function($v){
                return ($v['id'] != CHUA_THANH_TOAN && $v['id'] != DA_NHAP_CUOC_BAN);
            });
        }
        $trangthaithanhtoan_ncc = NewsModel::select('namevi','id')->whereType('trang-thai-thanh-toan-ncc')->orderBy('numb','asc')->get();
        $disabledCuocBan = false;
        $disabledCuocVon = false;
        if(request()->userLogin()->hasAnyRole([ADMIN,MANAGER])){
            if(in_array($item->payment_status, [DA_CHOT_CONG_NO,DA_THANH_TOAN])){
                $disabledCuocBan = true;
            }
        }
        if(request()->userLogin()->hasAnyRole([SALE])){
            if($item->payment_success==1 || in_array($item->payment_status, [DA_CHOT_CONG_NO,DA_THANH_TOAN])){
                $disabledCuocBan = true;
            }
        }
        if(request()->userLogin()->hasAnyRole([KETOAN])){
            if(in_array($item->payment_status, [DA_CHOT_CONG_NO,DA_THANH_TOAN]) || $item->payment_success==1){
                $disabledCuocBan = true;
            }
            if(in_array($item->payment_status_ncc, [DA_THANH_TOAN_NCC])){
                $disabledCuocVon = true;
            }
        }
        return View::share(['com' => 'manager'])->view('vieworder.payment', compact('item', 'listTyGia', 'payment', 'phuphimua', 'phuphiban', 'loaichiho', 'trangthaichiho','loaichihhkh', 'disabledCuocBan', 'disabledCuocVon', 'trangthaithanhtoan_khachhang', 'trangthaithanhtoan_ncc'));
    }
    public function tracking(Request $request, $id)
    {
        $item = OrdersModel::find($id);
        if(empty($item)){
            return response()->redirect(url('manager'));
        }
        if(!request()->userLogin()->hasAnyRole([ADMIN,MANAGER,CS])){
            return response()->redirect(url('manager'));
        }
        $trangthaixuly = \NINACORE\Models\NewsModel::where('type','trang-thai-xu-ly')->get();
        $sotrangthai = \NINACORE\Models\NewsModel::where('type','so-trang-thai')->get();
        $soghichu = \NINACORE\Models\NewsModel::where('type','so-ghi-chu')->get();

        $courier = TrackingMore::courier()->getAllCouriers();
        $historyOrder = $item->history()->orderBy('created_at', 'desc')->get();
        if(!empty($item->trackingmore_id)){
            $trackingInfo = TrackingMore::tracking()->getTrackingResults(['tracking_numbers' => $item->mathamchieu,'courier_code' => $item->id_thamchieu]);
           
            if($trackingInfo['meta']['code']==200 && !empty($trackingInfo['data'][0]['origin_info']['trackinfo'])){
                foreach($trackingInfo['data'][0]['origin_info']['trackinfo'] as $v){
                    try {
                        $thoigian = \Carbon\Carbon::parse($v['checkpoint_date'])->format('Y-m-d H:i:s');
                    } catch (\Exception $e) {
                        $thoigian = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                    }
                    $historyOrderNew = new \NINACORE\Models\OrderHistoryModel();
                    $historyOrderNew->id_order = $item->id;
                    $historyOrderNew->trangthai = $v['checkpoint_delivery_status'];
                    $historyOrderNew->thoigian = $thoigian;
                    $historyOrderNew->diadiem = $v['location'] ?? '';
                    $historyOrderNew->ghichu = $v['tracking_detail'] ?? '';
                    $historyOrder->push($historyOrderNew);
                }
            }
            $historyOrder=$historyOrder->sortByDesc('thoigian');
        }
        $this->seoPage('Theo dõi đơn hàng '.$item->id_bill, null);
        return View::share(['com' => 'manager'])->view('vieworder.tracking', compact('item', 'sotrangthai', 'soghichu', 'trangthaixuly','courier', 'historyOrder'));
    }
    protected function saveSender($item){
        $sender = $item->info_sender;
        $id = $sender['sender_id'] ?? null;
        $id_ctv = $item->id_ctv ?? null;
        $type = $sender['type'] ?? 'sender';
        $dataSender['fullname'] = $sender['company'] ?? '';
        $dataSender['options']['tenlienhe'] = $sender['fullname'] ?? '';
        $dataSender['email'] = $sender['email'] ?? '';
        $dataSender['phone'] = $sender['phone'] ?? '';
        $dataSender['id_ward'] = $sender['ward_id'] ?? '';
        $dataSender['id_province'] = $sender['province_id'] ?? '';
        $dataSender['options']['address'] = $sender['address'] ?? '';
        $dataSender['id_sale'] = $item->id_sale;
        if($type=='ctv'){
            if(empty($id)){
                $dataSender['code'] = \Func::generateUserCode('CTV');
                 $dataSender['uuid'] = \Func::generate_uuid();
            }
            $save = \NINACORE\Models\UserModel::updateOrCreate(['id' => $id_ctv?:null], $dataSender);
            $dataSender['type'] = 'ctv';
            $dataSender['sender_id'] = $save->id;
            $dataSender['company'] = $save->fullname;
            $dataSender['fullname'] = $save->options['tenlienhe'] ?? '';
            $dataSender['sender_id'] = $save->id;
            $dataSender['province_id'] = $save->id_province;
            $dataSender['ward_id'] = $save->id_ward;
            $item->info_sender = $dataSender;
            $item->info_ctv = \Func::mergeOptionsIntoArray(\NINACORE\Models\UserModel::find($save->id)->toArray());
            $item->save();
        }
        if($type=='sender' || (empty($type) && !empty($id_ctv))){
            if(empty($id)){
                $dataSender['code'] = \Func::generateMemberCode('CUS');
                $dataSender['id_ctv'] = $id_ctv;
                $dataSender['type'] = 'sender';
                $dataSender['uuid'] = \Func::generate_uuid();
            }
            $save = MemberModel::updateOrCreate(['id' => $id?:null], $dataSender);
            $dataSender['type'] = 'sender';
            $dataSender['company'] = $save->fullname;
            $dataSender['fullname'] = $save->options['tenlienhe'] ?? '';
            $dataSender['sender_id'] = $save->id;
            $dataSender['province_id'] = $save->id_province;
            $dataSender['ward_id'] = $save->id_ward;
            unset($dataSender['id_province']);
            unset($dataSender['id_ward']);
            $item->info_sender = $dataSender;
            $item->save();
        }
        
    }
    protected function saveReceiver($item){
        $itemOrdrer = OrdersModel::find($item->id);
        $receiver = $itemOrdrer->info_receiver;
        $id_sale = $itemOrdrer->id_sale ?? null;
        $id_ctv = $itemOrdrer->id_ctv ?? null;
        $id_sender = $itemOrdrer->info_sender['id_sender'] ?? null;
        $type_sender = $itemOrdrer->info_sender['type'] ?? null;
        $id_receiver = $receiver['id'] ?? null;
        
        $dataSave_Receiver['fullname'] = $receiver['company'] ?? '';
        $dataSave_Receiver['phone'] = $receiver['phone'] ?? '';
        $dataSave_Receiver['email'] = $receiver['email'] ?? '';
        $dataSave_Receiver['options']['tenlienhe'] = $receiver['tenlienhe'] ?? '';
        $dataSave_Receiver['options']['id_country'] = $receiver['country_id'] ?? '';
        $dataSave_Receiver['options']['mavung'] = $receiver['mavung'] ?? '';
        $dataSave_Receiver['options']['address'] = $receiver['address'] ?? '';
        $dataSave_Receiver['options']['state'] = $receiver['state'] ?? '';
        $dataSave_Receiver['options']['city'] = $receiver['city'] ?? '';
        $dataSave_Receiver['options']['postcode'] = $receiver['postcode'] ?? '';
        $dataSave_Receiver['id_ctv'] = $id_ctv;
        $dataSave_Receiver['id_sale'] = $id_sale;
        $dataSave_Receiver['type'] = 'receiver';
        if($type_sender=='ctv'){
            $dataSave_Receiver['id_khachhang'] = 0;
        }else{
            $dataSave_Receiver['id_khachhang'] = $id_sender;
        }
        if(empty($id_receiver)){
            $dataSave_Receiver['code'] = \Func::generateMemberCode('CUS');
            $dataSave_Receiver['uuid'] = \Func::generate_uuid();
        }
        $save = MemberModel::updateOrCreate(['id' => $id_receiver?:null], $dataSave_Receiver);
        $receiver['id'] = $save->id;
        $itemOrdrer->info_receiver = $receiver;
        $itemOrdrer->save();
    }
}