<div class="admin-topbar border-bottom bg-white">
  <div class="d-flex align-items-center justify-content-between px-3 py-2">
    <div class="fw-semibold">Welcome, {{ auth()->user()->name ?? 'Admin' }}</div>
    <div class="small text-muted">Role: {{ auth()->user()->role ?? '—' }}</div>
  </div>
</div>
