<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Mail\SendEmployeeActivationLink;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class EmployeeController extends Controller
{
    public function create()
    {
        $subsidiaries = [
            'Felak Group',
            'Felak Concept',
            'Altex Engineering',
            'Aydol International',
            'Altex Security',
            'Koncept Digital',
            'Oceangate Oil and Gas',
            'Skills and Career Support Center',
            'Sam Empowerment Foundation',
            'Wishwich Koncept',
        ];

        return view('staff.create', compact('subsidiaries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'dob' => 'required|date',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:employees,email',
            'gender' => 'required|in:male,female',
            'address' => 'required|string',
            'company' => [
                'required',
                'string',
                Rule::in([
                    'Felak Concept',
                    'Altex Engineering',
                    'Aydol International',
                    'Altex Security',
                    'Koncept Digital',
                    'Oceangate Oil and Gas',
                    'Skills and Career Support Center',
                    'Sam Empowerment Foundation',
                    'Wishwich Koncept',
                ]),
            ],
            'department' => 'required|string',
            'designation' => 'required|string',
            'employment_year' => 'required|digits:4',
            'employment_type' => 'required|in:Full-time,Part-time,contract',
            'passport' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'role' => 'required|in:employee,management',
            'activation_email' => 'nullable|boolean',
        ]);

        if ($request->hasFile('passport')) {
            $validated['passport'] = $request->file('passport')->store('passports', 'public');
        }

        $validated['activation_email'] = $request->has('activation_email');
        $validated['activation_token'] = Str::random(64);
        $validated['is_activated'] = false;

        $employee = Employee::create($validated);

        if ($validated['activation_email']) {
            Mail::to($employee->email)->send(new SendEmployeeActivationLink($employee));
        }

        return redirect()->back()->with('success', 'Employee created and activation email sent.');
    }

    public function showOnboardingForm($token)
    {
        $employee = Employee::where('activation_token', $token)->first();

        if (!$employee) {
            abort(404, 'Invalid or expired activation link.');
        }

        return view('employee.onboard', compact('employee'));
    }

    public function completeOnboarding(Request $request, $token)
{
    $employee = Employee::where('activation_token', $token)->firstOrFail();

    $request->validate([
        'company_email' => 'required|email|unique:employees,company_email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $employee->update([
        'company_email' => $request->company_email,
        'password' => Hash::make($request->password),
        'is_activated' => true,
        'activation_token' => null,
        'activated_at' => now(),
    ]);

    return redirect()->route('employee.login.form')->with('success', 'Account created. You can now log in using your company email.');
}

public function dashboard()
{
    if (!session()->has('employee_id')) {
        return redirect()->route('employee.login.form')->with('error', 'Session expired. Please log in again.');
    }

    $employee = Employee::find(session('employee_id'));

    if (!$employee) {
        return redirect()->route('employee.login.form')->with('error', 'Employee not found. Please log in again.');
    }

    return view('employee.dashboard', compact('employee'));
}

public function listAll()
{
    $employees = Employee::latest()->paginate(10);
    return view('staff.employee-list', compact('employees'));
}

public function show(Employee $employee)
{
    return view('staff.employee-details', compact('employee'));
}

public function edit(Employee $employee)
{
    return view('staff.employee-edit', compact('employee'));
}

public function update(Request $request, Employee $employee)
{
    $validated = $request->validate([
        'fullname' => 'required|string|max:255',
        'email' => 'required|email|unique:employees,email,' . $employee->id,
        'phone' => 'required|string|max:20',
        'designation' => 'required|string',
        'department' => 'required|string',
        'address' => 'required|string',
        'employment_type' => 'required|in:Full-time,Part-time,contract',
        // Add more fields as necessary
    ]);

    $employee->update($validated);

    return redirect()->route('staff.employee.details', $employee)->with('success', 'Employee updated.');
}

public function destroy(Employee $employee)
{
    $employee->delete();
    return redirect()->route('staff.employee-list')->with('success', 'Employee deleted.');
}


}
