<?php

use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Students (no login needed)
|--------------------------------------------------------------------------
*/
Route::get('/', [TicketController::class, 'home'])->name('home');
Route::get('/ticket/new/{service}', [TicketController::class, 'create'])->name('ticket.create');
Route::post('/ticket', [TicketController::class, 'store'])->name('ticket.store');
Route::get('/ticket/{ticket}', [TicketController::class, 'show'])->name('ticket.show');

// Page for the TV screen
Route::get('/display', [DisplayController::class, 'index'])->name('display');

/*
|--------------------------------------------------------------------------
| Login / Logout
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Staff pages
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':staff'])
    ->prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('dashboard');
        Route::post('/call-next', [StaffController::class, 'callNext'])->name('call');
        Route::post('/tickets/{ticket}/done', [StaffController::class, 'done'])->name('done');
        Route::post('/tickets/{ticket}/skip', [StaffController::class, 'skip'])->name('skip');
    });

/*
|--------------------------------------------------------------------------
| Admin pages
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('reports');

        Route::resource('staff', AdminStaffController::class)
            ->except('show')->parameters(['staff' => 'user']);

        Route::resource('services', AdminServiceController::class)->except('show');
    });
