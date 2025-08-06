<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>Felak Group HRM </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Felak Group HR Management" name="description" />
        <meta content="HR Management" name="Felak Group" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon2.png') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />

        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- App Css-->
        <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />


    </head>

    <body>
        <div class="home-btn d-none d-sm-block">
            <a href="index.html" class="text-white"><i class="fas fa-home h2"></i></a>
        </div>

        <div class="my-5 pt-sm-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="index.html" class="d-block auth-logo">
                                <img src="{{ asset('assets/images/logo-1.png') }}" alt="" height="20" class="auth-logo-dark mx-auto">
                                <img src="{{ asset('assets/images/logo-1.png') }}" alt="" height="20" class="auth-logo-light mx-auto">
                            </a>
                            <div class="row justify-content-center mt-5">
                                <div class="col-sm-4">
                                    <div class="maintenance-img">
                                        <img src="{{ asset('assets/images/coming-soon.svg') }}" alt="" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>
                            </div>
                            <h2 class="mt-5">Hello {{ $employee->fullname }}</h2>
                            <p class="text-muted">You have been added to the Felak Management System. Click below to activate your account:</p>
                            <a href="{{ url('/employee/onboard/' . $employee->activation_token) }}"> Activate My Account</a>

                            
                                <p class="text-muted">Thank you,<br>Felak Management HR Team</p>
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

        <!-- Plugins js -->
        <script src="{{ asset('assets/libs/jquery-countdown/jquery.countdown.min.js') }}"></script>

        <!-- Countdown js -->
        <script src="{{ asset('assets/js/pages/coming-soon.init.js') }}"></script>

         <!-- App js -->
         <script src="{{ asset('assets/js/app.js') }}"></script>


    </body>


</html>
