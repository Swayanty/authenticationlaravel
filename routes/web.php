<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\EmployeeController;

use App\Http\Controllers\SalaryReportController;
Route::get('/', function () {
    return view('welcome');
});


// Public routes
// 1. Show forms
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// 2. Process forms
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');



// Route::middleware(['authcheck'])->group(function(){
// Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::get('/employees', [EmployeeController::class, 'showEmployees'])->name('employee.index');
// Route::get('/employees/create', [EmployeeController::class, 'add'])->name('employee.create');
// Route::post('/employees/store', [EmployeeController::class, 'createData'])->name('employee.store');
// Route::get('/employees/edit/{slug}', [EmployeeController::class, 'edit'])->name('employee.edit');
// Route::post('/employees/update/{slug}', [EmployeeController::class, 'update'])->name('employee.update');
// Route::get('/employees/delete/{slug}', [EmployeeController::class, 'destroy'])->name('employee.delete');


// });
// routes/web.php

Route::middleware(['auth', 'admin'])->group(function() {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/employees', [EmployeeController::class, 'showEmployees'])->name('employee.index');
    Route::get('/employees/create', [EmployeeController::class, 'add'])->name('employee.create');
    Route::post('/employees/store', [EmployeeController::class, 'createData'])->name('employee.store');
    Route::get('/employees/edit/{slug}', [EmployeeController::class, 'edit'])->name('employee.edit');
    Route::post('/employees/update/{slug}', [EmployeeController::class, 'update'])->name('employee.update');
    Route::get('/employees/delete/{slug}', [EmployeeController::class, 'destroy'])->name('employee.delete');
    Route::get('/salary-report', [SalaryReportController::class, 'index'])->name('salary.report');
});




Route::middleware('auth')->group(function () {
    Route::get('/employees', [EmployeeController::class, 'showEmployees'])->name('employee.index'); // View employees
});