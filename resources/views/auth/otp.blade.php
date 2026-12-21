<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1, viewport-fit=cover"
>

<title>Verify | Cash4Africa</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="assets/img/cash4africa-logo.png">

<link
    rel="stylesheet"
    href="assets/css/style.css"
>

<style>

/* ============================================================
   CASH4AFRICA OTP / VERIFICATION PAGE
   ============================================================ */

:root{

    --otp-green:#118c1c;
    --otp-green-dark:#087313;
    --otp-green-deep:#04540d;

    --otp-yellow:#ffd52a;
    --otp-red:#d50b0b;

    --otp-white:#ffffff;

    --otp-bg:#f4faf3;

    --otp-text:#17221a;

    --otp-muted:#6d786f;

    --otp-border:#d8e3d9;

    --otp-shadow:
        0 30px 80px rgba(0,0,0,.15),
        0 8px 24px rgba(0,0,0,.08);
}


/* ============================================================
   RESET
   ============================================================ */

html{

    width:100%;

    min-height:100%;

    margin:0;

    padding:0;

    -webkit-text-size-adjust:100%;

    text-size-adjust:100%;

}


body.otp-page,
body.otp-page *,
body.otp-page *::before,
body.otp-page *::after{

    box-sizing:border-box;

}


body.otp-page{

    width:100%;

    min-width:320px;

    min-height:100vh;
    min-height:100dvh;

    margin:0 !important;

    padding:0 !important;

    overflow-x:hidden;

    overflow-y:auto;

    color:var(--otp-text);

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Helvetica,
        Arial,
        sans-serif;

    background:

        radial-gradient(
            circle at 5% 10%,
            rgba(211,233,90,.42),
            transparent 27%
        ),

        radial-gradient(
            circle at 96% 88%,
            rgba(210,99,68,.17),
            transparent 26%
        ),

        linear-gradient(
            135deg,
            #f3f8ee 0%,
            #ffffff 48%,
            #edf7ed 100%
        );

    -webkit-font-smoothing:antialiased;

    -moz-osx-font-smoothing:grayscale;

}


/* ============================================================
   MONEY ANIMATION
   ============================================================ */

.otp-money-layer{

    position:fixed;

    inset:0;

    z-index:0;

    overflow:hidden;

    pointer-events:none;

}


.otp-money{

    position:absolute;

    display:flex;

    align-items:center;

    justify-content:center;

    width:58px;

    height:58px;

    border-radius:50%;

    color:#fff;

    font-size:20px;

    font-weight:900;

    opacity:.16;

    background:
        linear-gradient(
            135deg,
            var(--otp-green),
            var(--otp-green-deep)
        );

    box-shadow:
        0 14px 30px
        rgba(4,84,13,.16);

    animation:
        otpMoneyFloat
        9s
        ease-in-out
        infinite;

}


.otp-money.gold{

    color:#4c3d00;

    background:
        linear-gradient(
            145deg,
            #ffe872,
            var(--otp-yellow)
        );

}


.otp-money.red{

    background:
        linear-gradient(
            145deg,
            #eb4545,
            #a50000
        );

}


.otp-money:nth-child(1){

    left:3%;

    top:10%;

}


.otp-money:nth-child(2){

    left:8%;

    top:55%;

    animation-delay:1s;

}


.otp-money:nth-child(3){

    right:4%;

    top:14%;

    animation-delay:2s;

}


.otp-money:nth-child(4){

    right:8%;

    top:67%;

    animation-delay:3s;

}


.otp-money:nth-child(5){

    left:47%;

    top:4%;

    animation-delay:4s;

}


@keyframes otpMoneyFloat{

    0%,
    100%{

        transform:
            translate3d(0,0,0)
            rotate(0deg);

    }

    25%{

        transform:
            translate3d(12px,-26px,0)
            rotate(10deg);

    }

    50%{

        transform:
            translate3d(-6px,14px,0)
            rotate(-8deg);

    }

    75%{

        transform:
            translate3d(8px,-16px,0)
            rotate(6deg);

    }

}


/* ============================================================
   PAGE WRAPPER
   ============================================================ */

.otp-screen{

    position:relative;

    z-index:2;

    width:100%;

    min-height:100vh;
    min-height:100dvh;

    display:flex;

    align-items:flex-start;

    justify-content:center;

    padding:
        35px
        20px
        45px;

}


/* ============================================================
   MAIN CARD
   ============================================================ */

.otp-layout{

    width:min(1100px,94vw);

    min-height:760px;

    display:grid;

    grid-template-columns:
        minmax(0,58%)
        minmax(0,42%);

    overflow:hidden;

    border-radius:30px;

    background:#fff;

    box-shadow:var(--otp-shadow);

    animation:
        otpPageEnter
        .65s
        ease;

}


@keyframes otpPageEnter{

    from{

        opacity:0;

        transform:
            translateY(20px)
            scale(.98);

    }

    to{

        opacity:1;

        transform:
            translateY(0)
            scale(1);

    }

}


/* ============================================================
   LEFT PANEL
   ============================================================ */

.otp-form-panel{

    min-width:0;

    padding:
        38px
        48px
        46px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #fbfefb
        );

}


/* ============================================================
   BACK
   ============================================================ */

.otp-back{

    display:inline-flex;

    align-items:center;

    gap:6px;

    color:#536057;

    font-size:14px;

    font-weight:800;

    text-decoration:none;

    transition:
        color .2s ease,
        transform .2s ease;

}


.otp-back:hover{

    color:var(--otp-green);

    transform:translateX(-4px);

}


/* ============================================================
   BRAND
   ============================================================ */

.otp-brand{

    display:flex;

    align-items:center;

    gap:14px;

    margin-top:22px;

}


.otp-brand img{

    width:68px;

    height:68px;

    object-fit:contain;

    border-radius:12px;

    box-shadow:
        0 8px 18px
        rgba(0,0,0,.10);

}


.otp-brand strong{

    display:block;

    font-size:24px;

    line-height:1.05;

}


.otp-brand small{

    display:block;

    margin-top:4px;

    color:var(--otp-muted);

    font-size:11px;

}


/* ============================================================
   HEADING
   ============================================================ */

.otp-heading{

    margin-top:28px;

}


.otp-heading h1{

    margin:0;

    font-size:
        clamp(
            34px,
            3.2vw,
            46px
        );

    line-height:1.06;

    letter-spacing:-1px;

}


.otp-heading h1 span{

    color:var(--otp-green);

}


.otp-heading p{

    margin:
        12px
        0
        0;

    color:var(--otp-muted);

    font-size:15px;

    line-height:1.65;

}


/* ============================================================
   PROGRESS
   ============================================================ */

.otp-progress{

    display:grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0,1fr)
        );

    gap:9px;

    margin:
        30px
        0
        32px;

}


.otp-progress-item{

    min-width:0;

}


.otp-progress-bar{

    width:100%;

    height:6px;

    border-radius:999px;

    background:#dfe8e0;

}


.otp-progress-item.active
.otp-progress-bar{

    background:
        linear-gradient(
            90deg,
            var(--otp-green),
            #3db845
        );

}


.otp-progress-label{

    display:flex;

    justify-content:space-between;

    margin-top:7px;

    color:#89918b;

    font-size:9px;

    font-weight:800;

    text-transform:uppercase;

}


.otp-progress-item.active
.otp-progress-label{

    color:var(--otp-green);

}


/* ============================================================
   VERIFICATION FORM
   ============================================================ */

.otp-form{

    width:100%;

}


.otp-label{

    display:block;

    margin-bottom:8px;

    color:#344238;

    font-size:14px;

    font-weight:800;

}


/* ============================================================
   OTP CODE
   ============================================================ */

.otp-code-wrap{

    position:relative;

    width:100%;

}


.otp-code{

    width:100%;

    height:66px;

    padding:
        0
        20px;

    border:
        1px solid
        var(--otp-border);

    border-radius:15px;

    outline:none;

    background:#fcfdfc;

    color:#17221a;

    font-size:24px;

    font-weight:800;

    letter-spacing:10px;

    text-align:center;

    -webkit-appearance:none;

    appearance:none;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease,
        transform .25s ease;

}


.otp-code:hover{

    border-color:#a9ccac;

}


.otp-code:focus{

    border-color:var(--otp-green);

    background:#fff;

    box-shadow:
        0 0 0 4px
        rgba(17,140,28,.10);

    transform:translateY(-1px);

}


/* ============================================================
   DEVICE TRUST
   ============================================================ */

.otp-trust{

    display:flex;

    align-items:flex-start;

    gap:10px;

    margin-top:20px;

    color:#465149;

    font-size:13px;

    font-weight:600;

    line-height:1.45;

}


.otp-trust input{

    width:18px;

    height:18px;

    flex:0 0 auto;

    margin-top:1px;

    accent-color:var(--otp-green);

}


/* ============================================================
   INFO BOX
   ============================================================ */

.otp-notice{

    display:flex;

    align-items:flex-start;

    gap:12px;

    margin-top:24px;

    padding:
        16px
        17px;

    border:
        1px solid
        #d9e8db;

    border-radius:14px;

    background:#f2f9f3;

    color:#546158;

    font-size:12px;

    line-height:1.55;

}


.otp-notice-icon{

    display:flex;

    align-items:center;

    justify-content:center;

    width:27px;

    height:27px;

    flex:0 0 auto;

    border-radius:50%;

    color:#fff;

    background:var(--otp-green);

    font-weight:900;

}


/* ============================================================
   VERIFY BUTTON
   ============================================================ */

.otp-submit{

    position:relative;

    width:100%;

    height:54px;

    margin-top:24px;

    overflow:hidden;

    border:0;

    border-radius:14px;

    cursor:pointer;

    color:#fff;

    background:
        linear-gradient(
            135deg,
            var(--otp-green),
            var(--otp-green-dark)
        );

    font-size:15px;

    font-weight:900;

    box-shadow:
        0 10px 24px
        rgba(17,140,28,.20);

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.otp-submit::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:70%;

    height:100%;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.35),
            transparent
        );

    transform:skewX(-20deg);

    transition:left .65s ease;

}


.otp-submit:hover{

    transform:translateY(-2px);

    box-shadow:
        0 16px 30px
        rgba(17,140,28,.28);

}


.otp-submit:hover::before{

    left:140%;

}


/* ============================================================
   RESEND
   ============================================================ */

.otp-resend{

    margin:
        20px
        0
        0;

    text-align:center;

    color:var(--otp-muted);

    font-size:12px;

}


.otp-resend a{

    color:var(--otp-green-dark);

    font-weight:900;

    text-decoration:none;

}


.otp-resend a:hover{

    text-decoration:underline;

}


/* ============================================================
   RIGHT PANEL
   ============================================================ */

.otp-side{

    position:relative;

    min-width:0;

    min-height:760px;

    padding:
        46px
        38px;

    display:flex;

    flex-direction:column;

    justify-content:space-between;

    overflow:hidden;

    color:#fff;

    background:
        linear-gradient(
            145deg,
            #064d0e 0%,
            #076b12 45%,
            #0d8618 100%
        );

}


.otp-side::before{

    content:"";

    position:absolute;

    width:430px;

    height:430px;

    right:-230px;

    top:-160px;

    border-radius:50%;

    border:
        68px solid
        rgba(255,255,255,.045);

}


.otp-side::after{

    content:"";

    position:absolute;

    width:350px;

    height:350px;

    left:-190px;

    bottom:-220px;

    border-radius:50%;

    background:
        rgba(255,213,42,.07);

}


/* ============================================================
   RIGHT HEADER
   ============================================================ */

.otp-side-top{

    position:relative;

    z-index:2;

}


.otp-side-badge{

    display:inline-flex;

    align-items:center;

    padding:
        9px
        13px;

    border:
        1px solid
        rgba(255,255,255,.16);

    border-radius:999px;

    background:
        rgba(255,255,255,.10);

    font-size:10px;

    font-weight:800;

}


/* ============================================================
   SECURITY VISUAL
   ============================================================ */

.otp-security-visual{

    position:relative;

    z-index:2;

    display:flex;

    align-items:center;

    justify-content:center;

    margin:
        40px
        0;

}


.otp-lock-ring{

    position:relative;

    display:flex;

    align-items:center;

    justify-content:center;

    width:180px;

    height:180px;

    border-radius:50%;

    border:
        1px solid
        rgba(255,255,255,.15);

    background:
        rgba(255,255,255,.08);

    box-shadow:
        0 22px 45px
        rgba(0,0,0,.14);

    animation:
        otpLockFloat
        4.5s
        ease-in-out
        infinite;

}


.otp-lock-ring::before{

    content:"";

    position:absolute;

    inset:17px;

    border:
        1px dashed
        rgba(255,255,255,.18);

    border-radius:50%;

    animation:
        otpRingSpin
        14s
        linear
        infinite;

}


.otp-lock{

    position:relative;

    z-index:2;

    font-size:72px;

}


@keyframes otpLockFloat{

    0%,
    100%{

        transform:translateY(0);

    }

    50%{

        transform:translateY(-10px);

    }

}


@keyframes otpRingSpin{

    to{

        transform:rotate(360deg);

    }

}


/* ============================================================
   SECURITY TEXT
   ============================================================ */

.otp-security-card{

    position:relative;

    z-index:2;

}


.otp-security-card h2{

    margin:0;

    font-size:
        clamp(
            34px,
            3vw,
            44px
        );

    line-height:1.08;

    letter-spacing:-1px;

}


.otp-security-card h2 span{

    color:var(--otp-yellow);

}


.otp-security-card p{

    margin:
        16px
        0
        0;

    color:
        rgba(255,255,255,.80);

    font-size:14px;

    line-height:1.7;

}


/* ============================================================
   SECURITY FEATURES
   ============================================================ */

.otp-security-grid{

    position:relative;

    z-index:2;

    display:grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );

    gap:10px;

    margin-top:28px;

}


.otp-security-item{

    padding:
        14px
        12px;

    border:
        1px solid
        rgba(255,255,255,.10);

    border-radius:12px;

    background:
        rgba(255,255,255,.08);

    font-size:10px;

    font-weight:700;

    text-align:center;

    transition:
        transform .25s ease,
        background .25s ease;

}


.otp-security-item:hover{

    transform:translateY(-4px);

    background:
        rgba(255,255,255,.14);

}


.otp-security-item b{

    display:block;

    margin-bottom:4px;

    color:var(--otp-yellow);

    font-size:18px;

}


/* ============================================================
   TABLET
   ============================================================ */

@media(max-width:900px){

    .otp-screen{

        padding:
            20px
            14px
            30px;

    }


    .otp-layout{

        width:min(760px,96vw);

        grid-template-columns:1fr;

    }


    .otp-form-panel{

        padding:
            32px
            34px
            42px;

    }


    .otp-side{

        min-height:650px;

        padding:
            40px
            34px;

    }

}


/* ============================================================
   MOBILE
   ============================================================ */

@media(max-width:600px){

    body.otp-page{

        background:#fff;

    }


    .otp-money-layer{

        display:none;

    }


    .otp-screen{

        display:block;

        padding:0;

    }


    .otp-layout{

        width:100%;

        min-height:100vh;
        min-height:100dvh;

        border-radius:0;

        box-shadow:none;

    }


    .otp-form-panel{

        padding:
            max(
                22px,
                env(safe-area-inset-top)
            )
            17px
            34px;

    }


    .otp-brand img{

        width:58px;

        height:58px;

    }


    .otp-brand strong{

        font-size:20px;

    }


    .otp-brand small{

        font-size:10px;

    }


    .otp-heading{

        margin-top:22px;

    }


    .otp-heading h1{

        font-size:31px;

    }


    .otp-heading p{

        font-size:13px;

    }


    .otp-progress{

        margin:
            24px
            0
            28px;

    }


    .otp-progress-label{

        display:none;

    }


    .otp-label{

        font-size:12px;

    }


    .otp-code{

        height:58px;

        font-size:22px;

        letter-spacing:8px;

    }


    .otp-trust{

        font-size:11px;

    }


    .otp-notice{

        font-size:11px;

    }


    .otp-submit{

        height:52px;

        font-size:14px;

    }


    .otp-side{

        min-height:600px;

        padding:
            32px
            18px
            max(
                38px,
                env(safe-area-inset-bottom)
            );

    }


    .otp-lock-ring{

        width:150px;

        height:150px;

    }


    .otp-lock{

        font-size:60px;

    }


    .otp-security-card h2{

        font-size:32px;

    }


    .otp-security-card p{

        font-size:12px;

    }

}


/* ============================================================
   SMALL MOBILE
   ============================================================ */

@media(max-width:390px){

    .otp-form-panel{

        padding-left:14px;

        padding-right:14px;

    }


    .otp-heading h1{

        font-size:28px;

    }


    .otp-code{

        letter-spacing:6px;

        font-size:20px;

    }


    .otp-security-grid{

        grid-template-columns:1fr;

    }

}


/* ============================================================
   ACCESSIBILITY
   ============================================================ */

.otp-page a:focus-visible,
.otp-page button:focus-visible,
.otp-page input:focus-visible{

    outline:
        3px solid
        rgba(255,213,42,.9);

    outline-offset:2px;

}


@media(prefers-reduced-motion:reduce){

    .otp-page *,
    .otp-page *::before,
    .otp-page *::after{

        animation-duration:.001ms !important;

        animation-iteration-count:1 !important;

        transition-duration:.001ms !important;

    }

}

</style>

</head>


<body class="otp-page">


<!-- =========================================================
     MONEY ANIMATION
     ========================================================= -->

<div class="otp-money-layer">

    <div class="otp-money">
        ₦
    </div>

    <div class="otp-money gold">
        $
    </div>

    <div class="otp-money red">
        £
    </div>

    <div class="otp-money gold">
        €
    </div>

    <div class="otp-money">
        ₵
    </div>

</div>



<div class="otp-screen">


<main class="otp-layout">


<!-- =========================================================
     LEFT PANEL
     ========================================================= -->

<section class="otp-form-panel">


    <a
        class="otp-back"
        href="{{ $mode === "login" ? "/login" : "/signup" }}"
    >
        ← Back
    </a>



    <!-- BRAND -->

    <div class="otp-brand">

        <img
            src="assets/img/cash4africa-logo.png"
            alt="Cash4Africa Logo"
        >


        <div>

            <strong>
                Cash4Africa
            </strong>

            <small>
                International Digital Wallet
            </small>

        </div>

    </div>



    <!-- HEADING -->

    <div class="otp-heading">

        <h1>

            <?= $mode === 'login'
                ? 'Verify your <span>sign-in.</span>'
                : 'Verify your <span>account.</span>' ?>

        </h1>


        <p>
            Enter the six-digit verification code sent to
            <strong>{{ $email ?? 'your email address' }}</strong>.
        </p>

    </div>



    <!-- PROGRESS -->

    <div class="otp-progress">


        <div class="otp-progress-item active">

            <div class="otp-progress-bar"></div>

            <div class="otp-progress-label">

                <span>Account</span>

                <span>01</span>

            </div>

        </div>



        <div class="otp-progress-item active">

            <div class="otp-progress-bar"></div>

            <div class="otp-progress-label">

                <span>Verify</span>

                <span>02</span>

            </div>

        </div>



        <div
            class="otp-progress-item
            <?= $mode === 'login' ? 'active' : '' ?>"
        >

            <div class="otp-progress-bar"></div>

            <div class="otp-progress-label">

                <span>KYC</span>

                <span>03</span>

            </div>

        </div>



        <div class="otp-progress-item">

            <div class="otp-progress-bar"></div>

            <div class="otp-progress-label">

                <span>Wallet</span>

                <span>04</span>

            </div>

        </div>


    </div>



    <!-- VERIFICATION FORM -->

    @csrf
        @if($errors->any())
        <div style="background:#fff0f0;border:1px solid #f5c2c7;border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#842029;text-align:center">
            @foreach($errors->all() as $e)⚠ {{ $e }}<br>@endforeach
        </div>
        @endif
        @if($demoOtp)
        <div style="background:#fffbe6;border:1px solid #ffd52a;border-radius:12px;padding:12px 16px;margin-bottom:16px;text-align:center;font-size:14px">
            <strong>Demo – your code: <span style="font-size:22px;letter-spacing:4px;color:#087313">{{ $demoOtp }}</span></strong><br>
            <small>(Code also sent to {{ $email ?? 'your email' }}.)</small>
        </div>
        @endif
<form
        action="/otp?mode={{ $mode }}"
        method="post"
        class="otp-form"
        id="otpForm"
    >


        <label
            for="verificationCode"
            class="otp-label"
        >
            6-digit verification code
        </label>


        <div class="otp-code-wrap">

            <input
                id="verificationCode"
                name="code"
                class="otp-code"
                type="text"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                value=""
                autocomplete="one-time-code"
                required
            >

        </div>



        <!-- TRUST DEVICE -->

        <label class="otp-trust">

            <input
                type="checkbox"
                name="trust_device"
                checked
            >

            <span>
                Trust this device after successful verification.
            </span>

        </label>



        <div class="otp-notice">

            <div class="otp-notice-icon">✉</div>

            <div>
                Code expires in <strong id="otpCountdown">10:00</strong>.
            </div>

        </div>

        <div style="
            margin-top:12px;
            padding:11px 16px;
            border-radius:11px;
            background:#fff8e1;
            border:1px solid #ffe082;
            color:#7a5800;
            font-size:12px;
            font-weight:700;
            display:flex;
            align-items:center;
            gap:9px;
        ">
            <span style="font-size:18px;line-height:1">📬</span>
            <span>Can't find the email? <strong>Check your spam / junk folder</strong> — it may have landed there.</span>
        </div>



        <!-- BUTTON -->

        <button
            type="submit"
            class="otp-submit"
            id="verifyButton"
        >
            Verify & continue →
        </button>


    </form>



    <!-- RESEND -->

    <p class="otp-resend" id="resendWrap">

        Didn't receive the code?

        <a href="#" id="resendCode">Resend email</a>

        <span id="resendCooldown" style="display:none;color:#8a948c">
            Resend available in <strong id="resendTimer">60</strong>s
        </span>

    </p>

    <div id="resendMsg" style="display:none;margin-top:10px;text-align:center;font-size:12px;color:#087313;font-weight:700"></div>


</section>



<!-- =========================================================
     RIGHT SECURITY PANEL
     ========================================================= -->

<section class="otp-side">


    <div class="otp-side-top">

        <div class="otp-side-badge">
            🔒 Account protection
        </div>

    </div>



    <!-- ANIMATED LOCK -->

    <div class="otp-security-visual">

        <div class="otp-lock-ring">

            <div class="otp-lock">
                🔐
            </div>

        </div>

    </div>



    <!-- SECURITY DESCRIPTION -->

    <div class="otp-security-card">

        <h2>
            Secure
            <span>
                verification.
            </span>
        </h2>


        <p>
            Multi-factor authentication, trusted-device
            controls, session management, rate limiting
            and security-event auditing help protect
            access to your Cash4Africa wallet.
        </p>



        <div class="otp-security-grid">


            <div class="otp-security-item">

                <b>✓</b>

                One-time verification

            </div>


            <div class="otp-security-item">

                <b>⏱</b>

                Expiring codes

            </div>


            <div class="otp-security-item">

                <b>🔐</b>

                MFA protection

            </div>


            <div class="otp-security-item">

                <b>🛡</b>

                Device security

            </div>


        </div>

    </div>


</section>


</main>


</div>



<script src="assets/js/app.js"></script>


<script>

/* ============================================================
   NUMERIC CODE ONLY
   ============================================================ */

(function(){

    const codeInput =
        document.getElementById(
            "verificationCode"
        );


    if(!codeInput){
        return;
    }


    codeInput.addEventListener(
        "input",
        function(){

            this.value =
                this.value
                .replace(
                    /[^0-9]/g,
                    ""
                )
                .slice(
                    0,
                    6
                );

        }
    );

})();



/* ============================================================
   VERIFY BUTTON TRANSITION
   ============================================================ */

(function(){

    const form =
        document.getElementById(
            "otpForm"
        );


    const button =
        document.getElementById(
            "verifyButton"
        );


    if(
        !form ||
        !button
    ){
        return;
    }


    form.addEventListener(
        "submit",
        function(){

            button.textContent =
                "Verifying...";

            button.style.opacity =
                ".8";

            button.style.pointerEvents =
                "none";

        }
    );

})();



/* ============================================================
   COUNTDOWN TIMER + RESEND
   ============================================================ */

(function(){

    const countdownEl  = document.getElementById('otpCountdown');
    const verifyBtn    = document.getElementById('verifyButton');
    const codeInput    = document.getElementById('verificationCode');
    const resendLink   = document.getElementById('resendCode');
    const resendCool   = document.getElementById('resendCooldown');
    const resendTimer  = document.getElementById('resendTimer');
    const resendMsg    = document.getElementById('resendMsg');

    let msLeft = {{ $expiresInMs ?? 600000 }};
    let cooldownActive = false;

    // ── Main countdown ──────────────────────────────────────
    function tick() {
        msLeft -= 1000;
        if (msLeft <= 0) {
            msLeft = 0;
            if (countdownEl) countdownEl.textContent = '00:00';
            if (verifyBtn) {
                verifyBtn.disabled = true;
                verifyBtn.textContent = 'Code expired — request a new one';
                verifyBtn.style.opacity = '.5';
            }
            if (codeInput) codeInput.disabled = true;
            return;
        }
        const mins = String(Math.floor(msLeft / 60000)).padStart(2,'0');
        const secs = String(Math.floor((msLeft % 60000) / 1000)).padStart(2,'0');
        if (countdownEl) countdownEl.textContent = mins + ':' + secs;
        if (msLeft <= 60000 && countdownEl) countdownEl.style.color = '#d50b0b';
        setTimeout(tick, 1000);
    }
    if (msLeft > 0) setTimeout(tick, 1000);

    // ── Resend link ──────────────────────────────────────────
    if (!resendLink) return;

    resendLink.addEventListener('click', function(e) {
        e.preventDefault();
        if (cooldownActive) return;

        resendLink.style.pointerEvents = 'none';
        resendLink.style.opacity = '.5';
        resendLink.textContent = 'Sending...';

        fetch('/otp/resend', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content
                    || document.querySelector('input[name=_token]')?.value || ''
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                // Reset main countdown
                msLeft = data.expiresInMs || 600000;
                if (countdownEl) countdownEl.style.color = '';
                if (verifyBtn) {
                    verifyBtn.disabled = false;
                    verifyBtn.textContent = 'Verify & continue →';
                    verifyBtn.style.opacity = '1';
                }
                if (codeInput) {
                    codeInput.disabled = false;
                    codeInput.value = '';
                    codeInput.focus();
                }
                tick();

                // Show confirmation message
                if (resendMsg) {
                    resendMsg.textContent = '✓ A new code has been sent to your email.';
                    resendMsg.style.display = 'block';
                    setTimeout(() => { resendMsg.style.display = 'none'; }, 5000);
                }

                // 60-second cooldown before resend can be clicked again
                cooldownActive = true;
                resendLink.style.display = 'none';
                if (resendCool) resendCool.style.display = 'inline';
                let cd = 60;
                if (resendTimer) resendTimer.textContent = cd;
                const cdInt = setInterval(() => {
                    cd--;
                    if (resendTimer) resendTimer.textContent = cd;
                    if (cd <= 0) {
                        clearInterval(cdInt);
                        cooldownActive = false;
                        resendLink.style.display = 'inline';
                        resendLink.style.pointerEvents = '';
                        resendLink.style.opacity = '1';
                        resendLink.textContent = 'Resend email';
                        if (resendCool) resendCool.style.display = 'none';
                    }
                }, 1000);
            } else {
                resendLink.style.pointerEvents = '';
                resendLink.style.opacity = '1';
                resendLink.textContent = 'Resend email';
                alert(data.msg || 'Could not resend. Please try again.');
            }
        })
        .catch(() => {
            resendLink.style.pointerEvents = '';
            resendLink.style.opacity = '1';
            resendLink.textContent = 'Resend email';
        });
    });

})();

</script>


</body>

</html>