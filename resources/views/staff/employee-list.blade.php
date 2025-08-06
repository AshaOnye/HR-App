@extends('layouts.layout')

@section('content')
<div class="page-content">
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Employee List</h4>

                                    

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                        @if (session('success'))
                                           <div class="alert alert-success">{{ session('success') }}</div>
                                        @endif
                                        @if($employees->count())
                                            <table class="table align-middle table-nowrap table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col" style="width: 70px;">#</th>
                                                        <th scope="col">Full name</th>
                                                        <th scope="col">Email</th>
                                                        <th scope="col">Gender</th>
                                                        <th scope="col">Subsidiary</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Activated</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($employees as $index => $employee)
                                                    <tr>
                                                        <td>
                                                            <div class="avatar-xs">
                                                            <img class="rounded-circle avatar-xs" src="{{ asset('storage/' . $employee->passport) }}" alt="">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('staff.employee.details', $employee) }}"> <h5 class="font-size-14 mb-1">{{ $employee->fullname }}</h5> </a>
                                                             <p class="text-muted mb-0">{{ $employee->designation }}</p>
                                                        </td>
                                                        <td>{{ $employee->email }}</td>
                                                        <td>
                                                            <div>
                                                                <p class="text-muted mb-0">{{ $employee->gender }}</p>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <p class="text-muted mb-0">{{ $employee->company }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-muted mb-0"> 
                                                                @if($employee->is_activated)
                                                                <span class="badge bg-success">Activated</span>
                                                                 @else
                                                               <span class="badge bg-warning text-dark">Pending</span>
                                                                @endif
                                                            
                                                            </p>
                                                        </td>
                                                        <td>
                                                            <p class="text-muted mb-0">{{ $employee->created_at->format('d M Y') }}</p>
                                                        </td>
                                                        <!-- <td>
                                                            <ul class="list-inline font-size-20 contact-links mb-0">
                                                                <li class="list-inline-item px-2">
                                                                    <a href="javascript: void(0);" title="Message"><i class="bx bx-message-square-dots"></i></a>
                                                                </li>
                                                                <li class="list-inline-item px-2">
                                                                    <a href="javascript: void(0);" title="Profile"><i class="bx bx-user-circle"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td> -->
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                                @else
                                                      <p>No employees found.</p>
                                                @endif
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                            <div class="d-flex justify-content-center mt-4">
                                                {{ $employees->links() }}
                                             </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
</div> <!--container-fluid -->
</div>  <!-- page-content -->

@endsection