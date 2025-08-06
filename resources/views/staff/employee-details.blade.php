@extends('layouts.layout')

@section('content')
<div class="page-content">
<div class="container-fluid">

<div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary p-3">
                                                    <h5 class="text-primary"></h5>
                                                    <p></p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt="" class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    <img src="{{ asset('storage/' . $employee->passport) }}" alt="" class="img-thumbnail rounded-circle">
                                                </div>
                                                <h5 class="font-size-15 text-truncate"></h5>
                                                <p class="text-muted mb-0 text-truncate"></p>
                                            </div>

                                            <div class="col-sm-8">
                                                <div class="pt-4">
                                                   
                                                    <div class="row">
                                                        
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Personal Information</h4>
                                        <div style="margin-bottom: 30px" class="table-responsive">
                                            <table class="table table-nowrap mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">Full Name :</th>
                                                        <td>{{ $employee->fullname }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Date of Birth :</th>
                                                        <td>{{ $employee->dob }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Gender :</th>
                                                        <td>{{ $employee->gender }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Phone No :</th>
                                                        <td>{{ $employee->phone }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Email :</th>
                                                        <td>{{ $employee->email }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Address :</th>
                                                        <td>{{ $employee->address }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Subsidiary :</th>
                                                        <td>{{ $employee->company }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Department :</th>
                                                        <td>{{ $employee->department }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Designation :</th>
                                                        <td>{{ $employee->designation }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Employment Year :</th>
                                                        <td>{{ $employee->employment_year }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Employment Type :</th>
                                                        <td>{{ $employee->employment_type }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Role :</th>
                                                        <td>{{ $employee->role }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        
                                                        <a href="{{ route('employees.edit', $employee) }}" ><button style="padding: 10px" type="button" class="btn btn-primary waves-effect waves-light btn-sm">Edit</button></a>
                                        

                                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this employee?');"> @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger waves-effect waves-light">Delete</button>
                                                        </form>
                                        <a href="{{ route('staff.employee-list') }}"><button style="padding: 9px" type="button" class="btn btn-primary waves-effect waves-light btn-sm">Back to List</button></a>
                                    </div>
                                </div>
                                <!-- end card -->

                                  
                                <!-- end card -->
                            </div>         
                        </div>
 
</div> <!--container-fluid -->
</div>  <!-- page-content -->
@endsection