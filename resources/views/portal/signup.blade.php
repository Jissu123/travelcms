@extends('site.layouts.app')

@section('content')

<style>
.signup-card{
    background:#fff;
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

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
}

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

.signup-btn{
    background:linear-gradient(90deg,#ff6b00,#ff3d00);
    border:none;
    padding:12px;
    border-radius:10px;
    color:#fff;
    font-weight:600;
    transition:.3s;
}

.signup-btn:hover{
    transform:translateY(-2px);
}

.carousel-item img{
    border-radius:20px;
    height:420px;
    object-fit:cover;
}

</style>

<div class="container py-5">
    <div class="row align-items-center g-4">

        <!-- LEFT FORM -->
        <div class="col-lg-4">
            <div class="signup-card">

                <h3 class="mb-4 fw-bold">Create Account</h3>

                <form id="signupForm" method="POST" action="{{ route('portal.signup.post') }}">
                    @csrf

                    <div class="form-group-custom">
                        <i class="bi bi-person icon-left"></i>
                        <input type="text" name="name" placeholder=" " required>
                        <label>Name</label>
                    </div>

                    <div class="form-group-custom">
                        <i class="bi bi-envelope icon-left"></i>
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>

                    <div class="form-group-custom">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password" placeholder=" " required>
                        <label>Password</label>
                        <i class="bi bi-eye-slash icon-right togglePassword"></i>
                    </div>

                    <button id="signupBtn" class="signup-btn w-100">SIGN UP</button>

                    <div class="text-center mt-3">
                        Already have an account?
                        <a href="{{ route('portal.login') }}">Login</a>
                    </div>

                </form>

            </div>
        </div>

        <!-- RIGHT CAROUSEL -->
        <div class="col-lg-8">
            <div id="signupCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2500">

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

// 👁️ PASSWORD TOGGLE
document.querySelectorAll('.togglePassword').forEach(icon => {
    icon.addEventListener('click', function () {
        let input = this.parentElement.querySelector('input');

        if (input.type === "password") {
            input.type = "text";
            this.classList.replace('bi-eye-slash','bi-eye');
        } else {
            input.type = "password";
            this.classList.replace('bi-eye','bi-eye-slash');
        }
    });
});


// 🚀 SUBMIT
document.getElementById('signupForm').addEventListener('submit', function(e){

    let name = this.name.value.trim();
    let email = this.email.value.trim();
    let pass = this.password.value.trim();

    if(!name || !email || !pass){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'All fields required!',
            showConfirmButton:false,
            timer:2000
        });
        return;
    }

    Swal.fire({
        title: 'Creating Account...',
        text: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    document.getElementById('signupBtn').disabled = true;
});


// ✅ SUCCESS (AUTO CLOSE)
@if(session('msg'))
Swal.fire({
    icon: 'success',
    title: 'Check your email 📩',
    html: `
        <p>We've sent you an email. Click the link to activate your account.</p>
    `,
    showConfirmButton:false,
});
@endif


// ❌ ERROR
@if($errors->any())
Swal.fire({
    icon: 'error',
    title: '{{ $errors->first() }}',
    showConfirmButton:false,
});
@endif

</script>
@endpush