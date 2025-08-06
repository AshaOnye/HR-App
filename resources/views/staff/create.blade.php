<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>Form </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Felak HR Management App" name="Felak" />
        <meta content="HR Management App" name="Felak Group" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon2.png') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />

        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- App Css-->
        <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />


    </head>

    <body data-sidebar="dark">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
        @include('layouts/navbar')

            

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18"></h4>

                                    
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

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

                                        <form id="employee-form" method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
                                        @csrf

                                        <div id="basic-example">
                                            <!-- Seller Details -->
                                            <h3>Personal Details</h3>
                                            <section>
                                                
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="fullname">Full Name</label>
                                                                <input type="text" id="fullname" class="form-control"  name="fullname" value="{{ old('fullname') }}" placeholder="Full Name" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="dob">Date of Birth</label>
                                                                <input type="date" id="dob" class="form-control" name="dob" value="{{ old('dob') }}" placeholder="Date of Birth" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="phone">Phone</label>
                                                                <input type="text" id="phone" class="form-control" name="phone" value="{{ old('phone') }}"  placeholder="Phone No" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="email">Email</label>
                                                                <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}"  placeholder="Email" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                    <div class="col-lg-6">
                                                    <label for="human-g">Gender</label>
                                                            <select name="gender" id="human-g" class="form-control" required>
                                                                <option value="">Select Gender</option>
                                                                <option value="male">Male</option>
                                                                <option value="female">Female</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="house-address">Address</label>
                                                                <textarea name="address" id="house-address" class="form-control" rows="1" placeholder="Enter Your Address"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                            </section>

                                            <!-- Company Document -->
                                            <h3>Company Details</h3>
                                            <section>
                                                
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="name-subsidiary">Subsidiary</label>
                                                                <select id="name-subsidiary" name="company" class="form-control" required>
                                                                   <option value="">Select Subsidiary</option>
                                                                       @foreach($subsidiaries as $subsidiary)
                                                                      <option value="{{ $subsidiary }}" {{ old('company') == $subsidiary ? 'selected' : '' }}>
                                                                            {{ $subsidiary }}
                                                                      </option>
                                                                        @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="department">Department</label>
                                                                <input type="text" id="department" class="form-control" name="department" value="{{ old('department') }}"  placeholder="Department" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="designation">Designation</label>
                                                                <input type="text" id="designation" class="form-control" name="designation" value="{{ old('designation') }}" placeholder="Designation/Role" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="employment-year">Employment Year</label>
                                                                <input type="text" id="employment-year" class="form-control" name="employment_year" value="{{ old('employment_year') }}" placeholder="Employment Year" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                                <label for="employment-type">Employment Type</label>
                                                                <select name="employment_type" id="employment-type"  class="form-control" required>
                                                                    <option value="">Select Employment Type</option>
                                                                    <option value="Full-time">Full-time</option>
                                                                    <option value="Part-time">Part-time</option>
                                                                    <option value="contract">Contract</option>
                                                                </select>
                                                            
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <!-- <div class="mb-3">
                                                                <label for="basicpill-declaration-input">Declaration</label>
                                                                <input type="text" class="form-control" id="basicpill-Declaration-input" placeholder="Declaration Details">
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                
                                            </section>

                                            <!-- Passport upload -->
                                            <h3>Passport Upload</h3>
                                            <section>
                                                
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                          <div class="mt-3">
                                                              <label class="form-label" for="upload">Upload Employee Passport</label>
                                                                <input class="form-control" id="upload" type="file" name="passport" accept="image/*">
                                                            </div>
                                                       </div>
                                                  </div>
                                                
                                            </section>

                                            <!-- Confirm Details -->
                                            <h3>Confirm Detail</h3>
                                            <section>
                                                
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                        <div class="mb-3">
                                                                <label for="role">Assign Role</label>
                                                                <select name="role" id="role" class="form-control">
                                                                <option value="">Select Role</option>
                                                                <option value="employee">Employee</option>
                                                                <option value="management">Management</option>
                                                                </select>
                                                                
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="activation">Send Activation Email to Employee</label>
                                                            <input type="checkbox" id="activation" name="activation_email" value=1 >

                                                            </div>

                                                        </div>
                                                        
                                                    </div>
                                                
                                            </section>
                                        </div>
                                      </form>

                                    </div>
                                    <!-- end card body -->
                                </div>
                                <!-- end card -->
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        

                        

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <script>document.write(new Date().getFullYear())</script> © Felak Concept Group
                            </div>
                            <div class="col-sm-6">
                                <div class="text-sm-end d-none d-sm-block">
                                    Powered By KDIS
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div data-simplebar class="h-100">
                <div class="rightbar-title d-flex align-items-center px-3 py-4">
            
                    <h5 class="m-0 me-2">Settings</h5>

                    <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                        <i class="mdi mdi-close noti-icon"></i>
                    </a>
                </div>

                <!-- Settings -->
                <hr class="mt-0" />
                <h6 class="text-center mb-0">Choose Layouts</h6>

                <div class="p-4">
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-1.jpg" class="img-thumbnail" alt="layout images">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                        <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-2.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-3.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-4.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-rtl-mode-switch">
                        <label class="form-check-label" for="dark-rtl-mode-switch">Dark RTL Mode</label>
                    </div>

            
                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->
        <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

        <!-- jquery step -->
        <script src="{{ asset('assets/libs/jquery-steps/build/jquery.steps.min.js') }}"></script>

        <!-- form wizard init -->
         <!-- <script src="{{ asset('assets/js/pages/form-wizard.init.js') }}"></script> -->

        <script src="{{ asset('assets/js/app.js') }}"></script>


        <script>
    $(document).ready(function () {
        $("#basic-example").steps({
            headerTag: "h3",
            bodyTag: "section",
            transitionEffect: "slideLeft",
            autoFocus: true,

            // This runs when the user clicks "Finish"
            onFinished: function (event, currentIndex) {
                console.log('Submitted');
                $('#employee-form').submit();
            }
        });
    });
</script>

    </body>
</html>
