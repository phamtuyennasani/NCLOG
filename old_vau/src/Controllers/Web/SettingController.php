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
use NINACORE\Models\SettingModel;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Writer\Ods\Settings;

class SettingController extends Controller
{
    use TraitSave;
    public function index(Request $request)
    {
        $act = $request->query('act', 'man');
        $this->seoPage('Quản lý cấu hình chung', null);
        return match ($act) {
            'save' => $this->save($request),
            default => $this->edit($request),
        };
        
        
    }
    public function edit(Request $request)
    {
        $item = SettingModel::first();
        
        if (empty($item)) {
            return transfer('Dữ liệu không tồn tại', '', url('company'));
        }
        return View::share(['com' => 'company'])->view('setting.add', compact('item'));
    }
    public function save(Request $request)
    {
        $data = $request->input('data');
        $id = $request->input('id');
        $data = \Func::clean_array_values($data);
        $item = SettingModel::updateOrCreate(['id' => $id ?? null], $data);
        if ($item) {
            $file = $request->file('file');
            $this->insertImge(SettingModel::class, $request, $file, $item->id, 'photo', 'photo');
            response()->redirect(url('company'));
        } else {
            response()->redirect(linkReferer());
        }
    }
}
