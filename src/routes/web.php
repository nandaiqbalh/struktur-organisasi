<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\OrganizationUnitController;
use App\Http\Controllers\Admin\OrganizationStructureController;
use App\Http\Controllers\Admin\MembershipController; // ✅ TAMBAHAN WAJIB

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('Administrator')) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'role:Administrator'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);

        Route::resource('organizations', OrganizationController::class);
        Route::resource('organization-units', OrganizationUnitController::class);
        Route::get('/organization-structure', [OrganizationStructureController::class, 'index'])->name('organization-structure.index');

        Route::resource('students', StudentController::class);
        Route::resource('positions', PositionController::class);

        // 🔥 CRUD Membership
        Route::resource('memberships', MembershipController::class);
    });

require __DIR__ . '/auth.php';
