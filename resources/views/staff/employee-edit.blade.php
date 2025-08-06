@extends('layouts.layout')

@section('content')
<div class="page-content">
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Edit Employee</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title mb-4">Employee Form</h4>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                          {{ session('success') }}
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>There were some problems with your input:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                     <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('employees.update', $employee) }}">
                        @csrf
                        @method('PUT')

                        <!-- all input fields here -->
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="fullname" value="{{ $employee->fullname }}" required />
                        </div>
                        <div class="mb-3">
                                        <label>Date of Birth</label>
                                        <div>
                                            <input type="text" class="form-control" name="dob" value="{{ $employee->dob }}" required />
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Phone No</label>
                                        <div>
                                            <input type="text" class="form-control" name="phone" value="{{ $employee->phone }}" required/>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Email</label>
                                        <div>
                                            <input type="text" class="form-control" name="email" value="{{ $employee->email }}" required/>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                    <label for="gender">Gender</label>
                                    <select name="gender" id="gender" class="form-control" required>
                                    <option value="male" {{ $employee->gender === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ $employee->gender === 'female' ? 'selected' : '' }}>Female</option>
                                     </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Address</label>
                                        <div>
                                            <input class="form-control" type="text" name="address" value="{{ $employee->address }}" required/>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>Company</label>
                                        <div>
                                            <input type="text" class="form-control" name="company" value="{{ $employee->company }}" required />
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>Department</label>
                                        <div>
                                            <input type="text" class="form-control" name="department" value="{{ $employee->department }}" required />
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>Designation</label>
                                        <div>
                                            <input type="text" class="form-control" name="designation" value="{{ $employee->designation }}" required />
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>Employment Year</label>
                                        <div>
                                            <input type="text" class="form-control" name="employment_year" value="{{ $employee->employment_year }}" required />
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                    <label>Employment Type</label>
                                    <select name="employment_type" class="form-control">
                                    <option {{ $employee->employment_type == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                    <option {{ $employee->employment_type == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                                    <option {{ $employee->employment_type == 'contract' ? 'selected' : '' }}>Contract</option>
                                    </select>
                                    </div>

                                    <div class="mb-3">
                                   <label for="role">Role</label>
                                   <select name="role" id="role" class="form-control" required>
                                   <option value="employee" {{ $employee->role === 'employee' ? 'selected' : '' }}>Employee</option>
                                   <option value="management" {{ $employee->role === 'management' ? 'selected' : '' }}>Management</option>
                                    </select>
                                    </div>

                        <!-- other fields... -->
                        <!-- gender, role, employment type, etc. -->

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary waves-effect">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
@endsection
