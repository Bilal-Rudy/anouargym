<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\CompetitionController;
use Illuminate\Support\Facades\Route;

// =====================
// HOME
// =====================
Route::get('/', [HomeController::class, 'index'])->name('home');
// CRUD offres for admin
Route::resource('offres', OffreController::class);
Route::resource('competitions', CompetitionController::class);


// =====================
// ADMIN AUTH (guard web)
// =====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================
// ADMIN AREA (guard web)
// =====================
Route::middleware('auth:web')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD members for admin
    Route::resource('members', MemberController::class);

    
    
});

// =====================
// MEMBER AUTH (guest for member)
Route::middleware('guest:member')->group(function () {
    Route::get('/members/login', [MemberAuthController::class, 'showLogin'])->name('members.login');
    Route::post('/members/login', [MemberAuthController::class, 'login'])->name('members.login.submit');
});

// MEMBER AREA (auth:member)
Route::middleware('auth:member')->group(function () {
    Route::get('/members/show', function () {
        $member = Auth::guard('member')->user(); // member اللي متصل
        return view('members.show', compact('member')); // بعثناه للview
    })->name('members.show');

    Route::post('/members/logout', [MemberAuthController::class, 'logout'])->name('members.logout');
});
