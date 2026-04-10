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
use Illuminate\Http\Request;
use NINACORE\Controllers\Controller;
use NINACORE\Core\Support\Facades\View;
use GuzzleHttp\Client;
use NINACORE\Models\NewsModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Core\Support\Facades\DB;

class ThongKeController extends Controller
{
    public $com = 'thongke';
    public function index(Request $request)
    {
        $this->seoPage('Thống kê', null);
        $FormDateRaw = $request->query('FormDate', Carbon::now()->subDay(30)->format('d/m/Y'));
        $ToDateRaw = $request->query('ToDate', Carbon::now()->format('d/m/Y'));
        $id_daily = $request->query('id_daily', 0);
        $id_chinhanh = $request->query('id_chinhanh', 0);
        $id_sale = $request->query('id_sale', 0);
        $FormDate = Carbon::createFromFormat('d/m/Y', $FormDateRaw);
        $ToDate = Carbon::createFromFormat('d/m/Y', $ToDateRaw);

        
        $Listchinhanh = NewsModel::where('type', 'chi-nhanh-nhan-hang')->get();
        $Listdaily = NewsModel::where('type', 'dai-ly')->get();
        $listSale = $this->getUserByRole(SALE);


        $OrderItem = OrdersModel::whereBetween('created_at', [$FormDate->startOfDay(), $ToDate->endOfDay()])
            ->when(!empty($id_daily), function ($query) use ($id_daily) {
                $query->whereRaw("JSON_UNQUOTE(dichvu->'$.id_daily') = ?", [$id_daily]);
            })
            ->when(!empty($id_chinhanh), function ($query) use ($id_chinhanh) {
                $query->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($id_sale), function ($query) use ($id_sale) {
                $query->where('id_sale', $id_sale);
            })
            ->when(request()->userLogin()->hasRole(SALE), function ($query) {
                $query->where('id_sale', request()->userLogin()->id);
            })
            ->when(request()->userLogin()->hasRole(CTV), function ($query) {
                $query->where('id_ctv', request()->userLogin()->id);
            })
            ->get();
        $tongsodon = $OrderItem->count();
        $tongcannang_bandau = $OrderItem->map(function ($item) {
            return $item->packages_thucte()->sum('g_weight');
        })->sum();
        $tongcannang_tinhphi = $OrderItem->map(function ($item) {
            return $item->packages_thucte()->sum('c_weight');
        })->sum();
        $tongdoanhthu = $OrderItem->map(function ($item) {
            return ($item->cuocbanall['tong_cuoc'] ?? 0);
        })->sum();
        $tongphuphi = $OrderItem->map(function ($item) {
            return $item->tongphuphicuocban ?? 0;
        })->sum();
        $tongdoanhthu_chuathanhtoan = $OrderItem->map(function ($item) {
            if($item->payment_status != DA_THANH_TOAN){
                return (@$item->cuocbanall['don_gia']?:0 + @$item->cuocbanall['vat_calc']?:0) ?? 0;
            }else{
                return 0;
            }
        })->sum();
        $tongdonco_cuocban = $OrderItem->map(function ($item) {
            if((@$item->cuocbanall['don_gia'] ?? 0) > 0){
                return 1;
            }else{
                return 0;
            }
        })->sum();
        $tongdonco_phuphi = $OrderItem->map(function ($item) {
            if(($item->tongphuphicuocban ?? 0) > 0){
                return 1;
            }else{
                return 0;
            }
        })->sum();
        $tongdon_chuathanhtoan = $OrderItem->map(function ($item) {
            if($item->payment_status != DA_THANH_TOAN && @$item->cuocbanall['don_gia'] ?? 0 > 0){
                return 1;
            }else{
                return 0;
            }
        })->sum();
        $tong_vat = $OrderItem->map(function ($item) {
            return ($item->cuocbanall['tong_vat']) ?? 0;
        })->sum();
        $tong_hhkd = $OrderItem->map(function ($item) {
            return ($item->cuocvonall['bonus_sale']) ?? 0;
        })->sum();
        $tong_loinhuan = $OrderItem->map(function ($item) {
            return ($item->payment['loi_nhuan']) ?? 0;
        })->sum();
        $listSaleTop = \NINACORE\Models\UserModel::whereHas('roles', function ($query) {
            $query->where('name', SALE);
        })->select('fullname','code','id','avatar')->with(['orders'])
        ->withCount(['orders' => function ($query){
            $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
        }])
        ->get()->map(function ($sale) {
            $sale->tongdon = $sale->orders->count();
            $sale->total_cuocban = $sale->orders->sum(function ($order) {
                return @$order->cuocbanall['tong_cuoc'];
            });
            $sale->tongcannang_bandau = $sale->orders->sum(function ($order) {
                return $order->packages_thucte()->sum('g_weight');
            });
            $sale->total_cuocban = $sale->orders->sum(function ($order) {
                return @$order->cuocbanall['tong_cuoc'];
            });
            $sale->tongcannang_tinhphi = $sale->orders->sum(function ($order) {
                return $order->packages_thucte()->sum('c_weight');
            });
            return $sale;
        })->sortByDesc('total_cuocban')->values()->toArray();

        $listQuocgia = NewsModel::select('id','namevi','photo')
            ->where('type', 'country')
            ->with(['orders'])
            ->withCount(['orders' => function ($query) use ($FormDate, $ToDate, $id_daily, $id_chinhanh, $id_sale) {
                $query->whereBetween('created_at', [$FormDate->startOfDay(), $ToDate->endOfDay()])
                ->when(!empty($id_daily), function ($query) use ($id_daily) {
                    $query->whereRaw("JSON_UNQUOTE(dichvu->'$.id_daily') = ?", [$id_daily]);
                })
                ->when(!empty($id_chinhanh), function ($query) use ($id_chinhanh) {
                    $query->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
                })
                ->when(!empty($id_sale), function ($query) use ($id_sale) {
                    $query->where('id_sale', $id_sale);
                })
                ->when(request()->userLogin()->hasRole(SALE), function ($query) {
                    $query->where('id_sale', request()->userLogin()->id);
                })->when(request()->userLogin()->hasRole(CTV), function ($query) {
                    $query->where('id_ctv', request()->userLogin()->id);
                });
            }])
            ->get()
            ->map(function ($quocgia) {
                $quocgia->total_donhang = $quocgia->orders_count;
                $quocgia->tongcannang_tinhphi = $quocgia->orders->sum(function ($order) {
                    return $order->packages_thucte()->sum('c_weight');
                });
                $quocgia->total_cuocban = $quocgia->orders->sum(function ($order) {
                    return @$order->cuocbanall['tong_cuoc']??0;
                });
                $quocgia->tongloinhuan = $quocgia->orders->map(function ($order) {
                    return ($order->payment['loi_nhuan']) ?? 0;
                })->sum();
                $quocgia->tysuat = $quocgia->total_cuocban > 0 ? round(($quocgia->tongloinhuan * 100) / $quocgia->total_cuocban, 2) : 0;
                $quocgia->sodon_dagiao = $quocgia->orders->where('bill_status', DA_GIAO)->count();
                $quocgia->tylegiao = $quocgia->total_donhang > 0 ? round(($quocgia->sodon_dagiao * 100) / $quocgia->total_donhang, 2) : 0;
                return $quocgia;
            })
            ->filter(function ($item) {
                return $item->total_donhang > 0;
            })
            ->sortByDesc('total_donhang')
            ->values();
        $listThongbao = NewsModel::where('type','thong-bao')
            ->orderBy('created_at','desc')
            ->when(request()->userLogin()->hasAnyRole([SALE,OPS,KETOAN,CS,MANAGER]), function ($query) {
                $query->where('noibo', 1);
            })
            ->when(request()->userLogin()->hasRole(CTV), function ($query) {
                $query->where('khachhang', 1);
            })
            ->limit(10)
            ->get();



        $dataCompat = compact('FormDate', 'ToDate', 'Listchinhanh', 'Listdaily', 'listSale','tongsodon','tongcannang_bandau','tongcannang_tinhphi','tongdoanhthu','tongphuphi','tongdoanhthu_chuathanhtoan','tongdonco_cuocban','tongdonco_phuphi','tongdon_chuathanhtoan','tong_vat','tong_hhkd','tong_loinhuan','listSaleTop','listQuocgia','listThongbao');
        return View::with('com', $this->com)->view('thongke.index', $dataCompat);
    }
    protected function getUserByRole($roleName)
    {
        $users = \NINACORE\Models\UserModel::whereHas('roles', function ($query) use ($roleName) {
            $query->where('name', $roleName);
        })->get();
        return $users;
    }
}
