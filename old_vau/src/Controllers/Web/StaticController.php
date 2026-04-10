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
use NINACORE\Models\StaticModel;
use NINACORE\Core\Support\Facades\BreadCrumbs;
use NINACORE\Core\Routing\NINARouter;

class StaticController extends Controller
{
    public function index(Request $request, $type)
    {
        $this->seoPage('Quản lý thông tin', null);
        $action = $request->query('act','man');
        return match($action) {
            'man' => $this->man($request, $type),
            'save' => $this->save($request,$type),
            default => $this->man($request,$type),
        };
        
    }
    public function man($request, $type)
    {
        $rowDetail = StaticModel::where('type', $type)->first();
        $config = config('type.static.' . $type);
        if (empty($config)) {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        return View::share(['com' => 'chinh-sach','type'=>$type])->view('static.add', ['static' => $rowDetail,'type'=>$type,'config'=>$config]);
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $id = $request->input('id',null);
        $config = config('type.static.' . $type);
        if (empty($config)) {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        $data['type'] = $type;
        $item = StaticModel::updateOrCreate(['id' => $id?:null], $data);
        if ($item) {
            if (isset($config['images']['photo'])) {
                $file = $request->file('photo');
                $this->insertImge(StaticModel::class, $request, $file, $item->id, 'photo', 'photo');
            }
            response()->redirect(url('chinhsach', ['type' => $type]));
        } else {
            response()->redirect(linkReferer());
        }
    }
}
