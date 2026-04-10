<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Middlewares;

use NINACORE\Core\Support\Facades\Auth;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use Illuminate\Support\Str;

class KiemHang implements IMiddleware
{
    public function handle(Request $request): void
    {
        $auth = Auth::guard('admin')->user();
        if(!$auth->hasAnyRole([OPS,ADMIN,MANAGER,CS]) || device()!='mobile'){
            response()->redirect(url('manager'));
        }
    }
}
