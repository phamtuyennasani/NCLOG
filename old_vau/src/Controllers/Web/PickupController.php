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
use NINACORE\Core\Support\Facades\View;
use NINACORE\Traits\TraitSave;
use NINACORE\Models\UserModel;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Models\PickupModel;
use Carbon\Carbon;
use DB;

class PickupController extends  Controller
{
    use TraitSave;
    public $com = 'pickup';
    public function index(Request $request)
    {
        $this->seoPage('Quản lý pickup', null);
        $statusBill = \NINACORE\Models\NewsModel::where('type', 'trang-thai-pickup')->orderBy('numb', 'asc')->get();
        $statusBillChange = $statusBill
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $phuongtien = \NINACORE\Models\NewsModel::where('type', 'phuong-tien')->orderBy('numb', 'asc')->get();
        $chinhanhnhanhang = \NINACORE\Models\NewsModel::where('type', 'chi-nhanh-nhan-hang')->orderBy('numb', 'asc')->get()->toArray();
        $listShipper =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', SHIPPER);
        })->get();
        $listCongtacvien =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', CTV);
        })
        ->when(request()->userLogin()->hasRole(SALE), function ($query) {
            $query->where('id_sale', request()->userLogin()->id);
        })
        ->get();
        $infoUser = collect([])->toJson(JSON_UNESCAPED_UNICODE);
        if(request()->userLogin()->hasRole(CTV)){
            $user = request()->userLogin();
            $infoUser = collect([
                'phone' => $user->phone,
                'company' => $user->fullname,
                'fullname' => $user->options['tenlienhe'] ?? '',
                'address' => $user->options['address'] ?? '',
                'province_id' => $user->id_province,
                'ward_id' => $user->id_ward,
                'email' => $user->email,
            ])->toJson(JSON_UNESCAPED_UNICODE|JSON_HEX_QUOT);
        }
        $listCity = \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('id', 'asc')->get()->toArray();
        return View::with('com', $this->com)->view('pickup.index',compact('statusBill','statusBillChange','phuongtien','listShipper','listCongtacvien','listCity','infoUser','chinhanhnhanhang'));
    }
    public function shipper(Request $request)
    {
        $this->seoPage('Danh sách pickup', null);
        $statusBill = \NINACORE\Models\NewsModel::where('type', 'trang-thai-pickup')->orderBy('numb', 'asc')->get();
        $statusBillChange = $statusBill
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $phuongtien = \NINACORE\Models\NewsModel::where('type', 'phuong-tien')->orderBy('numb', 'asc')->get();
        $listShipper =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', SHIPPER);
        })->get();
        $listCongtacvien =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', CTV);
        })
        ->when(request()->userLogin()->hasRole(SALE), function ($query) {
            $query->where('id_sale', request()->userLogin()->id);
        })
        ->get();
        
        $listCity = \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('id', 'asc')->get()->toArray();
        return View::with('com', $this->com)->view('pickup.shipper',compact('statusBill','statusBillChange','phuongtien','listShipper','listCongtacvien','listCity'));
    }
    public function api(Request $request,$method)
    {
        match ($method) {
            'load-manager' => $this->loadManager($request),
            'get-info-user' => $this->getInfoUser($request),
            'create-pickup' => $this->createPickUp($request),
            'xoa-pickup'    => $this->xoaPickUp($request),
            'fetch-edit-pickup' => $this->fetchEditPickUp($request),
            'load-pickup-shipper' => $this->loadPickupShipper($request),
            'xac-nhan-pickup' => $this->xacNhanPickUp($request),
            'huy-nhan-pickup' => $this->huyNhanPickUp($request),
            'da-nhan-pickup' => $this->daNhanPickUp($request),
            default => json_encode(['status' => 'error', 'message' => 'Method không tồn tại']),
        };
    }
    public function daNhanPickUp(Request $request){
        $id = $request->input('id_pickup', 0);
        $file = $request->file('file_photo');
        $pickup = PickupModel::find($id);
        if(!$pickup){
            return response()->json(['status' => 'error', 'message' => 'Pickup không tồn tại']);
        }
        if(!empty($file)){
            $this->insertImge(PickupModel::class, $request, $file, $pickup->id, 'pickup', 'photo');
        }
        $pickup->id_status = PICKUP_DA_LAY_HANG;
        $pickup->save();
        return response()->json(['status' => 'success', 'message' => 'Đã nhận hàng thành công !']);
    }
    public function huyNhanPickUp(Request $request){
        $id = $request->input('id_pickup', 0);
        $pickup = PickupModel::find($id);
        if(!$pickup){
            return response()->json(['status' => 'error', 'message' => 'Pickup không tồn tại']);
        }
        $pickup->id_status = PICKUP_MOI_TAO;
        $pickup->id_shipper = null;
        $pickup->save();
        return response()->json(['status' => 'success', 'message' => 'Hủy nhận pickup thành công']);
    }
    public function xacNhanPickUp(Request $request){
        $id = $request->input('id_pickup', 0);
        $pickup = PickupModel::find($id);
        if(!$pickup){
            return response()->json(['status' => 'error', 'message' => 'Pickup không tồn tại']);
        }
        $pickup->id_status = PICKUP_DANG_LAY_HANG;
        $pickup->id_shipper = request()->userLogin()->id;
        $pickup->save();
        return response()->json(['status' => 'success', 'message' => 'Xác nhận pickup thành công']);
    }
    public function fetchEditPickUp(Request $request){
        $id = $request->input('id', 0);
        $pickup = PickupModel::find($id);
        if(!$pickup){
            return response()->json(['status' => 'error', 'message' => 'Pickup không tồn tại']);
        }
        $data = $pickup->toArray();
        $pickup['ngayhen'] = Carbon::createFromFormat('Y-m-d H:i:s', $pickup->ngayhen)->format('d/m/Y H:i');
        $pickup['price'] = number_format(($pickup->price?:0), 0, ',', ',');
        $pickup['company'] = $data['info_khachhang']['company'] ?? '';
        $pickup['fullname'] = $data['info_khachhang']['fullname'] ?? '';
        $pickup['phone'] = $data['info_khachhang']['phone'] ?? '';
        $pickup['email'] = $data['info_khachhang']['email'] ?? '';
        $pickup['province_id'] = $data['info_khachhang']['province_id'] ?? '';
        $pickup['ward_id'] = $data['info_khachhang']['ward_id'] ?? '';
        $pickup['address'] = $data['info_khachhang']['address'] ?? '';
        $pickup['id_phuongtien'] = $data['info_pickup']['id_phuongtien'] ?? '';
        $pickup['soluong_kien'] = $data['info_pickup']['soluong_kien'] ?? '';
        $pickup['can_nang'] = $data['info_pickup']['can_nang'] ?? '';
        $pickup['ghichu'] = $data['ghichu'] ?? '';
        $pickup['id_ctv'] = $data['id_ctv'] ?? '';
        $pickup['photo1'] = (!empty($pickup->photo1)) ? assets_photo('pickup','', $pickup->photo1,'') : '';
        $pickup['chinhanhnhanhang'] = $data['info_khachhang']['chinhanhnhanhang'] ?? '';
        return response()->json(['status' => 'success', 'data' => $pickup]);
    }
    public function xoaPickUp(Request $request){
        $list_id = $request->input('list_id', []);
        if(!request()->userLogin()->hasAnyRole([ADMIN])){
            return response()->json(['status' => 'error', 'message' => 'Method not found']);
        }
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách pickup trống, vui lòng thử lại']);
        }
        $pickups = PickupModel::whereIn('id', $list_id)->get();
        foreach($pickups as $pickup){
            if($pickup->photo){
                File::delete(upload('pickup', $pickup->photo, true));
            }
            if($pickup->photo1){
                File::delete(upload('pickup', $pickup->photo1, true));
            }
            $pickup->delete();
        }
        return response()->json(['status' => 'success', 'message' => 'Xóa pickup thành công']);
    }
    public function createPickUp(Request $request){
        $data = $request->input('data', []);
        $id = $data['id'] ?? null;
        $file = $request->file('photo');
        $data['ngayhen'] = Carbon::createFromFormat('d/m/Y H:i', $data['ngayhen'])->format('Y-m-d H:i:s');
        $data['price'] = str_replace([',','.'], '', $data['info_pickup']['price'] ?? '0');
        $data['code'] = PickupModel::generateCode();
        $data['id_user'] = request()->userLogin()->id;
        if(empty($id)) $data['id_status'] = PICKUP_MOI_TAO;
        if(request()->userLogin()->hasRole(CTV)){
            $data['id_ctv'] = request()->userLogin()->id;
        }
        if(empty($data['id'])) $data['id'] = null;
        $pickup = PickupModel::updateOrCreate(['id' => $id??null], $data);
        if(!empty($file)){
            $this->insertImge(PickupModel::class, $request, $file, $pickup->id, 'pickup', 'photo1');
        }
        if($pickup){
            echo json_encode(['status' => 'success', 'message' => (!empty($data['id']) ? 'Cập nhật' : 'Tạo').' yêu cầu pickup thành công']);
        }else{
            echo json_encode(['status' => 'error', 'message' => (!empty($data['id']) ? 'Cập nhật' : 'Tạo').' yêu cầu pickup thất bại']);
        }
    }
    public function getInfoUser(Request $request)
    {
        $id_ctv = $request->input('id_ctv', 0);
        $data = [];
        if($id_ctv != 0){
            $user = UserModel::find($id_ctv);
            if($user){
                $data = [
                    'phone' => $user->phone,
                    'company' => $user->fullname,
                    'fullname' => $user->options['tenlienhe'] ?? '',
                    'address' => $user->options['address'] ?? '',
                    'province_id' => $user->id_province,
                    'ward_id' => $user->id_ward,
                    'email' => $user->email,
                ];
            }
            array_walk_recursive($data, function (&$value) {
                if (is_string($value)) {
                    $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            });
        }
        echo json_encode(['status' => 'success', 'data' => $data], JSON_UNESCAPED_UNICODE);
    }
    public function loadPickupShipper(Request $request){
        $fromdate = \Carbon\Carbon::now()->subDays(30)->startOfDay();
        $todate = \Carbon\Carbon::now()->endOfDay();
        $bill_status = $request->input('pickup_status', 0);
        $id_shipper = request()->userLogin()->id;
        $start = $request->input('start');
        $length = $request->input('length');
        $query = PickupModel::query()
            ->when(!empty($fromdate), function($q) use ($fromdate){
                $q->whereDate('created_at','>=',$fromdate);
            })
            ->when(!empty($todate), function($q) use ($todate){
                $q->whereDate('created_at','<=',$todate);
            })
            ->when(!empty($bill_status), function($q) use ($bill_status){
                $q->where('id_status',$bill_status);
            })
            ->when(($bill_status!=PICKUP_MOI_TAO), function($q) use ($id_shipper){
                $q->where('id_shipper', $id_shipper);
            });
        $recordsFiltered = $recordsTotal = $query->count();
        $query->skip($start)->take($length);
        $dataOrder = $query->orderBy('id_shipper', 'asc')->orderBy('id_status', 'desc')->get();
        $data = [];
        $countOrder = PickupModel::where('id_status', PICKUP_MOI_TAO)->count();
        $now = Carbon::now();
        $thoigianlayhanggannhat = PickupModel::where('id_status', PICKUP_MOI_TAO)
            ->where('ngayhen', '>=', $now)
            ->orderBy('ngayhen', 'asc')     
            ->first();
        if(empty($thoigianlayhanggannhat)){
            $thoigianlayhanggannhat = PickupModel::where('id_status', PICKUP_MOI_TAO)
                ->where('ngayhen', '<', $now)
                ->orderBy('ngayhen', 'desc')     
                ->first();
        }
        // lấy ra record có ngayhen gần với thời gian hiện tại nhất (ưu tiên sắp tới)
        foreach($dataOrder as $key => $v){
            $data[] = [
                'DT_RowId' => 'row_' . $v->id,
                'main_info' =>View::render('pickup.components.main_info', ['stt' => ($start+$key + 1),'id'=>$v->id,'item'=>$v]),
            ];
        }
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $recordsFiltered,
            'recordsTotal' => (int)$recordsTotal,
            'data' => $data,
            'donchuanhan' => $countOrder,
            'thoigianlayhanggannhat' => $thoigianlayhanggannhat ? Carbon::parse($thoigianlayhanggannhat->ngayhen)->format('H:i (d/m/Y)') : null,
        ];
        echo json_encode($dataJson);
    }
    public function loadManager(Request $request)
    {
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-pickup')->orderBy('numb', 'asc')->get()->pluck('id')->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $keyword = $request->input('keywords', null);
        $fromdate = $request->input('fromdate', Carbon::now()->subMonth()->format('d/m/Y'));
        $todate = $request->input('todate', Carbon::now()->format('d/m/Y'));
        $bill_status = $request->input('status', 0);
        $id_shipper = $request->input('id_shipper', null);
        $start = $request->input('start');
        $length = $request->input('length');
        $id_province = $request->input('id_province', null);
        $id_ward = $request->input('id_ward', null);
        $query = PickupModel::query()
            ->when(!empty($fromdate), function($q) use ($fromdate){
                $q->whereDate('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromdate)->startOfDay());
            })
            ->when(!empty($todate), function($q) use ($todate){
                $q->whereDate('created_at','<=',Carbon::createFromFormat('d/m/Y',$todate)->endOfDay());
            })
            ->when(!empty($id_shipper), function($q) use ($id_shipper){
                $q->where('id_shipper', $id_shipper);
            })
            ->when(request()->userLogin()->hasAnyRole([SALE,OPS]), function($q){
                $q->where('id_user', request()->userLogin()->id);
            })
            ->when(request()->userLogin()->hasRole(CTV), function($q){
                $q->where('id_ctv', request()->userLogin()->id);
            })
            ->when(!empty($id_province), function($q) use ($id_province){
                $q->whereHas('city', function($q) use ($id_province){
                    $q->where('id', $id_province);
                });
            })
            ->when(!empty($id_ward), function($q) use ($id_ward){
                $q->whereHas('ward', function($q) use ($id_ward){
                    $q->where('id', $id_ward);
                });
            })
            ->when(!empty($keyword), function($query) use ($keyword){
                $query->where(function($q) use ($keyword){
                    $q->where('code', $keyword)
                    ->orWhereHas('shipper', function($q) use ($keyword){
                        $q->where('fullname', 'like', '%' . trim($keyword) . '%')->orWhere('code',trim($keyword));
                    })
                    ->orWhereHas('user', function($q) use ($keyword){
                        $q->where('fullname', 'like', '%' . trim($keyword) . '%')->orWhere('code',trim($keyword));
                    })
                    ->orWhereHas('phuongtien', function($q) use ($keyword){
                        $q->where('namevi', 'like', '%' . trim($keyword) . '%');
                    });
                });
            });
        $dataClone = clone $query;
        $pickupStatus['all'] = $dataClone->count();
        $statusCounts = $dataClone
            ->reorder()
            ->select('id_status', DB::raw('COUNT(*) as total'))
            ->groupBy('id_status')
            ->get()
            ->mapWithKeys(fn($row) => ["key_{$row->id_status}" => $row->total])
            ->toArray();
        
        array_merge($statusCounts, $pickupStatus);
        $statusCounts = array_merge($pickupStatus, $statusCounts);
        $query->when(!empty($bill_status), function($q) use ($bill_status){
            $q->where('id_status', $bill_status);
        });

        $recordsFiltered = $query->count();
        $query->skip($start)->take($length);
        $dataOrder = $query->orderBy('created_at', 'desc')->get();
        $recordsTotalQuery = PickupModel::when(request()->userLogin()->hasAnyRole([SALE,OPS]), function($q){
                $q->where('id_user', request()->userLogin()->id);
            })
            ->when(request()->userLogin()->hasRole(CTV), function($q){
                $q->where('id_ctv', request()->userLogin()->id);
            });
        $recordsTotal = $recordsTotalQuery->count();
        $data = [];
        foreach($dataOrder as $key => $v){
            $data[] = [
                'DT_RowId' => 'row_' . $v->id,
                'stt' =>View::render('manager.compoment.stt', ['stt' => ($start+$key + 1),'id'=>$v->id]),
                'ten_shipper' =>View::render('pickup.components.ten_shipper', ['item' => $v]),
                'phuong_tien' =>View::render('pickup.components.phuong_tien', ['item' => $v]),
                'nguoi_tao' =>View::render('pickup.components.nguoi_tao', ['item' => $v]),
                'ngay_tao' =>View::render('pickup.components.ngay_tao', ['item' => $v]),
                'ngay_hen_ngay_nhan' =>View::render('pickup.components.ngay_hen_ngay_nhan', ['item' => $v]),
                'trang_thai' =>View::render('pickup.components.trang_thai', ['item' => $v]),
                'chi_phi_cong' =>View::render('pickup.components.chi_phi_cong', ['item' => $v]),
                'ghi_chu' =>View::render('pickup.components.ghi_chu', ['item' => $v]),
                'thaotac' =>View::render('pickup.components.thaotac', ['item' => $v]),
            ];
        }
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $recordsFiltered,
            'recordsTotal' => (int)$recordsTotal,
            'data' => $data,
            'statusCounts' => $statusCounts,
        ];
        echo json_encode($dataJson);
    }
}