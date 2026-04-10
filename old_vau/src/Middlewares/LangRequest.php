<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.0
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Middlewares;

use NINACORE\Core\Routing\NINAController;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use NINACORE\Models\SlugModel;

class LangRequest extends NINAController implements IMiddleware
{
    public function handle(Request $request): void
    {
        if (session()->get('locale') == null) {
            session()->set('locale', config('app.lang_default'));
        }

        // 2 SLUG NGON NGU TRO LEN
        // $langrequest1 = request()->segment(1) ?? '';
        // $langrequest = request()->segment(2) ?? '';
        // $menu = request()->name;
        // if (!empty($menu)) {
        //     $menu = explode('.', $menu);
        //     $menu =  $menu[0];
        // }
        // if (linkReferer() != null) {
        //     $string = explode('/', linkReferer());
        //     $slug = end($string);
        // } else
        //     $slug = '';
        // if (!empty($langrequest1) && $langrequest1 == 'change-lang') {
        //     session()->set('locale', $langrequest);
        //     $query = SlugModel::select(['slugvi', 'slugen'])->where(function ($query) use ($slug) {
        //         $query->where("slugvi", $slug)->orwhere("slugen", $slug);
        //     });
        //     $check = $query->first();
        //     if (!empty($check) && !empty($slug)) {
        //         $slug = $check['slug' . $langrequest];
        //         if (!empty($slug))
        //             response()->redirect(config('app.asset') . $slug);
        //         else
        //             response()->redirect(config('app.asset') . $check['slugvi']);
        //     } else {
        //         if ($menu != 'home')
        //             response()->redirect(url($menu . '.' . $langrequest));
        //     }
        // }
    }
}
