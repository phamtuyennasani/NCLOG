<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\News;
use App\Models\Member;
use App\Models\Province;
use App\Models\Ward;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Order::with(['sale', 'billStatus', 'pickupStatus'])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('id_bill', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('bill_status', $request->status);
        }

        $orders = $query->paginate(20)->withQueryString();
        $statuses = News::whereIn('type', ['trangthai', 'donhang'])->active()->get(['id', 'namevi', 'type']);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'statuses' => $statuses,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(): Response
    {
        $dichvus = News::where('type', 'dichvu')->active()->get(['id', 'namevi']);
        $provinces = Province::active()->get(['id', 'name']);
        $members = Member::active()->limit(50)->get(['id', 'uuid', 'fullname', 'phone', 'address']);

        return Inertia::render('Orders/Create', [
            'dichvus' => $dichvus,
            'provinces' => $provinces,
            'members' => $members,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_customer' => 'nullable',
            'info_sender' => 'nullable|array',
            'info_receiver' => 'nullable|array',
            'dichvu' => 'nullable|array',
        ]);

        $order = Order::create([
            'id_bill' => Order::generateOrderCode(),
            'id_customer' => $validated['id_customer'] ?? null,
            'info_sender' => $validated['info_sender'] ?? [],
            'info_receiver' => $validated['info_receiver'] ?? [],
            'dichvu' => $validated['dichvu'] ?? [],
            'bill_status' => 'moi',
            'id_sale' => $request->user()->id,
        ]);

        return redirect()->route('orders.view', $order->id)->with('success', 'Tạo đơn hàng thành công');
    }

    public function view(int $id): Response
    {
        $order = Order::with([
            'sale', 'ctv', 'ketoan', 'manager', 'cs', 'ops',
            'packages', 'packagesThucte', 'packagesDaily',
            'notes', 'history', 'actions', 'invoices',
        ])->findOrFail($id);

        return Inertia::render('Orders/View', [
            'order' => $order,
        ]);
    }
}
