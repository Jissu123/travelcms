@extends('site.layouts.app')

@section('content')
<style>
    .domestic-section{
        padding: 60px 0;
        background: #f8fafc;
    }
    .section-heading{
        text-align: center;
        margin-bottom: 35px;
    }
    .section-heading h2{
        font-size: 38px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 8px;
    }
    .section-heading p{
        color: #6b7280;
        margin: 0;
    }
    .state-card{
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        overflow: hidden;
        height: 100%;
        transition: .3s ease;
        box-shadow: 0 10px 24px rgba(15,23,42,.05);
    }
    .state-card:hover{
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15,23,42,.10);
    }
    .state-card a{
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }
    .state-card img{
        width: 100%;
        height: 260px;
        object-fit: cover;
        display: block;
    }
    .state-card-body{
        padding: 20px;
    }
    .state-card-body h3{
        font-size: 24px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 10px;
    }
    .state-card-body p{
        color: #6b7280;
        line-height: 1.7;
        min-height: 50px;
    }
    .explore-btn{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 999px;
        background: linear-gradient(90deg,#ff8a00,#ff5b61);
        color: #fff;
        font-weight: 600;
        font-size: 14px;
    }
</style>

<section class="domestic-section">
    <div class="container">
        <div class="section-heading">
            <h2>Domestic Destinations</h2>
            <p>Select a state to view all cities</p>
        </div>

        <div class="row g-4">
            @forelse($states as $state)
                <div class="col-md-6 col-lg-4">
                    <div class="state-card">
                        <a href="{{ route('site.domestic.state', $state->slug) }}">
                            <img src="{{ $state->image ? asset($state->image) : asset('assets/images/no-image.jpg') }}" alt="{{ $state->name }}">
                            <div class="state-card-body">
                                <h3>{{ $state->name }}</h3>
                                <p>{{ $state->short_description }}</p>
                                <span class="explore-btn">Explore Cities</span>
                            </div>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No states found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection