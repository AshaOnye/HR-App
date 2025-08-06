<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;


class EmployeeLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('employee.employee-login');

    }

    public function login(Request $request)
    {
        $request->validate([
            'company_email' => 'required|email',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('company_email', $request->company_email)->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            return back()->with('error', 'Invalid login credentials');
        }

        // Store employee in session (or implement Laravel guard later)
        session(['employee_id' => $employee->id]);

        return redirect()->route('employee.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('employee_id');
        return redirect()->route('employee.login.form');
    }
}