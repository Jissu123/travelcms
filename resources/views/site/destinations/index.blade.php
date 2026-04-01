@extends('site.layouts.app')

@section('content')
<style>
    .destinations-wrap{
        padding: 50px 0 70px;
        background: #f7faf9;
        position: relative;
    }

    .destinations-tabs{
        max-width: 1180px;
        margin: 0 auto 40px;
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
        padding: 14px;
    }

    .tab-grid{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        align-items: center;
    }

    .tab-btn-custom{
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 64px;
        border-radius: 40px;
        font-size: 20px;
        font-weight: 700;
        text-decoration: none;
        transition: .3s ease;
    }

    .tab-btn-custom.active{
        background: #caa483;
        color: #fff;
    }

    .tab-btn-custom.active::after{
        content: "";
        position: absolute;
        bottom: -14px;
        left: 50%;
        transform: translateX(-50%);
        border-left: 13px solid transparent;
        border-right: 13px solid transparent;
        border-top: 13px solid #caa483;
    }

    .tab-btn-custom.inactive{
        color: #4b5563;
        background: #fff;
        border-left: 1px solid #ddd;
    }

    .section-title-wrap{
        text-align: center;
        margin-bottom: 35px;
    }

    .section-title-wrap h2{
        font-size: 38px;
        font-weight: 800;
        color: #16202a;
        margin-bottom: 8px;
    }

    .section-title-wrap p{
        margin: 0;
        color: #667085;
        font-size: 16px;
    }

    .state-card{
        background: #fff;
        border: 1px solid #ead7c9;
        border-radius: 24px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 8px 20px rgba(0,0,0,.05);
        transition: .35s ease;
    }

    .state-card:hover{
        transform: translateY(-8px);
        box-shadow: 0 18px 36px rgba(0,0,0,.10);
    }

    .state-card a{
        display: block;
        text-decoration: none;
        color: inherit;
        height: 100%;
    }

    .state-img-wrap{
        position: relative;
        overflow: hidden;
        height: 260px;
    }

    .state-img-wrap img{
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .4s ease;
        display: block;
    }

    .state-card:hover .state-img-wrap img{
        transform: scale(1.06);
    }

    .trending-badge{
        position: absolute;
        top: 16px;
        left: 16px;
        background: linear-gradient(90deg,#ff8a00,#ff5b61);
        color: #fff;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        z-index: 2;
    }

    .state-content{
        padding: 22px 22px 24px;
        text-align: center;
    }

    .state-content h3{
        font-size: 30px;
        font-weight: 800;
        color: #25313c;
        margin-bottom: 10px;
    }

    .state-content p{
        color: #667085;
        line-height: 1.7;
        min-height: 54px;
        margin-bottom: 20px;
    }

    .state-bottom{
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-btn{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 170px;
        min-height: 48px;
        border-radius: 999px;
        background: linear-gradient(90deg,#3797ff,#1567ea);
        color: #fff;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 8px 18px rgba(21,103,234,.22);
    }

    .book-btn:hover{
        color: #fff;
    }

    @media (max-width: 767px){
        .tab-btn-custom{
            font-size: 16px;
            min-height: 54px;
        }
        .section-title-wrap h2{
            font-size: 28px;
        }
        .state-img-wrap{
            height: 220px;
        }
        .state-content h3{
            font-size: 24px;
        }
    }
</style>

<section class="destinations-wrap">
    <div class="container">

        <div class="destinations-tabs">
            <div class="tab-grid">
                <a href="{{ route('site.destinations.index') }}" class="tab-btn-custom active">Domestic Destinations</a>
                <a href="javascript:void(0)" class="tab-btn-custom inactive">International Destinations</a>
            </div>
        </div>

        <div class="section-title-wrap">
            <h2>Top Trending Domestic States</h2>
            <p>Yahan sirf domestic ke top trending states show honge. State par click karne ke baad uske cities open honge.</p>
        </div>

        <div class="row g-4">
            @forelse($states as $state)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="state-card">
                        <a href="{{ route('site.destinations.show', $state->slug) }}">
                            <div class="state-img-wrap">
                                <span class="trending-badge">Top Trending</span>
                                <img src="{{ $state->image ? asset($state->image) : asset('assets/images/no-image.jpg') }}" alt="{{ $state->name }}">
                            </div>

                            <div class="state-content">
                                <h3>{{ $state->name }}</h3>
                                <p>{{ $state->short_description ?: 'Explore best cities, attractions and travel experiences.' }}</p>

                                <div class="state-bottom">
                                    <span class="book-btn">EXPLORE NOW</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-warning rounded-4">
                        No domestic states found.
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection