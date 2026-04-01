@extends('site.layouts.app')

@section('content')
<style>
    .cities-wrap{
        padding: 55px 0 70px;
        background: #f8fafc;
    }

    .state-banner{
        position: relative;
        min-height: 320px;
        border-radius: 28px;
        overflow: hidden;
        background-size: cover;
        background-position: center;
        margin-bottom: 40px;
    }

    .state-banner::before{
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(rgba(0,0,0,.35), rgba(0,0,0,.45));
    }

    .state-banner-content{
        position: relative;
        z-index: 2;
        min-height: 320px;
        display: flex;
        align-items: center;
        padding: 40px;
        color: #fff;
    }

    .state-banner-content h1{
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .state-banner-content p{
        max-width: 760px;
        margin: 0;
        color: #f3f4f6;
        line-height: 1.8;
    }

    .breadcrumb-mini{
        font-size: 14px;
        margin-bottom: 14px;
    }

    .breadcrumb-mini a{
        color: #fff;
        text-decoration: none;
    }

    .cities-head{
        margin-bottom: 26px;
    }

    .cities-head h2{
        font-size: 34px;
        font-weight: 800;
        color: #16202a;
        margin-bottom: 8px;
    }

    .cities-head p{
        color: #667085;
        margin: 0;
    }

    .city-card{
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 22px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 8px 20px rgba(0,0,0,.05);
        transition: .35s ease;
    }

    .city-card:hover{
        transform: translateY(-7px);
        box-shadow: 0 18px 34px rgba(0,0,0,.10);
    }

    .city-card a{
        display: block;
        text-decoration: none;
        color: inherit;
        height: 100%;
    }

    .city-card img{
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: block;
    }

    .city-card-body{
        padding: 20px;
        text-align: center;
    }

    .city-card-body h3{
        font-size: 26px;
        font-weight: 800;
        color: #25313c;
        margin-bottom: 10px;
    }

    .city-card-body p{
        color: #667085;
        line-height: 1.7;
        min-height: 52px;
        margin-bottom: 16px;
    }

    .city-btn{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 160px;
        min-height: 46px;
        border-radius: 999px;
        background: linear-gradient(90deg,#3797ff,#1567ea);
        color: #fff;
        font-weight: 700;
    }

    .city-btn:hover{
        color: #fff;
    }

    @media (max-width:767px){
        .state-banner-content{
            padding: 26px;
            min-height: 250px;
        }
        .state-banner-content h1{
            font-size: 32px;
        }
    }
</style>

<section class="cities-wrap">
    <div class="container">

        <div class="state-banner" style="background-image:url('{{ $state->image ? asset($state->image) : asset('assets/images/no-image.jpg') }}')">
            <div class="state-banner-content">
                <div>
                    <div class="breadcrumb-mini">
                        <a href="{{ route('site.destinations.index') }}">Domestic</a> / {{ $state->name }}
                    </div>
                    <h1>{{ $state->name }}</h1>
                    <p>{{ $state->short_description }}</p>
                </div>
            </div>
        </div>

        <div class="cities-head">
            <h2>{{ $state->name }} Cities</h2>
            <p>Ab yahan {{ $state->name }} ke saare cities show honge.</p>
        </div>

        <div class="row g-4">
            @forelse($cities as $city)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="city-card">
                        <a href="{{ route('site.destinations.city', [$state->slug, $city->slug]) }}">
                            <img src="{{ $city->image ? asset($city->image) : asset('assets/images/no-image.jpg') }}" alt="{{ $city->name }}">
                            <div class="city-card-body">
                                <h3>{{ $city->name }}</h3>
                                <p>{{ $city->short_description ?: 'Explore top attractions and packages.' }}</p>
                                <span class="city-btn">VIEW CITY</span>
                            </div>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-warning rounded-4">
                        No cities found under {{ $state->name }}.
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection