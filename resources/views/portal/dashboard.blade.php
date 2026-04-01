@extends('site.layouts.app')

@section('content')

<div class="container py-5">
    <div class="row g-4">

        <!-- LEFT SIDEBAR -->
        <div class="col-lg-3">
            <div class="card p-4 shadow-sm rounded-4 border-0">

                <div class="text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                         width="90" class="mb-3 rounded-circle shadow-sm">

                    <h6 class="mb-0 fw-semibold">{{ auth()->user()->email }}</h6>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                </div>

                <hr>

                <!-- MENU -->
                <div class="text-start">

                    <a href="{{ route('portal.profile') }}"
                       class="sidebar-link d-block mb-2">
                        <i class="bi bi-person"></i> My Profile
                    </a>

                    <a href="{{ route('portal.dashboard') }}"
                       class="sidebar-link active d-block mb-2">
                        <i class="bi bi-ticket"></i> My Bookings
                    </a>

                    <a href="{{ route('portal.travellers') }}"
                       class="sidebar-link d-block mb-2">
                        <i class="bi bi-people"></i> Travellers
                    </a>

                </div>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('portal.logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-gradient-danger w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> LOG OUT
                    </button>
                </form>

            </div>
        </div>


        <!-- RIGHT CONTENT -->
        <div class="col-lg-9">
            <div class="card p-4 shadow-sm rounded-4 border-0">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">My Booking</h4>

                    <input type="text"
                           class="form-control search-box"
                           placeholder="Search Booking">
                </div>

                <!-- TABS -->
                <div class="booking-tabs mb-4">

                    <button class="tab-btn active">
                        <i class="bi bi-calendar-check me-1"></i>
                        Upcoming Bookings
                    </button>

                    <button class="tab-btn">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancelled Booking
                    </button>

                    <button class="tab-btn">
                        <i class="bi bi-check-circle me-1"></i>
                        Complete Booking
                    </button>

                </div>

                <!-- EMPTY STATE -->
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png"
                         width="120" class="mb-3">

                    <h5 class="fw-semibold">No Bookings Yet</h5>
                    <p class="text-muted">You haven’t made any bookings yet.</p>
                </div>

            </div>
        </div>

    </div>
</div>

@if(session('msg'))
<script>
Swal.fire({
    icon: 'success',
    title: '{{ session("msg") }}',
});
</script>
@endif

<!-- STYLES -->
<style>

.sidebar-link{
    padding:10px 14px;
    border-radius:10px;
    color:#333;
    font-weight:500;
    display:flex;
    align-items:center;
    gap:8px;
    transition:0.3s;
}

.sidebar-link:hover{
    background:#f1f5ff;
    color:#0d6efd;
}

.sidebar-link.active{
    background:#e7f0ff;
    color:#0d6efd;
    font-weight:600;
}

.btn-gradient-danger{
    background:linear-gradient(45deg,#ff5f6d,#ff2e63);
    border:none;
    color:#fff;
    padding:10px;
    border-radius:10px;
}

.btn-gradient-danger:hover{
    opacity:0.9;
}

.booking-tabs{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.tab-btn{
    border:none;
    padding:10px 18px;
    border-radius:10px;
    background:#f1f1f1;
    font-weight:500;
    transition:0.3s;
}

.tab-btn.active{
    background:#0d6efd;
    color:#fff;
}

.tab-btn:hover{
    background:#0d6efd;
    color:#fff;
}

.search-box{
    max-width:220px;
    border-radius:10px;
}

</style>

@endsection