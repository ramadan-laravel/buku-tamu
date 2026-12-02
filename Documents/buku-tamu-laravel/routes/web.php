<?php
use App\Http\Controllers\{AuthController, DashboardController, GuestController, StaffController, VisitController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// ===== Halaman tamu =====
Route::get('/', [GuestController::class, 'create'])->name('tamu');
Route::post('/kunjungan', [GuestController::class, 'store'])->middleware('throttle:10,1')->name('tamu.simpan');
Route::get('/kunjungan/{visit}/sukses', [GuestController::class, 'sukses'])->name('sukses');

// ===== Auth =====
Route::get('/login', [AuthController::class, 'form'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:10,1']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Admin & Petugas =====
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('kunjungan', [VisitController::class, 'index'])->name('kunjungan.index');
    Route::get('kunjungan/{visit}', [VisitController::class, 'show'])->name('kunjungan.show')->whereNumber('visit');
    Route::post('kunjungan/{visit}/checkout', [VisitController::class, 'checkout'])->name('kunjungan.checkout');
    Route::get('kunjungan/{visit}/badge', [VisitController::class, 'badge'])->name('kunjungan.badge');
    Route::get('qr', fn () => view('admin.qr', ['svg' => QrCode::size(320)->generate(url('/'))]))->name('qr');

    // Khusus Admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('kunjungan/{visit}/edit', [VisitController::class, 'edit'])->name('kunjungan.edit');
        Route::put('kunjungan/{visit}', [VisitController::class, 'update'])->name('kunjungan.update');
        Route::delete('kunjungan/{visit}', [VisitController::class, 'destroy'])->name('kunjungan.destroy');
        Route::get('export/excel', [VisitController::class, 'excel'])->name('export.excel');
        Route::get('export/pdf', [VisitController::class, 'pdf'])->name('export.pdf');
        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
        Route::delete('staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });
});
