<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(Request $request): Response
    {
        $settings = Setting::where('type', $request->type ?? 'company')->get();

        return Inertia::render('Settings/Index', [
            'settings' => $settings,
            'type' => $request->type ?? 'company',
        ]);
    }
}
