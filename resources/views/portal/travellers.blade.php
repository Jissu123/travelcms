@extends('site.layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="container py-5">
    <div class="row">

        <!-- LEFT SIDEBAR -->
        @include('portal.partials.sidebar')

        <!-- RIGHT -->
        <div class="col-lg-9">

            <!-- ADD TRAVELLER -->
            <div class="card p-4 rounded-4 shadow-sm border-0">

                <h4 class="mb-4">Add Traveller</h4>

                <form method="POST" action="{{ route('portal.travellers.store') }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Email">
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                        </div>

                        <div class="col-md-6">
                            <select name="gender" class="form-control">
                                <option value="">Gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Others</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                           <input type="text" name="dob" class="form-control flatpickr" placeholder="Select DOB">
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="passport_no" class="form-control" placeholder="Passport No">
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="passport_expiry" class="form-control flatpickr" placeholder="Expiry Date">
                        </div>

                    </div>

                    <button class="btn btn-primary mt-3">Save Traveller</button>

                </form>
            </div>


            <!-- LIST -->
            <div class="card p-4 mt-4 shadow-sm rounded-4">

                <h5>Saved Travellers</h5>

                @forelse($travellers as $t)

                <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                    <div>
                        <strong>{{ $t->name }}</strong><br>
                        <small>{{ $t->phone }}</small>
                    </div>

                    <div class="d-flex gap-2">

                        <!-- EDIT -->
                        <button class="btn btn-success btn-sm"
                            onclick="editTraveller({{ json_encode($t) }})">
                            ✏️ Edit
                        </button>

                        <!-- DELETE -->
                        <a href="{{ route('portal.travellers.delete', $t->id) }}"
                           class="btn btn-danger btn-sm deleteBtn">
                            ❌ Remove
                        </a>

                    </div>

                </div>

                @empty
                    <p class="text-muted">No travellers added yet</p>
                @endforelse

            </div>

        </div>
    </div>
</div>


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content p-4">

        <h4>Edit Traveller</h4>

        <form id="editForm" method="POST">
            @csrf

            <div class="row g-3">

                <!-- NAME -->
                <div class="col-md-6">
                    <div class="form-floating custom-floating">
                        <input type="text" name="name" id="edit_name" class="form-control" placeholder="Full Name">
                        <label>Full Name</label>
                        <i class="bi bi-person input-icon"></i>
                    </div>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6">
                    <div class="form-floating custom-floating">
                        <input type="email" name="email" id="edit_email" class="form-control" placeholder="Email">
                        <label>Email</label>
                        <i class="bi bi-envelope input-icon"></i>
                    </div>
                </div>

                <!-- PHONE -->
                <div class="col-md-6">
                    <div class="form-floating custom-floating">
                        <input type="text" name="phone" id="edit_phone" class="form-control" placeholder="Phone">
                        <label>Mobile Number</label>
                        <i class="bi bi-telephone input-icon"></i>
                    </div>
                </div>

                <!-- DOB -->
                <div class="col-md-6">
                    <div class="form-floating custom-floating">
                        <input type="text" name="dob" id="edit_dob" class="form-control flatpickr" placeholder="DOB">
                        <label>Date of Birth</label>
                        <i class="bi bi-calendar input-icon"></i>
                    </div>
                </div>

                <!-- GENDER -->
                <div class="col-12">
                    <label class="mb-2 fw-semibold">Select Gender</label>

                    <div class="d-flex gap-4">

                        <label class="custom-radio">
                            <input type="radio" name="gender" value="Male" id="g_male">
                            <span>Male</span>
                        </label>

                        <label class="custom-radio">
                            <input type="radio" name="gender" value="Female" id="g_female">
                            <span>Female</span>
                        </label>

                        <label class="custom-radio">
                            <input type="radio" name="gender" value="Others" id="g_other">
                            <span>Others</span>
                        </label>

                    </div>
                </div>

            </div>

            <button class="btn btn-gradient w-50 mt-4">
                Save Changes
            </button>
        </form>

    </div>
  </div>
</div>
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

<!-- SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '{{ session('error') }}'
});
</script>
@endif


<!-- JS -->
<script>

function editTraveller(data){

    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_phone').value = data.phone;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_dob').value = data.dob;

    // gender set
    if(data.gender === "Male") document.getElementById('g_male').checked = true;
    if(data.gender === "Female") document.getElementById('g_female').checked = true;
    if(data.gender === "Others") document.getElementById('g_other').checked = true;

    document.getElementById('editForm').action = '/portal/travellers/update/'+data.id;

    new bootstrap.Modal(document.getElementById('editModal')).show();
}


// DELETE CONFIRM
document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        let link = this.href;

        Swal.fire({
            title: 'Are you sure?',
            text: "Delete this traveller?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link;
            }
        });
    });
});

</script>
<style>
    .custom-floating {
    position: relative;
}

.custom-floating .form-control {
    border-radius: 12px;
    padding-left: 40px;
    height: 55px;
    border: 1px solid #ddd;
}

.custom-floating label {
    padding-left: 40px;
}

.input-icon {
    position: absolute;
    left: 12px;
    top: 18px;
    color: #999;
}

.form-control:focus {
    border-color: #ff6a00;
    box-shadow: 0 0 0 2px rgba(255,106,0,0.1);
}

.btn-gradient {
    background: linear-gradient(45deg,#ff7b00,#ff3c5f);
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 10px;
    font-weight: 600;
}

.custom-radio input {
    display: none;
}

.custom-radio span {
    padding: 8px 18px;
    border: 1px solid #ddd;
    border-radius: 20px;
    cursor: pointer;
}

.custom-radio input:checked + span {
    background: #007bff;
    color: #fff;
}
</style>

@endsection