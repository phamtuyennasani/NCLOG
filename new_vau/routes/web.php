<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\CongNoController;
use App\Http\Controllers\KiemHangController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\NhanSuController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ThongKeController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [OrderController::class, 'view'])->name('orders.view');

    // Packages (Tải hàng)
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{id}', [PackageController::class, 'view'])->name('packages.view');

    // Pickup (Lấy hàng)
    Route::get('/pickup', [PickupController::class, 'index'])->name('pickup.index');
    Route::post('/pickup', [PickupController::class, 'store'])->name('pickup.store');
    Route::get('/pickup/{id}', [PickupController::class, 'view'])->name('pickup.view');
    Route::get('/pickup-shipper/trang-chu', [PickupController::class, 'shipper'])->name('pickup.shipper');

    // Công nợ
    Route::get('/cong-no', [CongNoController::class, 'index'])->name('congno.index');
    Route::get('/cong-no-dai-ly', [CongNoController::class, 'indexDaily'])->name('congno.daily.index');

    // Kiểm hàng
    Route::get('/kiem-hang', [KiemHangController::class, 'index'])->name('kiemhang.index');
    Route::get('/kiem-hang/{id}', [KiemHangController::class, 'view'])->name('kiemhang.view');

    // Khách hàng
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    // Nhân sự
    Route::get('/nhansu', [NhanSuController::class, 'index'])->name('nhansu.index');

    // Cấu hình
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

    // Thống kê
    Route::get('/thongke', [ThongKeController::class, 'index'])->name('thongke.index');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';