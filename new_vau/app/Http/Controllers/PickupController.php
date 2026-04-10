<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PickupController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Pickup::with(['user', 'shipper', 'status'])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        $pickups = $query->paginate(20)->withQueryString();
        $statuses = News::where('type', 'pickup')->active()->get(['id', 'namevi']);
        $shippers = User::where('role', 'shipper')->active()->get(['id', 'username', 'fullname']);

        return Inertia::render('Pickup/Index', [
            'pickups' => $pickups,
            'statuses' => $statuses,
            'shippers' => $shippers,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
        ]);

        $pickup = Pickup::create([
            'code' => Pickup::generateCode(),
            'name' => $validated['name'] ?? 'Lấy hàng ngày ' . now()->format('d/m/Y'),
            'id_status' => 1,
            'id_user' => $request->user()->id,
        ]);

        return redirect()->route('pickup.view', $pickup->id)->with('success', 'Tạo phiếu lấy hàng thành công');
    }

    public function view(int $id): Response
    {
        $pickup = Pickup::with(['user', 'ctv', 'shipper', 'status', 'city'])
            ->findOrFail($id);

        return Inertia::render('Pickup/View', [
            'pickup' => $pickup,
        ]);
    }
}
