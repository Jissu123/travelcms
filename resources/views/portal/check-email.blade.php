@extends('site.layouts.app')

@section('content')

<div class="container py-5">
    <div class="row align-items-center">

        <!-- LEFT -->
        <div class="col-lg-6">
            <h2 class="text-primary">Check your email</h2>

            <p>
                We've sent you an email. Click the link in the email to activate your account.
            </p>

            <p>
                If you don't see the email, check your junk, spam, social, or other folders.
            </p>

            <p>
                Already have an account? 
                <a href="{{ route('portal.login') }}" class="text-primary">Login</a>
            </p>

            <div class="text-center my-2">----------------------------- OR -------------------------------</div>

            <p>
                Don't want to sign up now? 
                <a href="{{ route('portal.booking') }}" class="text-primary">View Booking</a>
            </p>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="col-lg-6 text-center">
            <img src="{{ asset('assets/img/hotel-offers.jpg') }}" class="img-fluid" style="max-height:300px;">
        </div>

    </div>
</div>

@endsection