<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.0
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Middlewares;

use NINACORE\Core\Support\Facades\Auth;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;

class LoginMember implements IMiddleware
{
    public function handle(Request $request): void
    {
        if (!Auth::guard('member')->check()) {
            if (($request->getUrl()->getPath() != substr(config('app.site_path'), 0, -1) . '/member/login/') && ($request->getUrl()->getPath() != substr(config('app.site_path'), 0, -1) . '/member/registration/') && ($request->getUrl()->getPath() != substr(config('app.site_path'), 0, -1) . '/member/forgotpass/') && ($request->getUrl()->getPath() != substr(config('app.site_path'), 0, -1) . '/member/logout/'))
                response()->redirect(url('member.login'));
        } else {
            if (($request->getUrl()->getPath() == substr(config('app.site_path'), 0, -1) . '/member/login/') || ($request->getUrl()->getPath() == substr(config('app.site_path'), 0, -1) . '/member/registration/') || ($request->getUrl()->getPath() == substr(config('app.site_path'), 0, -1) . '/member/forgotpass/'))
                response()->redirect(url('home'));
        }
    }
}
