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
use NINACORE\Core\Support\JsonResponse;
use NINACORE\Models\CongTacVienModel;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Core\Support\Facades\Hash;
use NINAPermission\Models\Role;

class CTVController extends Controller
{
    use JsonResponse, TraitSave;
    public $com = 'khachhang';
    public function index(Request $request, $method = null)
    {
        $this->seoPage('Quản lý cộng tác viên', null);
        match ($method) {
            'edit' => $this->edit('ctv', $request->query('id')),
            'add' => $this->add('ctv'),
            'save' => $this->save($request, 'ctv'),
            'delete' => $this->delete($request, 'ctv'),
            default => $this->get($request, 'ctv')
        };
    }
    public function get(Request $request, $type)
    {
        $config = config('type.nhansu.' . $type);
        $keywords = $request->query('keyword');
        $items = CongTacVienModel::whereHas('roles', function ($query) use ($type) {
            $query->where('name', $type);
        })->when(!empty($keywords), function ($query) use ($keywords) {
            $query->where(function ($q) use ($keywords) {
                $q->where('fullname', 'like', '%' . $keywords . '%')
                    ->orWhere('email', 'like', '%' . $keywords . '%')
                    ->orWhere('phone', 'like', '%' . $keywords . '%')
                    ->orWhere('code', 'like', '%' . $keywords . '%');
            });
        })
        ->when(request()->userLogin()->hasRole('sale'), function ($query) {
            $query->where('id_sale', request()->userLogin()->id);
        })
        ->orderBy('id', 'desc')->paginate(11);
        return View::share(['com' => $this->com, 'type' => $type])->view('ctv.index', compact('items', 'type', 'config'));
    }
    public function add($type)
    {
        $config = config('type.nhansu.' . $type);
        $salePhutrach = CongTacVienModel::whereHas('roles', function ($query) {
            $query->where('name', 'sale');
        })->orderBy('id', 'desc')->get();
        return View::share(['com' => $this->com, 'type' => $type])->view('ctv.add', compact('type', 'config','salePhutrach'));
    }
    public function edit($type, $id)
    {
        $config = config('type.nhansu.' . $type);
        $salePhutrach = CongTacVienModel::whereHas('roles', function ($query) {
            $query->where('name', 'sale');
        })->orderBy('id', 'desc')->get();
        $item = CongTacVienModel::whereHas('roles', function ($query) use ($type) {
            $query->where('name', $type);
        })->find($id);
        if (empty($item)) {
            return transfer('Dữ liệu không tồn tại', '', url($this->com, ['type' => $type, 'method' => '']));
        }
        return View::share(['com' => $this->com, 'type' => $type])->view('ctv.add', compact('item', 'type', 'config', 'salePhutrach'));
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $id = $request->input('id');
        $user = CongTacVienModel::find($id);
        $options = $user['options'] ?? [];
        $password = $request->input('password');
        $re_password = $request->input('re-password');
        $active = $request->input('active');
        $config = config('type.nhansu.' . $type);
        if(empty($data['uuid'])){
            $data['uuid'] = Func::generate_uuid();
        }
        if ((!empty($password) && empty($re_password)) || (empty($password) && !empty($re_password))) {
            if (!empty($id)) {
                response()->redirect(url($this->com, ['type' => $type, 'method' => 'edit'], ['id' => $id]));
            } else {
                response()->redirect(url($this->com, ['type' => $type, 'method' => 'add']));
            }
        }
        if (!empty($data)) {
            foreach ($data as $column => $value) {
                if (is_array($value)) {
                    foreach ($value as $k2 => $v2) {
                        $options[$k2] = htmlspecialchars($v2);
                    }
                    $data[$column] = $options;
                } else {
                    $data[$column] = htmlspecialchars(Func::sanitize($value));
                }
            }
            if (!empty($active)) {
                $data['status'] = 'hienthi';
            } else {
                $data['status'] = '';
            }
            if (empty($data['code'])) {
                $newCode = '';
                match ($type) {
                    'ctv' => $newCode = $this->nhanSuCode('CTV'),
                    default => $newCode = '',
                };
                $data['code'] = $newCode;
            }
        }
        $data = \Func::clean_array_values($data);
        $item = CongTacVienModel::updateOrCreate(['id' => $id ?: null], $data);
        if ($item) {
            if (!empty($password) && !empty($re_password) && $password == $re_password) {
                CongTacVienModel::where('id', $item->id)->update([
                    'password' => Hash::make($password),
                ]);
            }
            $role = Role::where('name', $type)->first();
            if (!empty($role)) {
                $item->grantRole($role);
            }
            $file = $request->file('file');
            $this->insertImge(CongTacVienModel::class, $request, $file, $item->id, 'user', 'avatar');
            response()->redirect(url($this->com, ['type' => $type, 'method' => '']));
        } else {
            response()->redirect(linkReferer());
        }
    }
    public function delete(Request $request, $type)
    {
        $ids = $request->query('ids');
        if (empty($ids)) {
            response()->redirect(url($this->com, ['method' => '']));
        } else {
            $id = explode(',', $ids);
            $config = config('type.nhansu.' . $type);
            $items = CongTacVienModel::whereHas('roles', function ($query) use ($type) {
                $query->where('name', $type);
            })->whereIn('id', $id);
            $role = Role::where('name', $type)->first();
            foreach ($items->get() as $item) {
                $item->terminateToRole($role);
                if (!empty($item['avatar']) && File::exists(upload('user', $item['avatar'], true))) {
                    File::delete(upload('user', $item['avatar'], true));
                }
                $item->delete();
            }
            response()->redirect(url($this->com, ['method' => '']));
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
        } while (CongTacVienModel::where('code', $code)->exists());

        return $code;
    }
}
