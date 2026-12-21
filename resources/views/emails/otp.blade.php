<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Verification Code | Cash4Africa</title>
<!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript><![endif]-->
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{background:#f0f7f0;font-family:Inter,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#17221a;-webkit-font-smoothing:antialiased}
  a{color:inherit;text-decoration:none}
</style>
</head>
<body style="background:#f0f7f0;padding:32px 16px 48px">

<table width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr><td align="center">

  <!-- CONTAINER -->
  <table width="560" cellpadding="0" cellspacing="0" role="presentation" style="max-width:560px;width:100%">

    <!-- ── HEADER ── -->
    <tr>
      <td style="background:linear-gradient(135deg,#064d0e 0%,#087313 50%,#118c1c 100%);border-radius:20px 20px 0 0;padding:36px 40px 32px;text-align:center">

        <!-- Logo circle -->
        <div style="display:inline-block;width:72px;height:72px;background:#ffffff;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.18);overflow:hidden;margin-bottom:16px">
          <img src="{{ config('app.url') }}/assets/img/cash4africa-logo.png"
               alt="Cash4Africa"
               width="72" height="72"
               style="display:block;width:72px;height:72px;object-fit:contain">
        </div>

        <div style="color:#ffffff;font-size:24px;font-weight:800;letter-spacing:-.4px;line-height:1.1">Cash4Africa</div>
        <div style="color:rgba(255,255,255,.70);font-size:12px;margin-top:4px;font-weight:500">International Digital Wallet</div>

        <!-- Decorative currency pills -->
        <div style="margin-top:20px;display:inline-flex;gap:8px;flex-wrap:wrap;justify-content:center">
          @foreach(['₦ NGN','$ USD','£ GBP','€ EUR'] as $cur)
          <span style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:999px;padding:5px 12px;color:#ffffff;font-size:11px;font-weight:700">{{ $cur }}</span>
          @endforeach
        </div>

      </td>
    </tr>

    <!-- ── BODY ── -->
    <tr>
      <td style="background:#ffffff;padding:36px 40px 28px">

        <p style="font-size:16px;color:#3a4a3d;line-height:1.65;margin-bottom:10px">
          Hi <strong>{{ $firstName }}</strong>,
        </p>

        @if($mode === 'login')
        <p style="font-size:15px;color:#4a574d;line-height:1.65;margin-bottom:24px">
          We received a request to sign in to your Cash4Africa account. Use the verification code below to complete the process.
        </p>
        @else
        <p style="font-size:15px;color:#4a574d;line-height:1.65;margin-bottom:24px">
          Welcome to Cash4Africa! You're one step away from activating your multi-currency wallet. Enter the code below to verify your account.
        </p>
        @endif

        <!-- OTP CODE BOX -->
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom:28px">
          <tr>
            <td style="background:linear-gradient(145deg,#f4faf3,#edf7ed);border:2px dashed #aed6b2;border-radius:18px;padding:28px 24px;text-align:center">
              <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:2px;color:#6d8c71;margin-bottom:12px">
                Your verification code
              </div>
              <div style="font-size:46px;font-weight:900;letter-spacing:14px;color:#087313;line-height:1;font-variant-numeric:tabular-nums">
                {{ $otp }}
              </div>
              <div style="margin-top:12px;display:inline-flex;align-items:center;gap:6px;background:#ffffff;border:1px solid #d0e8d2;border-radius:999px;padding:6px 14px">
                <span style="display:inline-block;width:8px;height:8px;background:#e05a00;border-radius:50%"></span>
                <span style="font-size:12px;color:#5a6a5d;font-weight:600">Expires in <strong style="color:#17221a">10 minutes</strong></span>
              </div>
            </td>
          </tr>
        </table>

        <!-- SECURITY NOTICE -->
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom:24px">
          <tr>
            <td style="background:#fffbe6;border:1px solid #ffd52a;border-radius:14px;padding:16px 18px">
              <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                <tr>
                  <td width="32" valign="top" style="padding-right:12px">
                    <div style="width:28px;height:28px;background:#ffd52a;border-radius:50%;text-align:center;line-height:28px;font-size:14px">🔒</div>
                  </td>
                  <td style="font-size:13px;color:#5a4800;line-height:1.6">
                    <strong>Security reminder:</strong> Never share this code with anyone. Cash4Africa staff will <strong>never</strong> ask you for your OTP via phone, email or chat.
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>

        <p style="font-size:13px;color:#6d786f;line-height:1.6">
          If you did not request this code, please ignore this email. Your account is safe — no changes have been made.
        </p>

      </td>
    </tr>

    <!-- ── STEPS STRIP (signup only) ── -->
    @if($mode === 'signup')
    <tr>
      <td style="background:#f4faf3;border-top:1px solid #e0ede1;padding:20px 40px">
        <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:#6d8c71;margin-bottom:14px;text-align:center">
          Your onboarding steps
        </div>
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
          <tr>
            @foreach([['01','Account','✓'],['02','Verify','→'],['03','KYC',''],['04','Wallet','']] as $step)
            <td width="25%" style="text-align:center;padding:0 4px">
              <div style="width:28px;height:28px;border-radius:50%;margin:0 auto 6px;line-height:28px;font-size:11px;font-weight:900;
                {{ $loop->index < 2 ? 'background:#118c1c;color:#fff' : ($loop->index === 1 ? 'background:#ffd52a;color:#17221a' : 'background:#dfe8e0;color:#6d786f') }}">
                {{ $step[2] ?: ($loop->index + 1) }}
              </div>
              <div style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;
                color:{{ $loop->index < 2 ? '#118c1c' : '#8a948c' }}">
                {{ $step[0] }}<br>{{ $step[1] }}
              </div>
            </td>
            @endforeach
          </tr>
        </table>
      </td>
    </tr>
    @endif

    <!-- ── FOOTER ── -->
    <tr>
      <td style="background:#17221a;border-radius:0 0 20px 20px;padding:24px 40px;text-align:center">
        <div style="color:rgba(255,255,255,.5);font-size:11px;line-height:1.7">
          &copy; {{ date('Y') }} Cash4Africa &nbsp;·&nbsp;
          <a href="{{ config('app.url') }}" style="color:rgba(255,255,255,.65)">cash4africa.megamediamanager.com</a><br>
          This is an automated message — do not reply to this email.
        </div>
      </td>
    </tr>

  </table>

</td></tr>
</table>

</body>
</html>
