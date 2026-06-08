<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeProfileViewController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get(
    '/my-profile',
    [EmployeeProfileViewController::class,'show']
)->middleware('auth')
 ->name('my-profile');


Route::middleware([
    'auth',
    'admin'
])
->prefix('admin')
->name('admin.')
->group(function () {

    Route::get(
        '/employees',
        [EmployeeController::class,'index']
    )->name('employees.index');

    Route::get(
        '/employees/{employee}',
        [EmployeeController::class,'show']
    )->name('employees.show');
    

});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

require __DIR__.'/auth.php';
