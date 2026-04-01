@extends('site.layouts.app')

@section('content')

<div class="container py-5 text-center">

    <div class="card p-5 shadow-sm rounded-4">

        <h3>Account Activated 🎉</h3>

        <p>You can now login to your account.</p>

        <a href="{{ route('portal.login') }}" class="btn btn-primary">
            Login
        </a>

    </div>

</div>

@endsection