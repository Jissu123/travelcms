@extends('site.layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    <div class="row align-items-center g-4">

        <!-- LEFT FORM -->
        <div class="col-lg-4">
            <div class="auth-card">

                <h3 class="fw-bold mb-2">View Your Reservation</h3>
                <small class="text-muted">(As a Guest User)</small>

                <form id="bookingForm" class="mt-4">

                    <!-- BOOKING ID -->
                    <div class="form-group-custom">
                        <i class="bi bi-ticket-perforated icon-left"></i>
                        <input type="text" name="booking_id" placeholder=" " required>
                        <label>Booking ID</label>
                    </div>

                    <!-- EMAIL -->
                    <div class="form-group-custom">
                        <i class="bi bi-envelope icon-left"></i>
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>

                    <button class="btn auth-btn mt-3 w-100">
                        Show My Booking
                    </button>

                </form>

                <!-- LINKS -->
                <div class="text-center mt-3">
                    Don't have an account?
                    <a href="{{ route('portal.signup') }}">Sign up</a>
                </div>

                <div class="divider my-3">OR</div>

                <div class="text-center">
                    Already have an account?
                    <a href="{{ route('portal.login') }}">Login</a>
                </div>

            </div>
        </div>

        <!-- RIGHT BANNER -->
        <div class="col-lg-8">
            <div class="auth-banner-img">

                <div class="banner-box">
                    <h2 class="mb-3">My Trips</h2>

                    <ul class="list-unstyled">
                        <li>✔ Print e-ticket</li>
                        <li>✔ See booking details</li>
                        <li>✔ Modify booking</li>
                        <li>✔ Cancel booking</li>
                        <li>✔ Check refund status</li>
                    </ul>

                    <img src="{{ asset('assets/img/10.avif') }}" class="banner-img">

                </div>

            </div>
        </div>

    </div>
</div>

<script>

/* ===== FORM VALIDATION ===== */
document.getElementById('bookingForm').addEventListener('submit', function(e){

    let id = document.querySelector('[name="booking_id"]').value;
    let email = document.querySelector('[name="email"]').value;

    if(id === "" || email === ""){
        e.preventDefault();

        Swal.fire({
            icon:'error',
            title:'All fields required'
        });
        return;
    }

    Swal.fire({
        title:'Fetching Booking...',
        allowOutsideClick:false,
        didOpen: () => Swal.showLoading()
    });

});

</script>

<style>

/* CARD */
.auth-card{
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,0.1);
}

/* INPUT */
.form-group-custom{
    position:relative;
    margin-bottom:15px;
}

.form-group-custom input{
    width:100%;
    height:55px;
    padding:15px 45px;
    border-radius:10px;
    border:1px solid #ddd;
}

.icon-left{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
}

/* FLOAT LABEL */
.form-group-custom label{
    position:absolute;
    left:45px;
    top:50%;
    transform:translateY(-50%);
    color:#888;
    transition:.3s;
}

.form-group-custom input:focus + label,
.form-group-custom input:not(:placeholder-shown) + label{
    top:-8px;
    font-size:12px;
    color:#ff7a00;
}

/* BUTTON */
.auth-btn{
    background:linear-gradient(90deg,#ff7a00,#ff4d4d);
    color:#fff;
    border:none;
    height:50px;
    border-radius:8px;
}

/* DIVIDER */
.divider{
    text-align:center;
    position:relative;
    font-size:13px;
    color:#888;
}

.divider::before,
.divider::after{
    content:"";
    position:absolute;
    top:50%;
    width:40%;
    height:1px;
    background:#ddd;
}

.divider::before{left:0;}
.divider::after{right:0;}

/* RIGHT SIDE */
.auth-banner-img{
    height:100%;
}

.banner-box{
    background:#dff3f5;
    border-radius:16px;
    padding:30px;
    position:relative;
    overflow:hidden;
}

.banner-img{
    width:200px;
    position:absolute;
    right:20px;
    bottom:10px;
}

/* MOBILE */
@media(max-width:768px){
    .banner-img{
        position:static;
        width:100%;
        margin-top:20px;
    }
}

</style>

@endsection