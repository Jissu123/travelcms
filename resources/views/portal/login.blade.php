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

/* ICONS */
.icon-left{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
}

.icon-right{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

/* BUTTON */
.auth-btn{
    background:linear-gradient(90deg,#ff6b00,#ff3d00);
    border:none;
    padding:12px;
    border-radius:10px;
    color:#fff;
    font-weight:600;
    transition:.3s;
}

.auth-btn:hover{
    transform:translateY(-2px);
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

        <!-- LEFT LOGIN -->
        <div class="col-lg-4">
            <div class="auth-card">

                <h3 class="mb-4 fw-bold">Login</h3>

                <form id="loginForm" method="POST" action="{{ route('portal.login.post') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="form-group-custom">
                        <i class="bi bi-envelope icon-left"></i>
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group-custom">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password" id="password" placeholder=" " required>
                        <label>Password</label>
                        <i class="bi bi-eye-slash icon-right togglePassword"></i>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <label>
                            <input type="checkbox" name="remember"> Remember
                        </label>

                        <a href="{{ url('/portal/reminder') }}">Forgot?</a>
                    </div>

                    <button id="loginBtn" class="auth-btn w-100">LOGIN</button>

                    <div class="text-center mt-3">
                        Don't have an account?
                        <a href="{{ route('portal.signup') }}">Sign up</a>
                    </div>

                </form>

            </div>
        </div>

        <!-- RIGHT CAROUSEL -->
        <div class="col-lg-8">
            <div id="loginCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2500">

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

// PASSWORD TOGGLE
document.querySelector('.togglePassword').addEventListener('click', function(){
    const input = document.getElementById('password');

    if(input.type === "password"){
        input.type = "text";
        this.classList.replace('bi-eye-slash','bi-eye');
    }else{
        input.type = "password";
        this.classList.replace('bi-eye','bi-eye-slash');
    }
});

// LOGIN SUBMIT
document.getElementById('loginForm').addEventListener('submit', function(e){

    let email = this.email.value.trim();
    let pass = this.password.value.trim();

    if(!email || !pass){
        e.preventDefault();

        Swal.fire({
            icon:'error',
            title:'All fields required!',
            showConfirmButton:false,
            timer:2000
        });
        return;
    }

    Swal.fire({
        title:'Logging in...',
        allowOutsideClick:false,
        didOpen: () => {
            Swal.showLoading()
        }
    });

    document.getElementById('loginBtn').disabled = true;
});


// SUCCESS
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton:false,
    timer:2500
});
@endif

// ERROR
@if($errors->any())
Swal.fire({
    icon: 'error',
    title: '{{ $errors->first() }}',
    showConfirmButton:false,
    timer:2500
});
@endif

</script>
@endpush