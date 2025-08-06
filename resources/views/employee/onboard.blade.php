<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>Register | Felak HR</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Felak HR Management App" name="Felak" />
        <meta content="HR Management App" name="Felak Group" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon2.png') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    </head>

    <body class="reg-background">
        <div class="account-pages my-5 pt-sm-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card overflow-hidden">
                            <div class="bg-primary bg-soft">
                                <div class="row">
                                    <div class="col-7">
                                        <div class="text-primary p-4">
                                            <h5 class="text-primary">Register Here</h5>
                                            <p></p>
                                        </div>
                                    </div>
                                    <div class="col-5 align-self-end">
                                        <img src="{{ asset('assets/images/profile-img.png') }}" alt="" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0"> 
                                <div>
                                    <a href="index.html">
                                        <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img src="{{ asset('assets/images/felak777.png') }}" alt="" class="rounded-circle" height="34">
                                            </span>
                                        </div>
                                    </a>
                                </div>
                                <div class="p-2">
                                @if(session('success'))
                                   <div class="alert alert-success">{{ session('success') }}</div>
                               @endif

                               @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                                 @endif
                                <form class="needs-validation" novalidate method="POST" action="{{ route('employee.onboarding.complete', $employee->activation_token) }}">

                                    @csrf
            
                                        <div class="mb-3">
                                            <label for="company_email" class="form-label">Company Email</label>
                                            <input type="email" name="company_email" class="form-control" id="company_email" placeholder="Enter your company/subsidiary email" required>  
                                            <div class="invalid-feedback">
                                                Please Enter your company/subsidiary Email
                                            </div>      
                                        </div>
                
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="text" name="password" class="form-control" id="password" placeholder="Enter password" required>
                                            <div class="invalid-feedback">
                                                Please Enter Password
                                            </div>  
                                        </div>
                
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Enter password again" required>
                                            <div class="invalid-feedback">
                                                Please Confirm Password
                                            </div>       
                                        </div>
                    
                                        <div class="mt-4 d-grid">
                                            <button class="btn btn-primary waves-effect waves-light" type="submit">Register</button>
                                        </div>

                                        
                
                                        <div class="mt-4 text-center">
                                            <p class="mb-0">By registering you agree to the Felak Group <a href="#" class="text-primary">Policy</a></p>
                                        </div>
                                    </form>
                                </div>
            
                            </div>
                        </div>
                        <div class="mt-5 text-center">
                            
                            <div>
                                <p>Already have an account ? <a href="auth-login.html" class="fw-medium text-primary"> Login</a> </p>
                                <p>© <script>document.write(new Date().getFullYear())</script> Felak Concept Group <i class="mdi mdi-heart text-danger"></i> KDIS</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- JAVASCRIPT -->
<script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

<!-- validation init -->
<script src="{{ asset('assets/js/pages/validation.init.js') }}"></script>

<!-- App js -->
<script src="{{ asset('assets/js/app.js') }}"></script>


    </body>
</html>
