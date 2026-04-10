<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Member::with(['sale'])->orderByDesc('id');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('fullname', 'like', "%$q%")->orWhere('phone', 'like', "%$q%"));
        }

        $members = $query->paginate(20)->withQueryString();
        $sales = User::where('role', 'sale')->active()->get(['id', 'username', 'fullname']);

        return Inertia::render('Customers/Index', [
            'members' => $members,
            'sales' => $sales,
            'filters' => $request->only(['search']),
        ]);
    }
}
