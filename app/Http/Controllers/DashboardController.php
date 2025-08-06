<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Carbon\Carbon;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    
public function index()
{
    // Total number of employees
    $totalEmployees = Employee::count();

    // New employees added in the current month
    $newEmployees = Employee::whereMonth('created_at', Carbon::now()->month)
                            ->whereYear('created_at', Carbon::now()->year)
                            ->count();

    // Employees who haven't activated their account yet
    $pendingActivations = Employee::where('is_activated', false)->count();

    return view('dashboard', compact(
        'totalEmployees',
        'newEmployees',
        'pendingActivations'
    ));
}
    
}