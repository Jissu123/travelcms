<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
      <span class="brand">Holiday</span> Package Deal
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('packages.index') }}">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contact.show') }}">Contact</a></li>
        <li class="nav-item ms-lg-2">
          @auth
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-dark btn-sm">Logout</button>
            </form>
          @else
            <a class="btn btn-dark btn-sm" href="{{ route('login') }}">Admin Login</a>
          @endauth
        </li>
      </ul>
    </div>
  </div>
</nav>
