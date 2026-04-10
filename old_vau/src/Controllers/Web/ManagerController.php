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

use Carbon\Carbon;
use NINACORE\Models\OrdersModel;
use Illuminate\Http\Request;
use NINACORE\Controllers\Controller;
use NINACORE\Core\Support\Facades\View;
use GuzzleHttp\Client;

class ManagerController extends Controller
{
    public $com = 'manager';
    public function index(Request $request)
    {
       

        $this->seoPage('Quản lý đơn hàng', null);
        $statusBill = \NINACORE\Models\NewsModel::where('type', 'trang-thai-xu-ly')->orderBy('numb', 'asc')->get();
        $pickupStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-pickup')->orderBy('numb', 'asc')->get();
        $paymentStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-thanh-toan-khach-hang')->orderBy('numb', 'asc')->get();
        $paymentNCCStatus = \NINACORE\Models\NewsModel::where('type', 'trang-thai-thanh-toan-ncc')->orderBy('numb', 'asc')->get();
        $chinhanh = \NINACORE\Models\NewsModel::where('type', 'chi-nhanh-nhan-hang')->orderBy('numb', 'asc')->get();
        $dichvu = \NINACORE\Models\NewsModel::where('type', 'dich-vu')->orderBy('numb', 'asc')->get();
        $daily = \NINACORE\Models\NewsModel::where('type', 'dai-ly')->orderBy('numb', 'asc')->get();
        $listCongtacvien =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', CTV);
        })
        ->when(request()->userLogin()->hasRole(SALE), function ($query) {
            $query->where('id_sale', request()->userLogin()->id);
        })
        ->get();
        $listSale =  \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', SALE);
        })->get();
        $statusBillChange = $statusBill
            ->pluck('id')
            ->mapWithKeys(fn($id) => ["key_{$id}" => 0])
            ->prepend(0, 'all') 
            ->toArray();
        
        $listTaiHang = \NINACORE\Models\PackagesModel::orderBy('created_at', 'desc')->get();
        $listCongNo = \NINACORE\Models\CongNoModel::orderBy('created_at', 'desc')->get();

        $dataReturn = compact('statusBill', 'statusBillChange', 'pickupStatus', 'paymentStatus', 'paymentNCCStatus', 'chinhanh', 'dichvu', 'daily', 'listCongtacvien', 'listSale', 'listTaiHang', 'listCongNo');
        return View::with('com', $this->com)->view('manager.index', $dataReturn);
        
    }
}
