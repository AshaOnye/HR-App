<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Auth\EmployeeLoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\DashboardController;
use App\Models\Employee;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AdminLoginController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login');
Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('login');


// Protected Dashboard
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


Route::get('/staff/employee-details/{employee}', [EmployeeController::class, 'show'])->name('staff.employee.details');
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');


Route::get('/calendar', function () {
    return view('calendar');
}) ->name('calendar');

Route::get('/staff/leave-request', function () {
    return view('staff.leave-request');
})->name('staff.leave-request');


Route::get('/create', [EmployeeController::class, 'create'])->name('staff.create');
Route::get('/staff/employee-list', [EmployeeController::class, 'listAll'])->name('staff.employee-list');


Route::resource('employees', EmployeeController::class);

Route::get('/employee/onboard/{token}', [EmployeeController::class, 'showOnboardingForm'])->name('employee.onboard');
Route::post('/employee/onboard/{token}', [EmployeeController::class, 'completeOnboarding'])->name('employee.onboarding.complete');


Route::get('/employee/login', [\App\Http\Controllers\Auth\EmployeeLoginController::class, 'showLoginForm'])->name('employee.login.form');
Route::post('/employee/login', [\App\Http\Controllers\Auth\EmployeeLoginController::class, 'login'])->name('employee.login.submit');
Route::post('/employee/logout', [\App\Http\Controllers\Auth\EmployeeLoginController::class, 'logout'])->name('employee.logout');


Route::get('/employee/dashboard', [\App\Http\Controllers\EmployeeController::class, 'dashboard'])->name('employee.dashboard');

// Employee Calendar View
Route::get('/employee/calendar', function () {
    $employee = Employee::find(session('employee_id'));
    return view('employee.calendar', compact('employee'));
})->name('employee.calendar');


// Employee Leave Request View
Route::get('/employee/leave-request', function () {
    $employee = Employee::find(session('employee_id'));
    return view('employee.leave-request', compact('employee'));
})->name('employee.leave.request');




