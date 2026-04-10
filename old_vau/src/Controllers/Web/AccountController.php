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
use NINACORE\Core\Support\Facades\View;
use NINACORE\Core\Support\Facades\Auth;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\Hash;
use NINACORE\Models\UserModel;

class AccountController extends  Controller
{
    use TraitSave;
    public $com = 'cap-nhat-thong-tin-ca-nhan';
    public function info(Request $request)
    {
        $this->seoPage('Cập nhật thông tin cá nhân', null);
        $user = request()->userLogin();
        return View::share(['com' => $this->com])->view('user.info', ['item' => $user]);
    }
    public function updateinfo(Request $request)
    {
        $data = $request->input('data', []);
        $id = $request->input('id',null);
        $password = $request->input('password');
        $re_password = $request->input('re-password');
        if ((!empty($password) && empty($re_password)) || (empty($password) && !empty($re_password))) {
            if (!empty($id)) {
                response()->redirect(url($this->com));
            } else {
                response()->redirect(url($this->com));
            }
        }
        $user = request()->userLogin();
        $user->fill($data);
        $user->save();
        if (!empty($password) && !empty($re_password) && $password == $re_password) {
            UserModel::where('id', $user->id)->update([
                'password' => Hash::make($password),
            ]);
        }
        $file = $request->file('file');
        $this->insertImge(UserModel::class, $request, $file, $user->id, 'user', 'avatar');
        if (!empty($password) && !empty($re_password) && $password == $re_password) {
            Auth::guard('admin')->logout();
            return response()->redirect(url('login'));
        }
        $user = UserModel::find($user->id);
        Auth::guard('admin')->login($user);
        return response()->redirect(url('user.info'));
    }
}