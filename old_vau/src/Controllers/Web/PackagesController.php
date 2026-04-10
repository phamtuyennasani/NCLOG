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
use NINACORE\Models\NewsModel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Models\UserModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Models\PackagesModel;
use NINACORE\DatabaseCore\Capsule\Manager as DB;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
class PackagesController extends Controller
{
    use \NINACORE\Traits\TraitSave;
    public $com = 'quan-ly-tai-hang';
    public function index()
    {
        $this->seoPage('Quản lý tải hàng', null);
        if(!request()->userLogin()->hasAnyRole([ADMIN,MANAGER,OPS,CS])){
            return response()->redirect(url('manager'));
        }
        $statusTaiHang = NewsModel::whereType('trang-thai-tai-hang')->orderBy('numb', 'ASC')->get();
        $statusOrder = NewsModel::whereType('trang-thai-xu-ly')->whereIn('id',[MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,HUY])->orderBy('numb', 'ASC')->get();
        $statuspayment = NewsModel::whereType('trang-thai-thanh-toan-khach-hang')->orderBy('numb', 'ASC')->get();
        $listSale = UserModel::whereHas('roles', function ($query) {
            $query->where('name', SALE);
        })->get();
        $listOps = UserModel::whereHas('roles', function ($query) {
            $query->where('name', OPS);
        })->get();
        $statusBillChange = $statusTaiHang
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();

        $statusOrderChange = $statusOrder
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $listPackages = PackagesModel::whereNotIn('status', [TAIHANG_HUY,TAIHANG_DA_XUAT_KHO,TAIHANG_DANG_PHAT_HANG])->whereNull('ngaychottai')->get();
        return View::share(['com' => $this->com])->view('packages.index', compact('statusTaiHang', 'statusOrder', 'statuspayment', 'listSale', 'statusBillChange', 'listOps', 'statusOrderChange', 'listPackages'));
    }
    public function detail(Request $request, $id)
    {
        $package = PackagesModel::find($id);
        if(!request()->userLogin()->hasAnyRole([ADMIN,MANAGER,OPS,CS])){
            return response()->redirect(url('manager'));
        }
        if(empty($package)){
           return response()->redirect(url('taihang.index'));
        }
        $statusOrder = NewsModel::whereType('trang-thai-xu-ly')->whereIn('id',[MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,HUY])->orderBy('numb', 'ASC')->get();
        $listSale = UserModel::whereHas('roles', function ($query) {
            $query->where('name', SALE);
        })->get();
        $statuspayment = NewsModel::whereType('trang-thai-thanh-toan-khach-hang')->orderBy('numb', 'ASC')->get();
        $statusOrderChange = $statusOrder
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $this->seoPage('Quản lý tải hàng '.$package->code, null);
        return View::share(['com' => $this->com])->view('packages.detail', compact('package', 'statusOrder', 'listSale', 'statuspayment', 'statusOrderChange'));
    }

    public function api(Request $request, $method = ''){
        match ($method) {
            'load-tai' => $this->loadTaiHang($request),
            'load-orders' => $this->loadOrders($request),
            'tao-tai' => $this->CreatePackages($request),
            'xoa-tai-hang' => $this->DeletePackage($request),
            'add-order-to-package' => $this->AddOrderToPackage($request),
            'huy-tai-hang' => $this->HuyPackage($request),
            'remove-orders-from-package' => $this->RemoveOrdersFromPackage($request),
            'update-package-status' => $this->UpdatePackageStatus($request),
            default => response()->json(['status' => 'error', 'message' => 'Method not found']),
        };
    }
    public function UpdatePackageStatus(Request $request){
        $id_package = $request->input('id_package','');
        $status = $request->input('status','');
        if(empty($id_package)){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        if(empty($status)){
            return response()->json(['status' => 'error', 'message' => 'Trạng thái tải hàng không được để trống, vui lòng thử lại']);
        }
        $package = PackagesModel::find($id_package);
        if(!$package){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        $package->status = $status;
        if($status == TAIHANG_DA_XUAT_KHO){
            $package->ngayxuat = Carbon::now();
            $package->orders->each(function($order){
                $order->bill_status = DUYET_XUAT_HANG;
                $order->save();
            });
        }
        if($status == TAIHANG_DANG_PHAT_HANG){
            $package->orders->each(function($order){
                $ngaygiaodukien = (int)($order?->getdichvu?->options2['ngaygiao'])?:5;
                $order->bill_status = DANG_PHAT_HANG;
                $order->ngayxuathang = Carbon::now();
                $order->ngaygiaodukien = Carbon::now()->addDays($ngaygiaodukien);
                $order->save();
            });
        }
        if($status == TAIHANG_DA_CAP_NHAT){
            $package->ngaychottai = Carbon::now();
        }
        
        $package->save();
        return response()->json(['status' => 'success', 'message' => 'Cập nhật trạng thái tải hàng thành công']);
    }
    public function RemoveOrdersFromPackage(Request $request){
        $list_orders = $request->input('list_id', []);
        $id_package = $request->input('id_package','');
        if(empty($list_orders)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách đơn hàng trống, vui lòng thử lại']);
        }
        if(empty($id_package)){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        $package = PackagesModel::find($id_package);
        if(!$package){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        $ordersDetails = $package->details()->whereIn('id_order', $list_orders)->get();;
        foreach($ordersDetails as $orderDetail){
            $orderDetail->delete();
        }
        return response()->json(['status' => 'success', 'message' => 'Xóa đơn hàng khỏi tải hàng thành công']);
    }
    public function AddOrderToPackage(Request $request){
        $list_orders = $request->input('list_orders', []);
        
        $id_package = $request->input('id_package','');
        if(empty($list_orders)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách đơn hàng trống, vui lòng thử lại']);
        }
        if(empty($id_package)){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        $package = PackagesModel::find($id_package);
        if(!$package){
            return response()->json(['status' => 'error', 'message' => 'Tải hàng không tồn tại, vui lòng thử lại']);
        }
        $orders = OrdersModel::whereIn('id', json_decode($list_orders,true))->get();
        foreach($orders as $order){
            $order->packageDetails()->create([
                'id_package' => $package->id,
                'id_order' => $order->id,
            ]);
        }
        return response()->json(['status' => 'success', 'message' => 'Thêm đơn hàng vào tải hàng thành công']);
    }
    public function HuyPackage(Request $request){
        $list_id = $request->input('list_id', []);
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách tài hàng trống, vui lòng thử lại']);
        }
        $taiHangs = PackagesModel::whereIn('id', $list_id)->get();
        foreach($taiHangs as $taiHang){
            $taiHang->status = TAIHANG_HUY;
            $taiHang->details()->delete();
            $taiHang->save();
        }
        return response()->json(['status' => 'success', 'message' => 'Hủy tài hàng thành công']);
    }
    public function DeletePackage(Request $request){
        $list_id = $request->input('list_id', []);
        if(empty($list_id)){
            return response()->json(['status' => 'error', 'message' => 'Danh sách tài hàng trống, vui lòng thử lại']);
        }
        $taiHangs = PackagesModel::whereIn('id', $list_id)->get();
        foreach($taiHangs as $taiHang){
            if(!empty($taiHang->photo_qr)){
                File::delete(upload('package', $taiHang->photo_qr, true));
            }
            if(!empty($taiHang->photo_bar_code)){
                File::delete(upload('package', $taiHang->photo_bar_code, true));
            }
            $taiHang->details()->delete();
            $taiHang->delete();
        }
        return response()->json(['status' => 'success', 'message' => 'Xóa tài hàng thành công']);
    }
    public function CreatePackages(Request $request){
        $code = $request->input('ma_tai','');
        $id_ops = $request->input('id_ops','');
        if(empty($code)){
            return response()->json(['status' => 'error', 'message' => 'Mã tải hàng không được để trống']);
        }
        if(PackagesModel::where('code', $code)->exists()){
            return response()->json(['status' => 'error', 'message' => 'Mã tải hàng đã tồn tại, vui lòng thử lại']);
        }
        $data['code'] = $code;
        $data['status'] = TAIHANG_MOI_TAO;
        if(request()->userLogin()->hasRole(OPS)){
            $data['id_ops'] = request()->userLogin()->id;
        }else{
            $data['id_ops'] = $id_ops;
        }
        $package = PackagesModel::create($data);
        if($package){
            $qr = new QrCode(
                data: $package->code,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::Low,
                size: 250,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 0, 0),
                backgroundColor: new Color(255, 255, 255),
            );
            $writer = new SvgWriter();
            $result = $writer->write($qr);
            $filename = md5($package->code);
            $result->saveToFile(upload_path().'/package/qr_'.$filename.'_'.$package->id.'.svg');
            $package->photo_qr = 'qr_'.$filename.'_'.$package->id.'.svg';
            $package->save();

            $barcode = (new \Picqer\Barcode\Types\TypeCode128())->getBarcode($package->code);
            $renderer = new \Picqer\Barcode\Renderers\SvgRenderer();
            $renderer->setForegroundColor([0, 0, 0]); 
            $renderer->setBackgroundColor([255, 255, 255]);
            $renderer->setSvgType($renderer::TYPE_SVG_INLINE);
            $renderer->setSvgType($renderer::TYPE_SVG_STANDALONE);
            $barCode = $renderer->render($barcode, 570, 125); 
            file_put_contents(upload_path().'/package/barcode_'.(str_replace(' ', '', $package->code)).'_'.$package->id.'.svg', $barCode);
            $package->photo_bar_code = 'barcode_'.(str_replace(' ', '', $package->code)).'_'.$package->id.'.svg';
            $package->save();
            return response()->json(['status' => 'success', 'message' => 'Tạo tải hàng thành công', 'data' => $package]);
        }else{
            return response()->json(['status' => 'error', 'message' => 'Tạo tải hàng thất bại']);
        }
    }
    public function loadOrders(Request $request){
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-xu-ly')->whereIn('id',[MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,HUY])->orderBy('numb', 'asc')->get()->pluck('id')->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $keyword = $request->input('keywords', null);
        $fromdate = $request->input('fromdate', Carbon::now()->subMonth()->format('d/m/Y'));
        $todate = $request->input('todate', Carbon::now()->format('d/m/Y'));
        $bill_status = $request->input('idbillstatus', null);
        $id_sale = $request->input('id_sale', null);
        $id_ctv = $request->input('id_ctv', null);
        $id_package = $request->input('id_package', null);
        $payment_khachhang = $request->input('payment_khachhang', null);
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
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            });
            if(!empty($id_package)){
                $query->whereHas('packageDetails', function($q) use ($id_package){
                    $q->whereHas('package', function($q2) use ($id_package){
                        $q2->where('id', $id_package);
                    });
                });
            }
            else{
                $query->doesntHave('packageDetails');
            }
            $query->when(!empty($keyword), function($query) use ($keyword){
                $query->where('id_bill', 'like', '%' . trim($keyword) . '%')
                ->orWhereHas('sale', function($q) use ($keyword){
                    $q->where('fullname', 'like', '%' . trim($keyword) . '%');
                })
                ->when(request()->userLogin()->hasAnyRole([ADMIN, OPS, MANAGER]),function($q) use ($keyword){
                    $q->orWhereHas('ctv', function($q2) use ($keyword){
                        $q2->where('fullname', 'like', '%' . trim($keyword) . '%')
                        ->orWhere('code', 'like', '%' . trim($keyword) . '%');
                    });
                    $q->orWhereHas('sale', function($q3) use ($keyword){
                        $q3->where('fullname', 'like', '%' . trim($keyword) . '%')
                        ->orWhere('code', 'like', '%' . trim($keyword) . '%');
                    });
                });
            });
        $dataClone = clone $query;
        $pickupStatus['all'] = $dataClone->whereIn('bill_status', [MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,HUY])->count();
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
        },function($q) use ($id_package){
            if(empty($id_package)){
                $q->whereIn('bill_status', [MOI_TAO,DA_XAC_NHAN,DA_NHAN_HANG,HUY]);
            }
        });
        
        $dataOrder = $query->orderBy('created_at', 'desc')->get();
        $data = [];
        foreach($dataOrder as $key => $v){
            $data[] = [
                'DT_RowId' => 'row_order_' . $v->id,
                'DT_RowClass' => 'row_package !border-[#8C8C8C]/10',
                'stt' =>View::render('packages.components.orders.stt', ['id'=>$v->id]),
                'stt2' =>View::render('packages.components.orders.stt2', ['stt' => ($key + 1),'id'=>$v->id]),
                'madonhang' => View::render('packages.components.orders.madonhang', ['item'=>$v]),
                'ngaytao' => View::render('packages.components.orders.ngaytao', ['item'=>$v]),
                'ngayxuat' => View::render('packages.components.orders.ngayxuat', ['item'=>$v]),
                'salephutrach' => View::render('packages.components.orders.salephutrach', ['item'=>$v]),
                'cannang' => View::render('packages.components.orders.cannang', ['item'=>$v]),
                'trangthai' => View::render('packages.components.orders.trangthai', ['item'=>$v]),
                'thaotac' => View::render('packages.components.orders.thaotac', ['item'=>$v]),
                'dataview'=>View::render('packages.components.orders.dataview', ['item'=>$v])
            ];
        }
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $query->count(),
            'recordsTotal' => $query->count(),
            'data' => $data,
            'statusCounts' => $statusCounts,
            'allStatus' => [],
        ];
        return response()->json($dataJson);
    }
    public function loadTaiHang(Request $request){
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-tai-hang')->orderBy('numb', 'asc')->get()->pluck('id')->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        $fromdate = $request->input('fromdate', Carbon::now()->subMonth()->format('d/m/Y'));
        $todate = $request->input('todate', Carbon::now()->format('d/m/Y'));
        $status = $request->input('status_package', null);
        $start = $request->input('start');
        $length = $request->input('length');
        $query = PackagesModel::query()
         ->when(!empty($fromdate), function($q) use ($fromdate){
            $q->whereDate('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromdate)->startOfDay());
        })
        ->when(!empty($todate), function($q) use ($todate){
            $q->whereDate('created_at','<=',Carbon::createFromFormat('d/m/Y',$todate)->endOfDay());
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
        $query->when(!empty($status), function($q) use ($status){
            $q->whereStatus($status);
        });
        $totalRecords = $query->count();
        $query->skip($start)->take($length);
        $dataPackages = $query->orderBy('created_at', 'desc')->get();
        $dataCount = $dataPackages->count();
        $data = [];
        foreach($dataPackages as $k => $v){
            $data[] = [
                'DT_RowId' => 'row_package_' . $v->id,
                'DT_RowClass' => 'row_package !border-[#8C8C8C]/10',
                'stt' => View::render('packages.components.package.stt', ['stt' => $k + 1 + (int)$start,'item' => $v]),
                'matai' => View::render('packages.components.package.matai', ['item' => $v]),
                'ngaytao' => View::render('packages.components.package.ngaytao', ['item' => $v]),
                'ngayxuat' => View::render('packages.components.package.ngayxuat', ['item' => $v]),
                'ops_phutrach' => View::render('packages.components.package.ops_phutrach', ['item' => $v]),
                'trangthai' => View::render('packages.components.package.trangthai', ['item' => $v]),
                'cannang' => View::render('packages.components.package.cannang', ['item' => $v]),
                'dataview'=>View::render('packages.components.package.dataview', ['item' => $v])
            ];
        }
        $dataJson = [
            'draw' => $request->input('draw', 0),
            'recordsFiltered' => $totalRecords,
            'recordsTotal' => $dataCount,
            'statusCounts' => $statusCounts,
            'data' => $data,
        ];
        return response()->json($dataJson);
    }
}