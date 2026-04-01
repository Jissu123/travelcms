<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial">

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<table width="600" style="background:#ffffff;margin-top:30px;border-radius:10px;overflow:hidden">

    <!-- HEADER -->
    <tr>
        <td style="background:linear-gradient(90deg,#ff6b00,#ff3d3d);padding:20px;text-align:center;">
            <img src="http://127.0.0.1:8000/assets/img/logo.svg" width="120">
            <h2 style="color:#fff;margin:10px 0 0;">Holiday Package Deal</h2>
        </td>
    </tr>

    <!-- BODY -->
    <tr>
        <td style="padding:30px">

            <p style="font-size:16px;color:#333;">Hi 👋,</p>

            <p style="color:#555;">
                We received a request to reset your password.<br>
                Click the button below to set a new password.
            </p>

            <div style="text-align:center;margin:30px 0;">
                <a href="{{ $link }}"
                   style="background:#ff5a00;color:#fff;padding:14px 28px;
                   border-radius:30px;text-decoration:none;font-weight:bold;">
                   Reset My Password
                </a>
            </div>

            <p style="font-size:13px;color:#888;">
                If the button doesn't work, copy this link:
            </p>

            <p style="word-break:break-all;font-size:12px;color:#007bff;">
                {{ $link }}
            </p>

            <hr>

            <p style="font-size:12px;color:#999;">
                If you didn’t request this, you can ignore this email.
            </p>

        </td>
    </tr>

    <!-- FOOTER -->
    <tr>
        <td style="background:#fafafa;padding:15px;text-align:center;font-size:12px;color:#999;">
            © {{ date('Y') }} Holiday Package Deal
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>