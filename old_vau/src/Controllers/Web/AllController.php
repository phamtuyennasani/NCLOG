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
use NINACORE\Models\PhotoModel;
use NINACORE\Models\SettingModel;
use NINACORE\Models\NewsModel;
use NINACORE\Models\StaticModel;
use NINACORE\Models\ExtensionsModel;
use NINACORE\Models\ProductListModel;
use NINACORE\Models\NewsListModel;
use NINACORE\Models\ProductCatModel;
use NINACORE\Core\Container;
use Statistic;

class AllController extends Controller
{
    function composer($view): void
    {
        $lang = session()->get('locale');
        $all = remember('all', 0, function () {
            // $statistic = new Statistic();
            $logoPhoto = PhotoModel::where('type', 'logo')->first();
            $favicon = PhotoModel::where('type', 'favicon')->first();
            $social = PhotoModel::where('type', 'social')->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])->orderBy('numb', 'asc')->orderBy('id', 'desc')->get();
            $chinhsach =  NewsModel::where('type', '=', 'chinh-sach')
                ->whereRaw("FIND_IN_SET(?, status)", ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();
            
            $setting = SettingModel::select('*')->first();
            $optSetting = $setting['options'];
            
            foreach($optSetting as $key => $v) {
                $setting[$key] = $v;
            }
            $thongbao = collect([]);
            $configType = json_decode(json_encode(config('type')));
            if(\Auth::guard('admin')->check()){
                if(\Auth::guard('admin')->user()->hasAnyRole([SALE,OPS,CS,KETOAN,MANAGER,ADMIN])){
                    $thongbao = NewsModel::where('type', 'thong-bao')->where('noibo',1)->orderBy('numb','asc')->get();
                }else if(\Auth::guard('admin')->user()->hasAnyRole([CTV])){
                    $thongbao = NewsModel::where('type', 'thong-bao')->where('khachhang',1)->orderBy('numb','asc')->get();
                }else{
                    $thongbao = collect([]);
                }
            }
            return get_defined_vars();
        });
        $all['sluglang'] = 'slugvi';
        $all['lang'] = $lang;
        $view->includeScope = true;
        $view->share($all);
    }
}
