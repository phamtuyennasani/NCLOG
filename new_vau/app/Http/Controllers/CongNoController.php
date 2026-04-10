<?php

namespace App\Http\Controllers;

use App\Models\CongNo;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CongNoController extends Controller
{
    public function index(Request $request): Response
    {
        $query = CongNo::with(['ctv', 'status'])->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('sohoadon', 'like', '%' . $request->search . '%');
        }

        $congNos = $query->paginate(20)->withQueryString();
        $statuses = News::where('type', 'congno')->active()->get(['id', 'namevi']);

        return Inertia::render('CongNo/Index', [
            'congNos' => $congNos,
            'statuses' => $statuses,
            'filters' => $request->only(['search']),
        ]);
    }

    public function indexDaily(Request $request): Response
    {
        $query = CongNo::with(['ctv', 'status'])->whereNotNull('id_sale')->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where('sohoadon', 'like', '%' . $request->search . '%');
        }

        $congNos = $query->paginate(20)->withQueryString();

        return Inertia::render('CongNo/DailyIndex', [
            'congNos' => $congNos,
            'filters' => $request->only(['search']),
        ]);
    }
}
