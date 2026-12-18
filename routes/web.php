<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Kasir\KasirController;
use App\Http\Controllers\ProfileController;
use App\Models\DoctorConsultation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $featuredProducts = Schema::hasTable('products')
        ? Product::query()->where('stock', '>', 0)->orderBy('id')->take(4)->get()
        : collect();

    return view('welcome', [
        'featuredProducts' => $featuredProducts,
    ]);
})->name('home');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->isDokter()) {
        return redirect()->route('dokter.index');
    }

    if ($user->canAccessAdminWorkspace()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isKasir()) {
        abort(403, 'Peran kasir dinonaktifkan saat modul Kasir POS dimatikan.');
    }

    $consultations = Schema::hasTable('doctor_consultations')
        ? DoctorConsultation::query()
            ->with(['doctor', 'recommendedProduct'])
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
        : collect();

    return view('dashboard', [
        'recentMessagesCount' => $user->chatMessages()->count(),
        'featuredProducts' => Product::query()->where('stock', '>', 0)->orderBy('id')->take(4)->get(),
        'consultations' => $consultations,
    ]);
})->middleware(['auth', 'active', 'verified'])->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chatbot AI Konsultasi & Pengajuan Konsultasi Dokter
    Route::middleware(['verified', 'role:customer,admin,kasir,dokter'])->group(function () {
        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/chat/send', [ChatController::class, 'send'])
            ->middleware('throttle:20,1')
            ->name('chat.send');
        Route::post('/chat/reset', [ChatController::class, 'reset'])->name('chat.reset');
        Route::post('/consultations', [DoctorController::class, 'requestFromCustomer'])->name('consultations.request');
    });

    // Panel Kerja Dokter Hewan (/dokter)
    Route::middleware(['verified', 'role:dokter,admin'])
        ->prefix('dokter')
        ->name('dokter.')
        ->group(function () {
            Route::get('/', [DoctorController::class, 'index'])->name('index');
            Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
            Route::get('/antrian', [DoctorController::class, 'queue'])->name('queue');
            Route::get('/skrining', [DoctorController::class, 'screenings'])->name('screenings');
            Route::get('/jadwal', [DoctorController::class, 'schedules'])->name('schedules');
            Route::get('/data', [DoctorController::class, 'data'])->name('data');

            Route::patch('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');
            Route::patch('/schedules/{doctorUser}', [DoctorController::class, 'updateSchedule'])->name('schedules.update');

            // Pencatatan klinis & rekam medis khusus Dokter (Admin tidak diizinkan)
            Route::middleware('role:dokter')->group(function () {
                Route::post('/consultations', [DoctorController::class, 'storeConsultation'])->name('consultations.store');
                Route::patch('/consultations/{consultation}', [DoctorController::class, 'updateConsultation'])->name('consultations.update');
            });
        });

    // Redirect legacy /kasir routes into the unified /admin workspace (diblokir saat pos_enabled = false)
    Route::middleware(['verified', 'pos.enabled', 'role:kasir,admin'])
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {
            Route::get('/', [KasirController::class, 'index'])->name('index');
            Route::get('/transactions/{transaction}/receipt', [KasirController::class, 'receipt'])->name('transactions.receipt');
        });

    // Unified Admin (& Kasir saat pos_enabled=true) Workspace (/admin)
    Route::middleware(['verified', 'role:admin,kasir'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/data', [AdminDashboardController::class, 'data'])->name('data');
            Route::patch('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');

            Route::get('/products', [ProductController::class, 'index'])->name('products.index');

            // Rute POS & Transaksi Gerai (diblokir saat pos_enabled = false)
            Route::middleware('pos.enabled')->group(function () {
                Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
                Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
                Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
                Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
                Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
            });

            // Manajemen CRUD Produk & Kelola Pengguna (khusus Admin)
            Route::middleware('role:admin')->group(function () {
                Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
                Route::post('/products', [ProductController::class, 'store'])->name('products.store');
                Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
                Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])->name('products.update');
                Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

                Route::get('/users', [UserController::class, 'index'])->name('users.index');
                Route::post('/users', [UserController::class, 'store'])->name('users.store');
                Route::patch('/users/{managedUser}', [UserController::class, 'update'])->name('users.update');
                Route::patch('/users/{managedUser}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
            });
        });
});

require __DIR__.'/auth.php';
