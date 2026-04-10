<?php

namespace NINACORE\Middlewares;

use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use NINACORE\Models\PhotoModel;

class CheckRedirect implements IMiddleware
{
    public function handle(Request $request): void
    {
        $scheme = $request->getUrl()->getScheme() ?? 'http';
        $host = $request->getHost();
        $path = $request->getUrl()->getPath();

        // Tạo URL hiện tại cần kiểm tra
        $currentUrl = trim("{$scheme}://{$host}{$path}", '/');

        // Truy vấn kiểm tra điều hướng
        $redirectEntry = PhotoModel::select(['link', 'link_redirect', 'redirect'])
            ->where('link', $currentUrl)
            ->where('link_redirect', '!=', $currentUrl)
            ->where('type', 'dieu-huong')
            ->first();
        

        // Nếu có bản ghi redirect, thực hiện chuyển hướng
        if (!empty($redirectEntry)) {
            response()->redirect($redirectEntry['link_redirect'], (int)$redirectEntry['redirect']);
        }
    }
}
