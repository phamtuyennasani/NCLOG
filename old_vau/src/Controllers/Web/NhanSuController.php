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
use NINACORE\Core\Support\Facades\Auth;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Core\Support\Facades\Hash;
use NINACORE\Core\Support\JsonResponse;
use NINACORE\Models\UserModel;
use NINACORE\Models\UserLimitModel;
use NINACORE\Models\UserLogModel;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Core\Support\Facades\Flash;
use NINACORE\Traits\TraitSave;
use NINAPermission\Models\Role;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Core\Support\Facades\Validator;

class NhanSuController extends Controller
{
    use JsonResponse, TraitSave;
    public $com = 'nhansu';
    public function index(Request $request, $type, $method = null)
    {
        $this->seoPage('Quản lý nhân sự', null);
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
        $config = config('type.nhansu.' . $type);
        $keywords = $request->query('keyword');
        $items = UserModel::whereHas('roles', function ($query) use ($type) {
            $query->where('name', $type);
        })->when(!empty($keywords), function ($query) use ($keywords) {
            $query->where(function ($q) use ($keywords) {
                $q->where('fullname', 'like', '%' . $keywords . '%')
                    ->orWhere('email', 'like', '%' . $keywords . '%')
                    ->orWhere('phone', 'like', '%' . $keywords . '%')
                    ->orWhere('code', 'like', '%' . $keywords . '%');
            });
        })->orderBy('id', 'desc')->paginate(11);
        return View::share(['com' => $this->com, 'type' => $type])->view('nhansu.index', compact('items', 'type', 'config'));
    }
    public function add($type)
    {
        $config = config('type.nhansu.' . $type);
        return View::share(['com' => $this->com, 'type' => $type])->view('nhansu.add', compact('type', 'config'));
    }
    public function edit($type, $id)
    {
        $config = config('type.nhansu.' . $type);
        $item = UserModel::whereHas('roles', function ($query) use ($type) {
            $query->where('name', $type);
        })->find($id);

        if (empty($item)) {
            return transfer('Dữ liệu không tồn tại', '', url($this->com, ['type' => $type, 'method' => '']));
        }
        return View::share(['com' => $this->com, 'type' => $type])->view('nhansu.add', compact('item', 'type', 'config'));
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $id = $request->input('id');
        $user = UserModel::find($id);
        $options = $user['options'] ?? [];
        $password = $request->input('password');
        $re_password = $request->input('re-password');
        $active = $request->input('active');
        $config = config('type.nhansu.' . $type);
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
            if(empty($data['uuid'])){
                $data['uuid'] = Func::generate_uuid();
            }
            if (empty($data['code'])) {
                $newCode = '';
                match ($type) {
                    'ketoan' => $newCode = $this->nhanSuCode('KT'),
                    'ops' => $newCode = $this->nhanSuCode('OPS'),
                    'shipper' => $newCode = $this->nhanSuCode('SHIP'),
                    'sale' => $newCode = $this->nhanSuCode('SALE'),
                    'manager' => $newCode = $this->nhanSuCode('MAN'),
                    'cs' => $newCode = $this->nhanSuCode('CS'),
                    'cong-tac-vien' => $newCode = $this->nhanSuCode('CTV'),
                    default => $newCode = '',
                };
                $data['code'] = $newCode;
            }
        }
        $data = \Func::clean_array_values($data);
        $item = UserModel::updateOrCreate(['id' => $id ?: null], $data);
        if ($item) {
            if (!empty($password) && !empty($re_password) && $password == $re_password) {
                UserModel::where('id', $item->id)->update([
                    'password' => Hash::make($password),
                ]);
            }
            $role = Role::where('name', $type)->first();
            if (!empty($role)) {
                $item->grantRole($role);
            }
            $file = $request->file('file');
            $this->insertImge(UserModel::class, $request, $file, $item->id, 'user', 'avatar');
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
            $config = config('type.news.' . $type);
            $items = UserModel::whereHas('roles', function ($query) use ($type) {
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
        } while (UserModel::where('code', $code)->exists());
        return $code;
    }
}
