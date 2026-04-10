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
use NINACORE\Core\Support\Facades\Validator;
use NINACORE\Core\Support\JsonResponse;
use NINACORE\Models\UserModel;
use NINACORE\Models\UserLimitModel;
use NINACORE\Models\UserLogModel;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Core\Support\Facades\Flash;
use NINACORE\Traits\TraitSave;
use NINAPermission\Models\Role;
use NINACORE\Core\Support\Facades\Seo;
use NINACORE\Models\PhotoModel;
class UserController
{
    use JsonResponse, TraitSave;
    public function index(Request $request, $type, $method = null)
    {
        $this->seoPage('Quản lý nhân viên', null);
        match ($method) {
            'cap-nhat-thong-tin-ca-nhan' => $this->infoUser($request),
            'login' => $this->login($request),
            'loginsubmit' => $this->loginsubmit($request),
            'logout' => $this->logout($request),
            'edit' => $this->edit($type, $request->query('id')),
            'save' => $this->save($request, $type),
            'delete' => $this->delete($request, $type),
            default => $this->get($request, $type)
        };
    }
    public function get(Request $request, $type) {}
    public function add($type) {}
    public function edit($type, $id) {}
    public function save(Request $request, $type) {}
    public function delete(Request $request, $type) {}
    public function login(Request $request){
        Seo::set('title','VAU TRANS - Đăng nhập hệ thống');
        $social = PhotoModel::where('type','social')->orderBy('numb','asc')->get();
        $banner = PhotoModel::where('type','banner')->first();
        $logo = PhotoModel::where('type','logo')->first();
        if(agent()->isMobile() || agent()->isTablet()){
            return view('user.loginmobile', compact('social', 'banner', 'logo'));
        }
        return view('user.login', compact('social', 'banner', 'logo'));
    }
    public function loginsubmit(Request $request){
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];
        $userLogin = Auth::guard('admin')->attempt($credentials, $request->has('remember'));
        if (!$userLogin) {
            return response()->json(['success' => false, 'message' => 'Thông tin đăng nhập không chính xác.'], 401);
        }
        $checkRole = Auth::guard('admin')->user()->hasAnyRole([ADMIN, CS, MANAGER, SALE, OPS, CTV,KETOAN,SHIPPER]);
        if ($userLogin && $checkRole) {
            $url_home = Auth::guard('admin')->user()->hasRole(SHIPPER) ? url('pickup.shipper') : url('manager');
            return response()->json(['success' => true, 'message' => 'Đăng nhập thành công.', 'url_home' => $url_home], 200);
        } else {
            Auth::guard('admin')->logout();
            return response()->json(['success' => false, 'message' => 'Bạn không có quyền truy cập hệ thống. Vui lòng liên hệ quản trị viên.'], 403);
        }
    }
    public function infoUser(Request $request){
        $this->seoPage('Cập nhật thông tin cá nhân', null);
        $user = Auth::guard('admin')->user();
        dd($user);
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'fullname' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            if ($validator->fails()) {
                Flash::error('Lỗi cập nhật thông tin cá nhân: ' . implode(' ', $validator->errors()->all()));
                return response()->redirectBack();
            }
            $user->fullname = $data['fullname'];
            $user->email = $data['email'];
            $user->phone = $data['phone'] ?? $user->phone;
            if ($request->hasFile('avatar')) {
                $avatarPath = Func::uploadFile($request->file('avatar'), 'user/avatars');
                if ($avatarPath) {
                    $user->avatar = $avatarPath;
                }
            }
            $user->save();
            Flash::success('Cập nhật thông tin cá nhân thành công.');
            return response()->redirectBack();
        }
        return view('user.info', compact('user'));
    }
    public function logout(Request $request)
    {
        session()->set('thongbao_viewed', false);
        Auth::guard('admin')->logout();
        response()->redirect(url('login'));
    }
}