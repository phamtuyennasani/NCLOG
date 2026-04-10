<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Pickup;
use App\Models\CongNo;
use App\Models\News;
use App\Models\Member;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = now()->format('Y-m-d');
        $thisMonth = now()->startOfMonth()->format('Y-m-d');

        $stats = [
            'tongDon' => Order::count(),
            'donMoi' => Order::whereDate('created_at', $today)->count(),
            'donThang' => Order::whereDate('created_at', '>=', $thisMonth)->count(),
            'tongTaiHang' => Package::count(),
            'taiHangMoi' => Package::whereDate('created_at', $today)->count(),
            'tongPickup' => Pickup::count(),
            'pickupMoi' => Pickup::whereDate('created_at', $today)->count(),
            'tongCongNo' => CongNo::count(),
            'tongKhachHang' => Member::count(),
        ];

        // Trạng thái đơn hàng từ news
        $orderStatuses = News::whereIn('type', ['trangthai', 'donhang'])
            ->active()
            ->orderBy('number')
            ->get(['id', 'namevi', 'type']);

        // Đơn hàng gần đây
        $recentOrders = Order::with(['sale'])
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'id_bill', 'bill_status', 'pickup_status', 'created_at', 'id_sale']);

        // Tải hàng gần đây
        $recentPackages = Package::with(['ops'])
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'code', 'status', 'date_created', 'id_ops']);

        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
            'orderStatuses' => $orderStatuses,
            'recentOrders' => $recentOrders,
            'recentPackages' => $recentPackages,
        ]);
    }
}
