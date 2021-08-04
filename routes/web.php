<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::resource('loans', LoanController::class)->except(['edit', 'update']);
Route::patch('loans/{loan}/return', [LoanController::class, 'markReturned'])->name('loans.return');
Route::resource('reservations', ReservationController::class)->except(['edit', 'update']);
Route::patch('reservations/{reservation}/fulfill', [ReservationController::class, 'fulfill'])->name('reservations.fulfill');
Route::patch('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::redirect('reports', 'reports/inventory')->name('reports.index');
Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
Route::get('reports/inventory/export', [ReportController::class, 'inventoryCsv'])->name('reports.inventory.export');
Route::get('reports/overdue', [ReportController::class, 'overdue'])->name('reports.overdue');
