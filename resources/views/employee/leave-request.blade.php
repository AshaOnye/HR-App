@extends('employee.layout')

@section('content')
<div class="page-content">
<div class="container-fluid">
<div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="index.html" class="d-block auth-logo">
                                <img src="{{ asset('assets/images/logo1.png') }}" alt="" height="20" class="auth-logo-dark mx-auto">
                                <img src="{{ asset('assets/images/logo1.png') }}" alt="" height="20" class="auth-logo-light mx-auto">
                            </a>
                            <div class="row justify-content-center mt-5">
                                <div class="col-sm-4">
                                    <div class="maintenance-img">
                                        <img src="{{ asset('assets/images/coming-soon.svg') }}" alt="" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>
                            </div>
                            <h4 class="mt-5">Coming Soon</h4>
                            <p class="text-muted">We’re working on making your leave application process seamless. This feature will be available shortly. Thank you for your patience!</p>

                            <!-- <div class="row justify-content-center mt-5">
                                <div class="col-md-8">
                                    <div data-countdown="2021/12/31" class="counter-number"></div>
                                </div> 
                            </div> -->
                        </div>
                    </div>
                </div>
</div> <!--container-fluid -->
</div>  <!-- page-content -->

@endsection
