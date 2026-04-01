<div class="col-lg-3">
    <div class="card sidebar-card p-4 text-center">

        <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                width="90" class="mb-3 rounded-circle shadow-sm">
        </div>

        <h6 class="fw-semibold mb-0">{{ auth()->user()->email }}</h6>
        <small class="text-muted">{{ auth()->user()->email }}</small>

        <hr>

        <!-- MENU -->
        <div class="text-start">

            <a href="{{ route('portal.profile') }}"
               class="sidebar-item {{ request()->routeIs('portal.profile') ? 'active' : '' }}">
                <i class="bi bi-person"></i> My Profile
            </a>

            <a href="{{ route('portal.dashboard') }}"
               class="sidebar-item {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
                <i class="bi bi-ticket"></i> My Bookings
            </a>

            <a href="{{ route('portal.travellers') }}"
               class="sidebar-item {{ request()->routeIs('portal.travellers') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Travellers
            </a>

        </div>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('portal.logout') }}" class="mt-4">
            @csrf
            <button class="logout-btn">
                <i class="bi bi-box-arrow-right me-1"></i> LOG OUT
            </button>
        </form>

    </div>
</div>

<style>

.sidebar-card{
    border-radius:20px;
    border:none;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.profile-img{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
}

.sidebar-item{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 14px;
    border-radius:12px;
    margin-bottom:10px;
    text-decoration:none;
    color:#333;
    font-weight:500;
    transition:0.3s;
}

.sidebar-item:hover{
    background:#f2f6ff;
    color:#0d6efd;
}

.sidebar-item.active{
    background:#e6efff;
    color:#0d6efd;
    font-weight:600;
}

.logout-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(45deg,#ff7b00,#ff3c5f);
    color:#fff;
    font-weight:600;
}

.logout-btn:hover{
    opacity:0.9;
}

</style>