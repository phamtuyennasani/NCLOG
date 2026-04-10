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
use NINACORE\Models\SettingModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Controllers\Controller;
use Func;

class PrintController extends Controller
{
    public function bill(Request $request,$idbill)
    {
        $cvck = $request->input('cvck',0);
        $dataBill = OrdersModel::where('id_bill', $idbill)->first();
        $setting = \Func::mergeOptionsIntoArray(SettingModel::first()->toArray());
        return view('vieworder.print.bill', compact('dataBill', 'setting','cvck'));
    }
    public function label($idbill = null)
    {
        $dataBill = OrdersModel::where('id_bill', $idbill)->first();
        $infoCTV = $dataBill?->ctv??[];
        $setting = \Func::mergeOptionsIntoArray(SettingModel::first()->toArray());
        if(!empty($infoCTV['avatar'])){
            $photo = assets_photo('user', '', $infoCTV['avatar']);
        }else{
            $photo = assets_photo('photo', '', $setting['photo']);
        }
        
        return view('vieworder.print.label', compact('dataBill', 'setting','photo', 'infoCTV'));
    }
}
