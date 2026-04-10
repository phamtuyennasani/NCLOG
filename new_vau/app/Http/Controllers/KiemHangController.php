<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KiemHangController extends Controller
{
    public function index(Request $request): Response
    {
        $orders = Order::with(['sale', 'packages'])
            ->whereHas('packages')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('KiemHang/Index', [
            'orders' => $orders,
            'filters' => $request->only(['search']),
        ]);
    }

    public function view(int $id): Response
    {
        $order = Order::with(['packages', 'packagesThucte', 'photos'])->findOrFail($id);

        return Inertia::render('KiemHang/View', [
            'order' => $order,
        ]);
    }
}
