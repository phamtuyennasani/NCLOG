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
use NINACORE\Core\Support\Facades\File;
use NINACORE\Models\MemberModel;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Models\CongTacVienModel;
use NINACORE\Models\UserModel;
use NINACORE\Models\NewsModel;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\View;
class CustomerController extends Controller
{
    use TraitSave;
    public $com = 'customer';
    public function index(Request $request, $type, $method = null)
    {
        $this->seoPage('Quản lý khách hàng', null);
        match ($method) {
            'edit' => $this->edit($type, $request->query('id')),
            'add' => $this->add($type),
            'save' => $this->save($request, $type),
            'delete' => $this->delete($request, $type),
            default => $this->get($request, $type)
        };
    }
    public function get(Request $request, $type)
    {
        $config = config('type.member.' . $type);
        $items = MemberModel::where('type', $type)
            ->when(request()->userLogin()->hasRole(SALE), function ($query) {
                $query->where('id_sale', request()->userLogin()->id);
            })
            ->when(request()->userLogin()->hasRole(CTV), function ($query) {
                $query->where('id_ctv', request()->userLogin()->id);
            })
            ->orderBy('id', 'desc')->paginate(11);
        $type = $type;
        $view = ($type=='sender') ? 'customer.index' : 'customer.index_receiver';
        return View::share(['com' => $this->com, 'type' => $type])->view($view, compact('items', 'type', 'config'));
    }
    public function add($type)
    {
        $config = config('type.member.' . $type);
        $com = $this->com;
        $type = $type;
        $salePhutrach = UserModel::whereHas('roles', function ($query) {
            $query->where('name', 'sale');
        })
        ->orderBy('id', 'desc')->get();
        $countrys = NewsModel::select('id', 'namevi', 'options2')->where('type','country')
        ->get()
        ->map(function ($item) {
            $item->code = $item->options2['code'] ?? '';
            $item->mavung = $item->options2['mavung'] ?? '';
            return $item;
        });
        $view = ($type=='sender') ? 'customer.add' : 'customer.add_receiver';
        return View::share(['com' => $this->com, 'type' => $type])->view($view, compact('type', 'config', 'com','type', 'salePhutrach', 'countrys'));
    }
    public function edit($type, $id)
    {
        $config = config('type.member.' . $type);
        $item = MemberModel::find($id);
        if (!$item) {
            response()->redirect(linkReferer());
        }
        $com = $this->com;
        $type = $type;
        $salePhutrach = UserModel::whereHas('roles', function ($query) {
            $query->where('name', 'sale');
        })->orderBy('id', 'desc')->get();
        if($item->id_sale){
            $ctvPhutrach = CongTacVienModel::where('id_sale',$item->id_sale)->orderBy('id','desc')->get();
        }
        $customers = MemberModel::where('type','sender')
                    ->when(!empty($item->id_sale), function($query) use ($item){
                        $query->where('id_sale',$item->id_sale);
                    })
                    ->when(!empty($item->id_ctv), function($query) use ($item){
                        $query->where('id_ctv',$item->id_ctv);
                    })
                    ->orderBy('id','desc')->get();
        $countrys = NewsModel::select('id', 'namevi', 'options2')->where('type','country')
        ->get()
        ->map(function ($item) {
            $item->code = $item->options2['code'] ?? '';
            $item->mavung = $item->options2['mavung'] ?? '';
            return $item;
        });
        $view = ($type=='sender') ? 'customer.add' : 'customer.add_receiver';
        return View::share(['com' => $this->com, 'type' => $type])->view($view, compact('item', 'type', 'config', 'com','type', 'salePhutrach','ctvPhutrach','countrys','customers'));
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $data['type'] = $type;
        $id = $request->input('id',null);
        if (empty($data['code'])) {
            $data['code'] = $this->nhanSuCode('CUS');
        }
        if(empty($data['uuid'])){
            $data['uuid'] = Func::generate_uuid();
        }
        $item = MemberModel::updateOrCreate(['id' => $id], $data);
        if ($item) {
            response()->redirect(url($this->com, ['type' => $type, 'method' => '']));
        } else {
            response()->redirect(linkReferer());
        }
    }
    public function delete(Request $request, $type)
    {
        $ids = $request->query('ids');
        if (empty($ids)) {
            response()->redirect(url($this->com, ['type' => $type, 'method' => '']));
        } else {
            $id = explode(',', $ids);
            $config = config('type.member.' . $type);
            $items = MemberModel::whereIn('id', $id);
            foreach ($items->get() as $item) {
                $item->delete();
            }
            response()->redirect(url($this->com, ['type' => $type, 'method' => '']));
        }
    }
    public function nhanSuCode($type)
    {
        do {
            $num = '';
            for ($i = 0; $i < 5; $i++) {
                $num .= random_int(0, 9);
            }
            $code = $type . $num;
        } while (MemberModel::where('code', $code)->exists());

        return $code;
    }
}