<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ChatbotReferenceController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Customer\ConsultationController as CustomerConsultationController;
use App\Http\Controllers\Customer\MedicalRecordController as CustomerMedicalRecordController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\PetController;
use App\Http\Controllers\Customer\ProductCatalogController;
use App\Http\Controllers\Customer\ReservationController as CustomerReservationController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Doctor\MedicalRecordController as DoctorMedicalRecordController;
use App\Http\Controllers\Doctor\PracticeScheduleController;
use App\Http\Controllers\Kasir\KasirController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Webhook\MidtransWebhookController;
use App\Models\DoctorConsultation;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $hasProducts = Schema::hasTable('products');
    $catalogProducts = $hasProducts
        ? Product::query()->customerCatalog()->where('stock', '>', 0)->orderBy('id')->get()
        : collect();

    $featuredProducts = $catalogProducts->take(9);

    $practiceSchedules = Schema::hasTable('practice_schedules')
        ? PracticeSchedule::query()
            ->with('doctor')
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
        : collect();

    $consultationFee = max(1000, (int) config('catcare.default_consultation_fee', 150000));
    $dpAmount = Reservation::calculateDefaultDp($consultationFee);
    $remainingFee = max(0, $consultationFee - $dpAmount);

    $categoryCounts = $catalogProducts
        ->groupBy('category')
        ->map(fn ($items) => $items->count());

    $catalogStats = [
        'total_items' => $catalogProducts->count(),
        'total_stock' => (int) $catalogProducts->sum('stock'),
        'makanan_count' => (int) $categoryCounts->get('Makanan', 0),
        'aksesoris_count' => (int) $categoryCounts->get('Aksesoris', 0),
    ];

    $tickerItems = $catalogProducts->take(8)->map(fn (Product $product) => [
        'name' => $product->name,
        'meta' => $product->category,
        'type' => 'product',
    ])->values()->all();

    return view('welcome', [
        'featuredProducts' => $featuredProducts,
        'practiceSchedules' => $practiceSchedules,
        'catalogStats' => $catalogStats,
        'tickerItems' => $tickerItems,
        'dpAmount' => $dpAmount,
        'remainingFee' => $remainingFee,
        'consultationFee' => $consultationFee,
        'clinicRoomName' => (string) config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik'),
    ]);
})->name('home');

Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->isDokter()) {
        return redirect()->route('dokter.index');
    }

    if ($user->canAccessAdminWorkspace()) {
        return redirect()->route('admin.dashboard');
    }

    if (! $user->isCustomer()) {
        abort(403, 'Peran pengguna tidak dikenali. Sistem hanya mendukung Customer, Dokter, dan Admin.');
    }

    $consultations = Schema::hasTable('doctor_consultations')
        ? DoctorConsultation::query()
            ->with(['doctor', 'recommendedProduct', 'messages'])
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
        : collect();

    $activeReservation = null;
    if (Schema::hasTable('reservations')) {
        $activeReservation = Reservation::query()
            ->with(['pet', 'doctor'])
            ->where('customer_id', $user->id)
            ->whereNotIn('status', [Reservation::STATUS_CANCELLED, Reservation::STATUS_COMPLETED])
            ->orderByRaw('CASE WHEN dp_paid_at IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('scheduled_at')
            ->first();
    }

    $pets = Schema::hasTable('pets')
        ? Pet::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get()
        : collect();

    $practiceSchedules = Schema::hasTable('practice_schedules')
        ? PracticeSchedule::query()
            ->with('doctor')
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
        : collect();

    return view('dashboard', [
        'recentMessagesCount' => $user->chatMessages()->count(),
        'featuredProducts' => Product::query()->customerCatalog()->where('stock', '>', 0)->orderBy('id')->take(4)->get(),
        'consultations' => $consultations,
        'latestConsultation' => $consultations->first(),
        'activeReservation' => $activeReservation,
        'pets' => $pets,
        'practiceSchedules' => $practiceSchedules,
    ]);
})->middleware(['auth', 'active', 'verified'])->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chatbot AI Konsultasi & Pengajuan Konsultasi Dokter
    Route::middleware(['verified', 'role:customer,admin,dokter'])->group(function () {
        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/chat/send', [ChatController::class, 'send'])
            ->middleware('throttle:20,1')
            ->name('chat.send');
        Route::post('/chat/reset', [ChatController::class, 'reset'])->name('chat.reset');
        Route::post('/consultations', [DoctorController::class, 'requestFromCustomer'])->name('consultations.request');

        Route::get('/products', [ProductCatalogController::class, 'index'])->name('products.catalog');
        Route::get('/products/{product}', [ProductCatalogController::class, 'show'])->name('products.catalog.show');
    });

    // Panel Kerja Dokter Hewan (/dokter)
    Route::middleware(['verified', 'role:customer'])
        ->prefix('pets')
        ->name('pets.')
        ->group(function () {
            Route::get('/', [PetController::class, 'index'])->name('index');
            Route::post('/', [PetController::class, 'store'])->name('store');
            Route::patch('/{pet}', [PetController::class, 'update'])->name('update');
            Route::delete('/{pet}', [PetController::class, 'destroy'])->name('destroy');
        });

    Route::middleware(['verified', 'role:customer'])
        ->prefix('consultations')
        ->name('consultations.')
        ->group(function () {
            Route::get('/', [CustomerConsultationController::class, 'index'])->name('index');
            Route::get('/{consultation}', [CustomerConsultationController::class, 'show'])->name('show');
            Route::post('/{consultation}/messages', [CustomerConsultationController::class, 'replyMessage'])->name('messages.store');
        });

    Route::middleware(['verified', 'role:customer'])
        ->prefix('reservations')
        ->name('reservations.')
        ->group(function () {
            Route::get('/', [CustomerReservationController::class, 'index'])->name('index');
            Route::get('/create', [CustomerReservationController::class, 'create'])->name('create');
            Route::post('/', [CustomerReservationController::class, 'store'])->name('store');
            Route::get('/{reservation}', [CustomerReservationController::class, 'show'])->name('show');
            Route::get('/{reservation}/qr', [CustomerReservationController::class, 'qr'])->name('qr');
            Route::patch('/{reservation}/cancel', [CustomerReservationController::class, 'cancel'])->name('cancel');
            Route::post('/{reservation}/pay-dp', [CustomerPaymentController::class, 'payDp'])->name('pay-dp');
            Route::post('/{reservation}/pay-final', [CustomerPaymentController::class, 'payFinal'])->name('pay-final');
        });

    Route::middleware(['verified', 'role:customer'])
        ->prefix('medical-records')
        ->name('medical-records.')
        ->group(function () {
            Route::get('/', [CustomerMedicalRecordController::class, 'index'])->name('index');
            Route::get('/{medicalRecord}', [CustomerMedicalRecordController::class, 'show'])->name('show');
        });

    Route::middleware(['verified', 'role:dokter,admin'])
        ->prefix('dokter')
        ->name('dokter.')
        ->group(function () {
            Route::get('/', [DoctorController::class, 'index'])->name('index');
            Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
            Route::get('/antrian', [DoctorController::class, 'queue'])->name('queue');
            Route::get('/skrining', [DoctorController::class, 'screenings'])->name('screenings');
            Route::get('/jadwal', [DoctorController::class, 'schedules'])->name('schedules');
            Route::get('/rekam-medis', [DoctorController::class, 'records'])->name('records');
            Route::get('/data', [DoctorController::class, 'data'])->name('data');

            Route::patch('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');
            Route::patch('/schedules/{doctorUser}', [DoctorController::class, 'updateSchedule'])->name('schedules.update');
            Route::post('/practice-schedules', [PracticeScheduleController::class, 'store'])->name('practice-schedules.store');
            Route::patch('/practice-schedules/{schedule}', [PracticeScheduleController::class, 'update'])->name('practice-schedules.update');
            Route::delete('/practice-schedules/{schedule}', [PracticeScheduleController::class, 'destroy'])->name('practice-schedules.destroy');

            // Pencatatan klinis & rekam medis khusus Dokter (Admin tidak diizinkan)
            Route::middleware('role:dokter')->group(function () {
                Route::post('/consultations', [DoctorController::class, 'storeConsultation'])->name('consultations.store');
                Route::patch('/consultations/{consultation}', [DoctorController::class, 'updateConsultation'])->name('consultations.update');
                Route::post('/consultations/{consultation}/messages', [DoctorController::class, 'replyMessage'])->name('consultations.messages.store');
                Route::post('/medical-records', [DoctorMedicalRecordController::class, 'store'])->name('medical-records.store');
            });
        });

    // Redirect rute lama /kasir ke panel /admin (seluruh fungsi kasir ditangani Admin)
    Route::middleware(['verified', 'pos.enabled', 'role:admin'])
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {
            Route::get('/', [KasirController::class, 'index'])->name('index');
            Route::get('/transactions/{transaction}/receipt', [KasirController::class, 'receipt'])->name('transactions.receipt');
        });

    // Unified Admin & Kasir POS Workspace (/admin)
    Route::middleware(['verified', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/data', [AdminDashboardController::class, 'data'])->name('data');
            Route::patch('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');

            Route::get('/products', [ProductController::class, 'index'])->name('products.index');

            // Rute POS & Transaksi Produk (diblokir saat pos_enabled = false)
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
                Route::post('/products/{product}/stock', [ProductController::class, 'adjustStock'])->name('products.stock');
                Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
                Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])->name('products.update');
                Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

                Route::get('/users', [UserController::class, 'index'])->name('users.index');
                Route::post('/users', [UserController::class, 'store'])->name('users.store');
                Route::patch('/users/{managedUser}', [UserController::class, 'update'])->name('users.update');
                Route::patch('/users/{managedUser}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
                Route::get('/schedules', [AdminDashboardController::class, 'schedules'])->name('schedules.index');

                Route::get('/chatbot-references', [ChatbotReferenceController::class, 'index'])->name('chatbot-references.index');
                Route::post('/chatbot-references', [ChatbotReferenceController::class, 'store'])->name('chatbot-references.store');
                Route::patch('/chatbot-references/{reference}', [ChatbotReferenceController::class, 'update'])->name('chatbot-references.update');
                Route::delete('/chatbot-references/{reference}', [ChatbotReferenceController::class, 'destroy'])->name('chatbot-references.destroy');

                Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
                Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
                Route::post('/reservations/scan-qr', [AdminReservationController::class, 'scanQr'])->name('reservations.scan-qr');

                Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
                Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');

                Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
                Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
            });
        });
});

require __DIR__.'/auth.php';
