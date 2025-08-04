<?php

use App\Models\Branch;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\ExportPageController;

Route::get('/', function () {
    return view('welcome');
})->name('bivaco');

Route::prefix('admin')->group(function () {
    Route::get('/distributors', [DistributorController::class, 'index'])->name('distributors.index');
    Route::get('/distributors/{id}', [DistributorController::class, 'show'])->name('distributors.show');

    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');


    Route::get('/export', [ExportPageController::class, 'export'])->name('export.index');
    
});