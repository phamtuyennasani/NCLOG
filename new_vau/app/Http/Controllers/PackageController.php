<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PackageController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Package::with(['ops', 'status'])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        $packages = $query->paginate(20)->withQueryString();
        $statuses = News::where('type', 'taihang')->active()->get(['id', 'namevi']);

        return Inertia::render('Packages/Index', [
            'packages' => $packages,
            'statuses' => $statuses,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
        ]);

        $package = Package::create([
            'code' => 'TH' . now()->format('ymdHis'),
            'name' => $validated['name'] ?? 'Tải hàng ngày ' . now()->format('d/m/Y'),
            'status' => 'cho',
            'ngay_tao' => now()->format('Y-m-d'),
            'id_ops' => $request->user()->id,
        ]);

        return redirect()->route('packages.view', $package->id)->with('success', 'Tạo tải hàng thành công');
    }

    public function view(int $id): Response
    {
        $package = Package::with(['ops', 'status', 'details.order'])
            ->findOrFail($id);

        return Inertia::render('Packages/View', [
            'package' => $package,
        ]);
    }
}
