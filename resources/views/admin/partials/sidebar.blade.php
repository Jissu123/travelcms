<aside class="admin-sidebar">
  <div class="p-3 border-bottom">
    <div class="fw-bold">TravelCMS</div>
    <div class="small text-muted">Admin Panel</div>
  </div>

  <nav class="p-2">
    <a class="side-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>

    <div class="side-head">Manage</div>
    <a class="side-link" href="{{ route('admin.nav-items.index') }}">
      <i class="bi bi-list-ul me-2"></i> Header Menu
    </a>
    <a class="side-link" href="{{ route('admin.packages.index') }}"><i class="bi bi-bag me-2"></i> Packages</a>
    <a class="side-link" href="{{ route('admin.destinations.index') }}"><i class="bi bi-geo me-2"></i> Destinations</a>
    <a class="side-link" href="{{ route('admin.testimonials.index') }}"><i class="bi bi-chat-quote me-2"></i> Testimonials</a>

    <div class="side-head">Homepage</div>
    <a class="side-link" href="{{ route('admin.home-sliders.index') }}"><i class="bi bi-images me-2"></i> Sliders</a>
    <a class="side-link" href="{{ route('admin.why-choose.index') }}"><i class="bi bi-stars me-2"></i> Why Choose Us</a>
    <a class="side-link" href="{{ route('admin.settings.home') }}"><i class="bi bi-toggles me-2"></i> Section Headings</a>
    <a class="side-link" href="{{ route('admin.nav-items.index') }}">
      <i class="bi bi-list-ul me-2"></i> Website Menu
    </a>
    <div class="side-head">Marketing</div>

    <a class="side-link" href="{{ route('admin.offers.index') }}">
        <i class="bi bi-megaphone me-2"></i> Offers
    </a>

    <div class="side-head">Settings</div>
    <a class="side-link" href="{{ route('admin.settings.site') }}"><i class="bi bi-gear me-2"></i> Site Settings</a>
    <a class="side-link" href="{{ route('admin.settings.seo') }}"><i class="bi bi-search me-2"></i> Global SEO</a>
    <a class="side-link" href="{{ route('admin.settings.seo.pages') }}"><i class="bi bi-file-earmark-text me-2"></i> Page SEO</a>
    <a class="side-link" href="{{ route('admin.settings.robots') }}"><i class="bi bi-robot me-2"></i> Robots.txt</a>

    <form class="mt-3" method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
    </form>
  </nav>
</aside>
