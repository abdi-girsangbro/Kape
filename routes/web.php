<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\WebAuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\WebActivityController;
use App\Http\Controllers\Web\ApprovalController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\ProfileController; // 1. Tambahkan use statement ini
use App\Models\Division;
use App\Http\Controllers\DivisionController;
use App\Http\Middleware\IsAdmin;

// --- RUTE PUBLIK (SEBELUM LOGIN) ---
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::get('/', fn() => redirect()->route('dashboard'));

// --- RUTE YANG MEMBUTUHKAN LOGIN ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute Kegiatan
    Route::get('/activities/calendar', [WebActivityController::class, 'calendar'])->name('activities.calendar');
    Route::post('/activities/{activity}/photos', [WebActivityController::class, 'storePhoto'])->name('activities.photos.store');
    Route::delete('/photos/{photo}', [WebActivityController::class, 'destroyPhoto'])->name('photos.destroy');
    Route::resource('activities', WebActivityController::class);
    
    // Rute Lainnya
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/divisions', function () {
        $query = Division::query();

    // Jika pengguna bukan admin, sembunyikan divisi 'Organisasi Inti'
    if (!auth()->user()->isAdmin()) {
        $query->where('name', '!=', 'Pembina I');
    }

    $divisions = $query->get();
    
    // Tentukan layout berdasarkan role
    $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';

    return view('divisions.index', compact('divisions', 'layout'));
    })->name('divisions.index');
    
    // 2. TAMBAHKAN BLOK RUTE PROFIL DI SINI
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});


// --- RUTE YANG HANYA UNTUK ADMIN ---
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::resource('users', UserController::class);
    Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.index');
    Route::put('/approval/{activity}/approve', [ApprovalController::class, 'approve'])->name('approval.approve');
    Route::put('/approval/{activity}/reject', [ApprovalController::class, 'reject'])->name('approval.reject');
    Route::post('/divisions', [DivisionController::class, 'store'])->name('divisions.store');
    Route::put('/divisions/{division}', [DivisionController::class, 'update'])->name('divisions.update');
    Route::delete('/divisions/{division}', [DivisionController::class, 'destroy'])->name('divisions.destroy');
});