@extends('site.layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="container py-5">
    <div class="row g-4">

        <!-- SIDEBAR -->
        @include('portal.partials.sidebar')

        <!-- RIGHT -->
        <div class="col-lg-9">

            <!-- PERSONAL INFO -->
            <div class="card p-4 rounded-4 shadow-sm mb-4">

                <div class="d-flex justify-content-between">
                    <h5>Personal Information</h5>

                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal">
                        Edit Profile
                    </button>
                </div>

                <div class="profile-row">
                    <span>Name</span>
                    <span>{{ $user->name }}</span>
                </div>

                <div class="profile-row">
                    <span>Phone</span>
                    <span>{{ $user->phone ?? '+ADD' }}</span>
                </div>

                <div class="profile-row">
                    <span>Email</span>
                    <span>{{ $user->email }}</span>
                </div>

                <div class="profile-row">
                    <span>DOB</span>
                    <span>{{ $user->dob ?? '+ADD' }}</span>
                </div>

                <div class="profile-row">
                    <span>Gender</span>
                    <span>{{ $user->gender ?? 'Others' }}</span>
                </div>

                <div class="profile-row">
                    <span>Address</span>
                    <span>{{ $user->address ?? '+ADD' }}</span>
                </div>

            </div>

            <!-- PASSWORD -->
            <div class="card p-4 rounded-4 shadow-sm">

                <h5>Update Password</h5>

                <form method="POST" action="{{ route('portal.password.update') }}">
                    @csrf

                    <input type="password" name="current_password" class="form-control mb-3" placeholder="Current password">

                    <input type="password" name="new_password" class="form-control mb-3" placeholder="New password">

                    <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Verify password">

                    <button class="btn btn-gradient">UPDATE PASSWORD</button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <form method="POST" action="{{ route('portal.profile.update') }}">
                @csrf

                <input type="text" name="name" class="form-control mb-2" value="{{ $user->name }}">
                <input type="text" name="phone" class="form-control mb-2" value="{{ $user->phone }}">
                <input type="date" name="dob" class="form-control mb-2 flatpickr" value="{{ $user->dob }}">

                <select name="gender" class="form-control mb-2">
                    <option value="Male" {{ $user->gender=='Male'?'selected':'' }}>Male</option>
                    <option value="Female" {{ $user->gender=='Female'?'selected':'' }}>Female</option>
                    <option value="Others" {{ $user->gender=='Others'?'selected':'' }}>Others</option>
                </select>

                <textarea name="address" class="form-control mb-2">{{ $user->address }}</textarea>

                <button class="btn btn-gradient w-100">Save</button>
            </form>

        </div>
    </div>
</div>

<!-- ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

flatpickr(".flatpickr", {
    dateFormat: "Y-m-d",
    maxDate: "today", // DOB ke liye
});
flatpickr("input[name='passport_expiry']", {
    dateFormat: "Y-m-d",
    minDate: "today"
});


</script>
@if(session('success'))
<script>
Swal.fire('Success 🎉', '{{ session('success') }}', 'success');
</script>
@endif

@if(session('error'))
<script>
Swal.fire('Error ❌', '{{ session('error') }}', 'error');
</script>
@endif

<style>
.profile-row{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.btn-gradient{
    background:linear-gradient(45deg,#ff7b00,#ff3c5f);
    color:#fff;
    border:none;
    padding:10px;
    border-radius:10px;
}
</style>

@endsection