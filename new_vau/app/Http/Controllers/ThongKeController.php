<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Pickup;
use App\Models\Member;
use App\Models\CongNo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ThongKeController extends Controller
{
    public function index(): Response
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $lastMonth = now()->subMonth();

        $stats = [
            'donThangNay' => Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'donThangTruoc' => Order::whereBetween('created_at', [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()])->count(),
            'taiHangThangNay' => Package::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'pickupThangNay' => Pickup::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'khachHangMoi' => Member::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'congNoMoi' => CongNo::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        return Inertia::render('ThongKe/Index', [
            'stats' => $stats,
        ]);
    }
}
