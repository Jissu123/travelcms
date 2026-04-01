<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Verify Your Account</title>
</head>

<body style="margin:0;padding:0;background:#f4f6fb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.08);">

<!-- 🔥 HEADER -->
<tr>
<td style="background:linear-gradient(90deg,#ff6b00,#ff3d00);padding:25px;text-align:center;">
    <img src="https://holidaypackagedeal.com/assets/img/logo.svg" width="120" style="margin-bottom:10px;">
    <div style="color:#fff;font-size:22px;font-weight:bold;">
        Holiday Package Deal
    </div>
</td>
</tr>

<!-- BODY -->
<tr>
<td style="padding:35px;">

<p style="font-size:18px;color:#333;margin-bottom:10px;">
Hi 👋,
</p>

<p style="font-size:15px;color:#555;line-height:1.6;">
Welcome to <b>Holiday Package Deal</b> 🎉<br>
Please verify your email address to activate your account.
</p>

<!-- BUTTON -->
<div style="text-align:center;margin:35px 0;">
<a href="{{ $link }}" 
style="background:linear-gradient(90deg,#ff6b00,#ff3d00);
color:#fff;padding:14px 35px;text-decoration:none;
border-radius:50px;font-size:16px;font-weight:600;
display:inline-block;box-shadow:0 4px 15px rgba(255,107,0,0.4);">
Activate My Account
</a>
</div>

<!-- LINK -->
<p style="font-size:13px;color:#999;">
If the button doesn’t work, copy this link:
</p>

<p style="word-break:break-all;font-size:13px;">
<a href="{{ $link }}" style="color:#0d6efd;">{{ $link }}</a>
</p>

<!-- FEATURES -->
<div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-top:25px;">
<p style="margin:0;font-size:14px;color:#333;">
✔ Book Flights & Hotels<br>
✔ Manage Your Trips<br>
✔ Get Best Travel Deals
</p>
</div>

<p style="font-size:13px;color:#aaa;margin-top:30px;">
If you didn’t create this account, you can ignore this email.
</p>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style="background:#f1f3f6;padding:20px;text-align:center;font-size:12px;color:#777;">
    <img src="https://holidaypackagedeal.com/assets/img/logo.svg" width="120">
© {{ date('Y') }} Holiday Package Deal 
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>