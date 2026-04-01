@extends('site.layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    <div class="row align-items-center g-4">

        <!-- LEFT FORM -->
        <div class="col-lg-4">
            <div class="auth-card">

                <h3 class="fw-bold mb-4">Reset Password</h3>

                <form id="resetForm" method="POST" action="{{ route('portal.reset.post') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- PASSWORD -->
                    <div class="form-group-custom">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password" id="password" placeholder=" " required>
                        <label>New Password</label>

                        <div class="icon-right-group">
                            <i class="bi bi-key generatePassword" title="Generate"></i>
                            <i class="bi bi-clipboard copyPassword" title="Copy"></i>
                            <i class="bi bi-eye-slash togglePassword" data-target="password"></i>
                        </div>
                    </div>

                    <!-- STRENGTH -->
                    <div class="password-strength">
                        <div id="strengthBar"></div>
                    </div>
                    <small id="strengthText"></small>

                    <!-- SUGGESTIONS -->
                    <ul class="pass-tips">
                        <li>✔ Minimum 6 characters</li>
                        <li>✔ 1 uppercase</li>
                        <li>✔ 1 number</li>
                        <li>✔ 1 special character</li>
                    </ul>

                    <!-- CONFIRM -->
                    <div class="form-group-custom mt-3">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password_confirmation" id="confirmPassword" placeholder=" " required>
                        <label>Confirm Password</label>

                        <i class="bi bi-eye-slash icon-right togglePassword" data-target="confirmPassword"></i>
                    </div>

                    <button type="submit" class="btn auth-btn mt-3">
                        Change Password
                    </button>

                </form>
            </div>
        </div>

        <!-- RIGHT BANNER -->
        <div class="col-lg-8">
            <div class="auth-banner">

                <div class="slider">
                    <div class="slide active">
                        <h2>Secure Reset 🔐</h2>
                        <p>Your account safety is our priority</p>
                    </div>

                    <div class="slide">
                        <h2>Fast Process ⚡</h2>
                        <p>Reset password instantly</p>
                    </div>

                    <div class="slide">
                        <h2>Trusted Platform 💼</h2>
                        <p>Holiday Package Deal</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>

/* ===== EYE TOGGLE ===== */
document.querySelectorAll('.togglePassword').forEach(icon => {
    icon.addEventListener('click', function () {
        let target = document.getElementById(this.dataset.target);

        if (target.type === "password") {
            target.type = "text";
            this.classList.replace('bi-eye-slash','bi-eye');
        } else {
            target.type = "password";
            this.classList.replace('bi-eye','bi-eye-slash');
        }
    });
});

/* ===== PASSWORD GENERATE ===== */
document.querySelector('.generatePassword').addEventListener('click', function(){

    let chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@#$!";
    let pass = "";

    for(let i=0;i<10;i++){
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }

    document.getElementById('password').value = pass;
    document.getElementById('confirmPassword').value = pass;

    Swal.fire({
        icon:'success',
        title:'Password Generated',
        text:pass
    });
});

/* ===== COPY ===== */
document.querySelector('.copyPassword').addEventListener('click', function(){

    let pass = document.getElementById('password').value;

    if(pass === ""){
        Swal.fire('Error','Generate password first','error');
        return;
    }

    navigator.clipboard.writeText(pass);

    Swal.fire({
        icon:'success',
        title:'Copied!',
        text:'Password copied'
    });
});

/* ===== STRENGTH ===== */
let passInput = document.getElementById("password");
let bar = document.getElementById("strengthBar");
let text = document.getElementById("strengthText");

passInput.addEventListener("input", function(){

    let val = this.value;
    let strength = 0;

    if(val.length >= 6) strength++;
    if(val.match(/[A-Z]/)) strength++;
    if(val.match(/[0-9]/)) strength++;
    if(val.match(/[^A-Za-z0-9]/)) strength++;

    if(strength <= 1){
        bar.style.width = "25%";
        bar.style.background = "red";
        text.innerHTML = "Weak";
    }
    else if(strength == 2){
        bar.style.width = "50%";
        bar.style.background = "orange";
        text.innerHTML = "Medium";
    }
    else{
        bar.style.width = "100%";
        bar.style.background = "green";
        text.innerHTML = "Strong";
    }

});

/* ===== SLIDER ===== */
let slides = document.querySelectorAll('.slide');
let i = 0;

setInterval(()=>{
    slides[i].classList.remove('active');
    i = (i+1)%slides.length;
    slides[i].classList.add('active');
},3000);

/* ===== FORM ===== */
document.getElementById('resetForm').addEventListener('submit', function(e){

    let pass = document.getElementById('password').value;
    let confirm = document.getElementById('confirmPassword').value;

    if(pass === "" || confirm === ""){
        e.preventDefault();
        Swal.fire('Error','All fields required','error');
        return;
    }

    if(pass !== confirm){
        e.preventDefault();
        Swal.fire('Error','Passwords do not match','error');
        return;
    }

    Swal.fire({
        title:'Updating Password...',
        allowOutsideClick:false,
        didOpen: () => Swal.showLoading()
    });
});

/* ===== SUCCESS ===== */
@if(session('msg'))
Swal.fire({
    icon:'success',
    title:'{{ session("msg") }}',
});
@endif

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
    padding:15px 60px;
    border-radius:10px;
    border:1px solid #ddd;
}

/* ICONS */
.icon-left{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
}

.icon-right{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

.icon-right-group{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    display:flex;
    gap:8px;
    cursor:pointer;
}

/* BUTTON */
.auth-btn{
    width:100%;
    height:50px;
    background:linear-gradient(90deg,#ff7a00,#ff4d4d);
    color:#fff;
    border:none;
    border-radius:8px;
}

/* RIGHT SIDE */
.auth-banner{
    height:100%;
    min-height:420px;
    background:linear-gradient(135deg,#00c6ff,#0072ff);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
}

/* SLIDER */
.slide{
    display:none;
    text-align:center;
}
.slide.active{
    display:block;
}

/* STRENGTH */
.password-strength{
    height:5px;
    background:#eee;
    border-radius:5px;
    overflow:hidden;
}

#strengthBar{
    height:100%;
    width:0%;
    transition:.3s;
}

/* TIPS */
.pass-tips{
    font-size:12px;
    color:#666;
    margin-top:5px;
}

/* MOBILE */
@media(max-width:768px){
    .auth-banner{
        margin-top:20px;
    }
}

</style>

@endsection