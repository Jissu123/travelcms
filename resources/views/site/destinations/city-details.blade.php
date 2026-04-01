@extends('site.layouts.app')

@section('content')
<style>
    .city-details-wrap{
        padding: 55px 0 70px;
        background: #f8fafc;
    }

    .detail-card{
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #eaeaea;
        box-shadow: 0 10px 24px rgba(0,0,0,.06);
    }

    .detail-card img{
        width: 100%;
        height: 430px;
        object-fit: cover;
        display: block;
    }

    .detail-content{
        padding: 30px;
    }

    .detail-content h1{
        font-size: 42px;
        font-weight: 800;
        color: #16202a;
        margin-bottom: 12px;
    }

    .detail-content p{
        color: #667085;
        line-height: 1.85;
    }

    .back-btn{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 18px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #ddd;
        text-decoration: none;
        color: #16202a;
        font-weight: 600;
        margin-bottom: 18px;
    }
</style>

<section class="city-details-wrap">
    <div class="container">
        <a href="{{ route('site.destinations.show', $state->slug) }}" class="back-btn">← Back to {{ $state->name }}</a>

        <div class="detail-card">
            <img src="{{ $city->image ? asset($city->image) : asset('assets/images/no-image.jpg') }}" alt="{{ $city->name }}">

            <div class="detail-content">
                <div class="text-primary fw-semibold mb-2">{{ $state->name }}</div>
                <h1>{{ $city->name }}</h1>
                <p>{{ $city->short_description }}</p>
            </div>
        </div>
    </div>
</section>
@endsection