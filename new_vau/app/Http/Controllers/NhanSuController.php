<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NhanSuController extends Controller
{
    public function index(Request $request): Response
    {
        $query = User::orderByDesc('id');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('fullname', 'like', "%$q%")->orWhere('email', 'like', "%$q%"));
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(20)->withQueryString();

        return Inertia::render('NhanSu/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role']),
        ]);
    }
}
