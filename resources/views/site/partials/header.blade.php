@php
    use Illuminate\Support\Facades\Storage;
    use App\Models\NavItem;
    use App\Models\Currency;
    use App\Models\SiteSetting;

    // Safe fallback: agar controller/view se $settings pass na ho
    $settings = $settings ?? SiteSetting::first();

    $brand = $settings?->brand_name ?? 'TravelCMS';
    $logo  = !empty($settings?->logo_path)
        ? Storage::url($settings->logo_path)
        : asset('assets/img/logo.svg');

    $navItems = NavItem::where('is_active', 1)
        ->where('show_in_header', 1)
        ->orderBy('sort_order')
        ->get();

    $currencies = Currency::where('is_active', 1)
        ->orderBy('code')
        ->get();

    $activeCurrency = session('currency', $settings?->currency ?? 'INR');
    $activeLocale   = session('locale', config('app.locale', 'en'));
    $contactPhone   = $settings?->contact_phone ?? '+91 99999 99999';
@endphp

<header class="site-header sticky-top shadow-sm bg-white" id="siteHeader">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3">

            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none border" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Open menu">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
                    <img src="{{ $logo }}" alt="{{ $brand }}" class="site-logo">
                </a>
            </div>

            <nav class="d-none d-lg-flex align-items-center gap-2 nav-icons">
                @forelse($navItems as $m)
                    @php
                        $href = $m->resolved_url ?? '#';

                        $active = false;
                        if (($m->link_type ?? '') === 'route' && !empty($m->route_name)) {
                            $active = request()->routeIs($m->route_name);
                        } elseif (($m->link_type ?? '') === 'page' && !empty($m->page_slug)) {
                            $active = request()->routeIs('page.show') && request()->route('slug') === $m->page_slug;
                        } else {
                            $active = url()->current() === $href;
                        }

                        $iconClass = $m->icon_class ?: 'bi-grid';
                        $badgeVariant = $m->badge_variant ?: 'primary';
                    @endphp

                    <a class="nav-ico {{ $active ? 'active' : '' }}" href="{{ $href }}" @if(!empty($m->open_new_tab)) target="_blank" @endif>
                        <div class="nav-ico-top">
                            @if(!empty($m->badge_text))
                                <span class="nav-badge badge bg-{{ $badgeVariant }}">{{ $m->badge_text }}</span>
                            @endif
                            <i class="bi {{ $iconClass }}"></i>
                        </div>
                        <div class="nav-ico-text">{{ strtoupper($m->label ?? 'MENU') }}</div>
                    </a>
                @empty
                    <a class="nav-ico" href="{{ route('home') }}">
                        <div class="nav-ico-top">
                            <i class="bi bi-house"></i>
                        </div>
                        <div class="nav-ico-text">HOME</div>
                    </a>
                @endforelse
            </nav>

            <div class="d-flex align-items-center gap-2">
                <!-- <button type="button" class="header-search-btn js-open-hero-search" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button> -->
                <button class="header-search-btn" data-bs-toggle="modal" data-bs-target="#ultraSearchModal">
                    <i class="bi bi-search"></i>
                </button>

                <!-- <button class="btn btn-light border rounded-pill px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#languageModal">
                    <i class="bi bi-translate me-1"></i> {{ strtoupper($activeLocale) }}
                </button> -->

                <div class="dropdown d-none d-lg-block">
                    <button class="btn btn-light border rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#currencyModal">
                        <i class="bi bi-currency-exchange me-1"></i> {{ strtoupper($activeCurrency) }}
                    </button>
                </div>

                <div class="d-none d-lg-flex align-items-center gap-2 me-2">
                    <div class="phone-wrap">
                        <span class="assist-badge">LIVE ASSISTANCE</span>
                        <a href="tel:{{ $contactPhone }}" class="phone-link">
                            <i class="bi bi-telephone me-1"></i> {{ $contactPhone }}
                        </a>
                    </div>
                </div>

                <div class="dropdown">
                    <a class="d-flex align-items-center nav-link dropdown-toggle pr-0 "
                            data-bs-toggle="dropdown"
                            type="button"
                            aria-label="Profile">
                        
                        <div class="p-2 d-flex justify-content-center align-items-center ml-3" style="border-radius: 50%; width:40px; height:40px; background-color: #dc3545;">
                                <span class="material-symbols-outlined text-white icon-2x"><i class="bi bi-person-fill fs-5"></i></span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end premium-dropdown p-2">

                        @guest
                            <li>
                                <a class="dropdown-item premium-item" href="{{ route('portal.login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>Login</span>
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item premium-item" href="{{ route('portal.signup') }}">
                                    <i class="bi bi-person-plus"></i>
                                    <span>Create Account</span>
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item premium-item" href="{{ route('portal.booking') }}">
                                    <i class="bi bi-search"></i>
                                    <span>Find Your Booking</span>
                                </a>
                            </li>
                        @endguest


                        @auth
                            <!-- 👤 USER HEADER -->
                            <li class="px-3 py-2">
                                <div class="user-box d-flex align-items-center gap-2">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                        <small class="text-muted">{{ auth()->user()->email }}</small>
                                    </div>
                                </div>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item premium-item" href="#">
                                    <i class="bi bi-bag-check"></i>
                                    <span>My Bookings</span>
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item premium-item" href="#">
                                    <i class="bi bi-person"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item premium-item" href="#">
                                    <i class="bi bi-heart"></i>
                                    <span>Wishlist</span>
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form method="POST" action="{{ route('portal.logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        @endauth

                    </ul>
                </div>
            </div>

        </div>
    </div>
</header>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <img src="{{ $logo }}" alt="{{ $brand }}" style="height:32px;">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column gap-2">
        @forelse($navItems as $m)
            @php
                $mobileHref = $m->resolved_url ?? '#';
                $mobileIcon = $m->icon_class ?: 'bi-grid';
                $mobileBadgeVariant = $m->badge_variant ?: 'primary';
            @endphp

            <a class="mobile-link d-flex align-items-center gap-2" href="{{ $mobileHref }}" @if(!empty($m->open_new_tab)) target="_blank" @endif>
                <i class="bi {{ $mobileIcon }}"></i> {{ $m->label ?? 'Menu' }}
                @if(!empty($m->badge_text))
                    <span class="badge bg-{{ $mobileBadgeVariant }} ms-auto">{{ $m->badge_text }}</span>
                @endif
            </a>
        @empty
            <a class="mobile-link d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-house"></i> Home
            </a>
        @endforelse

        <div class="mt-3 p-3 rounded-4 bg-light border">
            <div class="fw-semibold mb-2">Need help?</div>
            <a class="btn btn-primary w-100" href="tel:{{ $contactPhone }}">
                <i class="bi bi-telephone"></i> Call Now
            </a>
            <div class="small text-muted mt-2">24×7 Trip Support • Live Assistance</div>
        </div>

        <div class="mt-3 d-grid gap-2">
            <!-- <a class="btn btn-outline-primary" href="#">Login</a>
            <a class="btn btn-primary" href="#">Sign Up</a> -->
            <a class="btn btn-outline-primary" href="{{ route('portal.login') }}">Login</a>
            <a class="btn btn-primary" href="{{ route('portal.signup') }}">Sign Up</a>
        </div>

        <hr>


        <button class="btn btn-light border rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#currencyModal">
            <i class="bi bi-currency-exchange me-1"></i> {{ strtoupper($activeCurrency) }}
        </button>
    </div>
</div>

