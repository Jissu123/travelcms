@extends('site.layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.auth-card{
    background:#fff;
    border-radius:18px;
    padding:35px;
    box-shadow:0 15px 50px rgba(0,0,0,0.08);
}

/* INPUT */
.form-group-custom{
    position:relative;
    margin-bottom:20px;
}

.form-group-custom input{
    width:100%;
    padding:12px 40px;
    border-radius:10px;
    border:1px solid #ddd;
    outline:none;
    background:#fafafa;
}

.form-group-custom input:focus{
    border-color:#ff6b00;
    background:#fff;
}

/* FLOAT LABEL */
.form-group-custom label{
    position:absolute;
    left:40px;
    top:50%;
    transform:translateY(-50%);
    color:#888;
    transition:.3s;
    background:#fff;
    padding:0 5px;
}

.form-group-custom input:focus + label,
.form-group-custom input:not(:placeholder-shown) + label{
    top:-8px;
    font-size:12px;
    color:#ff6b00;
}

/* ICON */
.icon-left{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
}

/* BUTTON */
.auth-btn{
    background:linear-gradient(90deg,#ff6b00,#ff3d00);
    border:none;
    padding:12px;
    border-radius:10px;
    color:#fff;
    font-weight:600;
}

/* CAROUSEL */
.carousel-item img{
    height:420px;
    object-fit:cover;
    border-radius:20px;
}
</style>

<div class="container py-5">
    <div class="row align-items-center g-4">

        <!-- LEFT -->
        <div class="col-lg-4">
            <div class="auth-card">

                <h3 class="mb-4 fw-bold">Recover Password</h3>

                <form id="recoverForm" method="POST" action="{{ url('/portal/reminder') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="form-group-custom">
                        <i class="bi bi-envelope icon-left"></i>
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>

                    <button id="recoverBtn" class="auth-btn w-100">Continue</button>

                    <div class="text-center mt-3">
                        <a href="{{ route('portal.login') }}">Back to Login</a>
                    </div>

                </form>

            </div>
        </div>

        <!-- RIGHT CAROUSEL -->
        <div class="col-lg-8">
            <div id="recoverCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2500">

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="{{ asset('assets/img/8.avif') }}" class="w-100">
                    </div>

                    <div class="carousel-item">
                        <img src="{{ asset('assets/img/9.avif') }}" class="w-100">
                    </div>

                    <div class="carousel-item">
                        <img src="{{ asset('assets/img/10.avif') }}" class="w-100">
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection


@push('scripts')
<script>

// FORM SUBMIT
document.getElementById('recoverForm').addEventListener('submit', function(e){

    let email = this.email.value.trim();

    if(!email){
        e.preventDefault();

        Swal.fire({
            icon:'error',
            title:'Please enter email!',
            showConfirmButton:false
        });
        return;
    }

    // 🔥 LOADING
    Swal.fire({
        title:'Sending email...',
        allowOutsideClick:false,
        didOpen: () => {
            Swal.showLoading()
        }
    });

    document.getElementById('recoverBtn').disabled = true;
});


// ✅ SUCCESS ALERT (YOUR 2ND SCREENSHOT)
@if(session('success'))
Swal.fire({
    icon:'success',
    title:'Check your email',
    html:`
        We've sent you an email. Click the link in the email to reset your password.<br><br>
        If you don't see the email, check other places it might be, like your junk, spam, social, or other folders.
    `,
    confirmButtonText:'OK'
});
@endif


// ERROR
@if($errors->any())
Swal.fire({
    icon:'error',
    title:'{{ $errors->first() }}'
});
@endif

</script>
@endpush