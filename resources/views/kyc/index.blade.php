<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="apple-touch-icon" href="/favicon.png">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1, viewport-fit=cover"
>

<title>KYC & Compliance | Cash4Africa</title>

<link
    rel="stylesheet"
    href="assets/css/style.css"
>

<style>

/* ============================================================
   CASH4AFRICA
   KYC & COMPLIANCE PAGE
   ============================================================ */

:root{

    --kyc-green:#118c1c;
    --kyc-green-dark:#087313;
    --kyc-green-deep:#04540d;

    --kyc-yellow:#ffd52a;
    --kyc-red:#d50b0b;

    --kyc-white:#ffffff;

    --kyc-text:#17221a;

    --kyc-muted:#6d786f;

    --kyc-border:#d8e3d9;

    --kyc-soft:#f4faf3;

    --kyc-shadow:
        0 30px 80px rgba(0,0,0,.14),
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

    scroll-behavior:smooth;

}


body.kyc-page,
body.kyc-page *,
body.kyc-page *::before,
body.kyc-page *::after{

    box-sizing:border-box;

}


body.kyc-page{

    width:100%;

    min-width:320px;

    min-height:100vh;
    min-height:100dvh;

    margin:0 !important;

    padding:0 !important;

    overflow-x:hidden;

    overflow-y:auto;

    color:var(--kyc-text);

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
            circle at 5% 8%,
            rgba(211,233,90,.42),
            transparent 27%
        ),

        radial-gradient(
            circle at 96% 88%,
            rgba(210,99,68,.16),
            transparent 25%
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

.kyc-money-layer{

    position:fixed;

    inset:0;

    z-index:0;

    overflow:hidden;

    pointer-events:none;

}


.kyc-money{

    position:absolute;

    width:58px;

    height:58px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    color:#ffffff;

    font-size:20px;

    font-weight:900;

    opacity:.16;

    background:
        linear-gradient(
            135deg,
            var(--kyc-green),
            var(--kyc-green-deep)
        );

    box-shadow:
        0 14px 30px rgba(4,84,13,.16);

    animation:
        kycMoneyFloat
        9s
        ease-in-out
        infinite;

}


.kyc-money.gold{

    color:#4b3c00;

    background:
        linear-gradient(
            145deg,
            #ffe872,
            var(--kyc-yellow)
        );

}


.kyc-money.red{

    color:#ffffff;

    background:
        linear-gradient(
            145deg,
            #eb4545,
            #a50000
        );

}


.kyc-money:nth-child(1){

    left:3%;

    top:10%;

}


.kyc-money:nth-child(2){

    left:8%;

    top:58%;

    animation-delay:1s;

}


.kyc-money:nth-child(3){

    right:4%;

    top:15%;

    animation-delay:2s;

}


.kyc-money:nth-child(4){

    right:8%;

    top:66%;

    animation-delay:3s;

}


.kyc-money:nth-child(5){

    left:48%;

    top:4%;

    animation-delay:4s;

}


.kyc-money:nth-child(6){

    right:32%;

    bottom:5%;

    animation-delay:5s;

}


@keyframes kycMoneyFloat{

    0%,
    100%{

        transform:
            translate3d(0,0,0)
            rotate(0deg);

    }

    25%{

        transform:
            translate3d(12px,-28px,0)
            rotate(12deg);

    }

    50%{

        transform:
            translate3d(-8px,15px,0)
            rotate(-8deg);

    }

    75%{

        transform:
            translate3d(7px,-18px,0)
            rotate(7deg);

    }

}


/* ============================================================
   SCREEN WRAPPER
   ============================================================ */

.kyc-screen{

    position:relative;

    z-index:2;

    width:100%;

    min-height:100vh;
    min-height:100dvh;

    display:flex;

    justify-content:center;

    align-items:flex-start;

    padding:
        35px
        20px
        50px;

}


/* ============================================================
   MAIN LAYOUT
   ============================================================ */

.kyc-layout{

    width:min(1180px,94vw);

    display:grid;

    grid-template-columns:
        minmax(0,60%)
        minmax(0,40%);

    align-items:stretch;

    overflow:hidden;

    border-radius:30px;

    background:#ffffff;

    box-shadow:var(--kyc-shadow);

    animation:
        kycPageEnter
        .7s
        ease;

}


@keyframes kycPageEnter{

    from{

        opacity:0;

        transform:
            translateY(18px)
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

.kyc-form-panel{

    min-width:0;

    padding:
        38px
        46px
        48px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #fbfefb
        );

}


/* ============================================================
   TOP
   ============================================================ */

.kyc-top{

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:15px;

}


.kyc-back{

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


.kyc-back:hover{

    color:var(--kyc-green);

    transform:translateX(-4px);

}


.kyc-badge{

    display:inline-flex;

    align-items:center;

    gap:7px;

    padding:
        8px
        12px;

    border-radius:999px;

    color:var(--kyc-green-dark);

    background:#edf8ed;

    font-size:11px;

    font-weight:800;

}


.kyc-badge-dot{

    width:8px;

    height:8px;

    border-radius:50%;

    background:#15a22a;

    animation:
        kycPulse
        1.8s
        infinite;

}


@keyframes kycPulse{

    50%{

        box-shadow:
            0 0 0 8px
            rgba(21,162,42,0);

    }

}


/* ============================================================
   BRAND
   ============================================================ */

.kyc-brand{

    display:flex;

    align-items:center;

    gap:14px;

    margin-top:22px;

}


.kyc-brand img{

    width:68px;

    height:68px;

    object-fit:contain;

    border-radius:12px;

    box-shadow:
        0 8px 18px
        rgba(0,0,0,.10);

}


.kyc-brand strong{

    display:block;

    color:var(--kyc-text);

    font-size:24px;

    line-height:1.05;

}


.kyc-brand small{

    display:block;

    margin-top:4px;

    color:var(--kyc-muted);

    font-size:11px;

}


/* ============================================================
   HEADING
   ============================================================ */

.kyc-heading{

    margin-top:26px;

}


.kyc-heading h1{

    margin:0;

    color:var(--kyc-text);

    font-size:
        clamp(
            34px,
            3vw,
            44px
        );

    line-height:1.06;

    letter-spacing:-1px;

}


.kyc-heading h1 span{

    color:var(--kyc-green);

}


.kyc-heading p{

    max-width:690px;

    margin:
        12px
        0
        0;

    color:var(--kyc-muted);

    font-size:14px;

    line-height:1.65;

}


/* ============================================================
   PROGRESS
   ============================================================ */

.kyc-progress{

    display:grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0,1fr)
        );

    gap:9px;

    margin:
        28px
        0
        32px;

}


.kyc-progress-bar{

    width:100%;

    height:6px;

    border-radius:999px;

    background:#dfe8e0;

}


.kyc-progress-item.active
.kyc-progress-bar{

    background:
        linear-gradient(
            90deg,
            var(--kyc-green),
            #3eb948
        );

}


.kyc-progress-label{

    display:flex;

    justify-content:space-between;

    gap:6px;

    margin-top:7px;

    color:#89918b;

    font-size:9px;

    font-weight:800;

    text-transform:uppercase;

}


.kyc-progress-item.active
.kyc-progress-label{

    color:var(--kyc-green);

}


/* ============================================================
   FORM
   ============================================================ */

.kyc-form{

    width:100%;

}


.kyc-form-grid{

    display:grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );

    gap:
        18px
        16px;

}


.kyc-field{

    min-width:0;

}


.kyc-field.full{

    grid-column:1 / -1;

}


.kyc-field label{

    display:block;

    margin:
        0
        0
        7px
        2px;

    color:#344238;

    font-size:13px;

    font-weight:800;

}


/* ============================================================
   INPUTS
   ============================================================ */

.kyc-field input,
.kyc-field select{

    width:100%;

    height:50px;

    min-width:0;

    padding:
        0
        15px;

    border:
        1px solid
        var(--kyc-border);

    border-radius:13px;

    outline:none;

    color:#263129;

    background:#fcfdfc;

    font-size:15px;

    -webkit-appearance:none;

    appearance:none;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease,
        transform .25s ease;

}


.kyc-field input:hover,
.kyc-field select:hover{

    border-color:#a9cbaa;

}


.kyc-field input:focus,
.kyc-field select:focus{

    border-color:var(--kyc-green);

    background:#ffffff;

    box-shadow:
        0 0 0 4px
        rgba(17,140,28,.10);

    transform:translateY(-1px);

}


/* ============================================================
   SELECT
   ============================================================ */

.kyc-field select{

    padding-right:38px;

    cursor:pointer;

    background-image:

        linear-gradient(
            45deg,
            transparent 50%,
            #68746b 50%
        ),

        linear-gradient(
            135deg,
            #68746b 50%,
            transparent 50%
        );

    background-position:
        calc(100% - 18px) 50%,
        calc(100% - 13px) 50%;

    background-size:
        5px 5px,
        5px 5px;

    background-repeat:no-repeat;

}


/* ============================================================
   SECTION TITLE
   ============================================================ */

.kyc-section-title{

    grid-column:1 / -1;

    display:flex;

    align-items:center;

    gap:9px;

    margin-top:10px;

    padding-bottom:8px;

    border-bottom:
        1px solid
        #edf1ed;

    color:#253229;

    font-size:14px;

    font-weight:900;

}


.kyc-section-icon{

    display:flex;

    align-items:center;

    justify-content:center;

    width:28px;

    height:28px;

    border-radius:8px;

    color:var(--kyc-green-dark);

    background:#edf8ed;

}


/* ============================================================
   FILE UPLOAD
   ============================================================ */

.kyc-upload{

    position:relative;

    width:100%;

    min-height:112px;

    border:
        1.5px dashed
        #b7d1b9;

    border-radius:14px;

    background:#f8fcf8;

    overflow:hidden;

    transition:
        border-color .25s ease,
        background .25s ease,
        transform .25s ease,
        box-shadow .25s ease;

}


.kyc-upload:hover{

    border-color:var(--kyc-green);

    background:#f2faf2;

    transform:translateY(-2px);

    box-shadow:
        0 10px 20px
        rgba(17,140,28,.08);

}


.kyc-upload input{

    position:absolute;

    inset:0;

    width:100%;

    height:100%;

    opacity:0;

    cursor:pointer;

}


.kyc-upload-content{

    min-height:112px;

    display:flex;

    align-items:center;

    gap:13px;

    padding:
        17px
        18px;

}


.kyc-upload-icon{

    display:flex;

    align-items:center;

    justify-content:center;

    width:44px;

    height:44px;

    flex:0 0 auto;

    border-radius:12px;

    color:var(--kyc-green-dark);

    background:#e9f7eb;

    font-size:20px;

}


.kyc-upload-text strong{

    display:block;

    color:#304036;

    font-size:12px;

}


.kyc-upload-text small{

    display:block;

    margin-top:4px;

    color:#7b867d;

    font-size:10px;

    line-height:1.45;

}


/* ============================================================
   TERMS
   ============================================================ */

.kyc-terms{

    display:flex;

    align-items:flex-start;

    gap:10px;

    margin-top:24px;

    color:#68746b;

    font-size:11.5px;

    line-height:1.55;

}


.kyc-terms input{

    width:18px;

    height:18px;

    flex:0 0 auto;

    margin-top:1px;

    accent-color:var(--kyc-green);

}


/* ============================================================
   SUBMIT BUTTON
   ============================================================ */

.kyc-submit{

    position:relative;

    width:100%;

    height:54px;

    margin-top:22px;

    overflow:hidden;

    border:0;

    border-radius:14px;

    cursor:pointer;

    color:#ffffff;

    background:
        linear-gradient(
            135deg,
            var(--kyc-green),
            var(--kyc-green-dark)
        );

    font-size:14px;

    font-weight:900;

    box-shadow:
        0 10px 24px
        rgba(17,140,28,.20);

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.kyc-submit::before{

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


.kyc-submit:hover{

    transform:translateY(-2px);

    box-shadow:
        0 16px 30px
        rgba(17,140,28,.28);

}


.kyc-submit:hover::before{

    left:140%;

}


/* ============================================================
   RIGHT SIDE
   ============================================================ */

.kyc-side{

    position:relative;

    min-width:0;

    min-height:100%;

    padding:
        46px
        38px;

    display:flex;

    flex-direction:column;

    justify-content:space-between;

    overflow:hidden;

    color:#ffffff;

    background:
        linear-gradient(
            145deg,
            #064d0e,
            #076b12 45%,
            #0d8618
        );

}


.kyc-side::before{

    content:"";

    position:absolute;

    width:440px;

    height:440px;

    right:-240px;

    top:-165px;

    border-radius:50%;

    border:
        68px solid
        rgba(255,255,255,.045);

}


.kyc-side::after{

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
   SIDE HEADER
   ============================================================ */

.kyc-side-top{

    position:relative;

    z-index:2;

}


.kyc-side-badge{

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


.kyc-side h2{

    margin:
        20px
        0
        0;

    max-width:430px;

    font-size:
        clamp(
            34px,
            3vw,
            44px
        );

    line-height:1.06;

    letter-spacing:-1px;

}


.kyc-side h2 span{

    color:var(--kyc-yellow);

}


.kyc-side-description{

    max-width:430px;

    margin-top:14px;

    color:
        rgba(255,255,255,.80);

    font-size:13px;

    line-height:1.7;

}


/* ============================================================
   SHIELD VISUAL
   ============================================================ */

.kyc-shield-area{

    position:relative;

    z-index:2;

    display:flex;

    align-items:center;

    justify-content:center;

    margin:
        35px
        0;

}


.kyc-shield-ring{

    position:relative;

    width:190px;

    height:190px;

    display:flex;

    align-items:center;

    justify-content:center;

    border:
        1px solid
        rgba(255,255,255,.15);

    border-radius:50%;

    background:
        rgba(255,255,255,.08);

    box-shadow:
        0 24px 48px
        rgba(0,0,0,.14);

    animation:
        kycShieldFloat
        4.5s
        ease-in-out
        infinite;

}


.kyc-shield-ring::before{

    content:"";

    position:absolute;

    inset:17px;

    border:
        1px dashed
        rgba(255,255,255,.20);

    border-radius:50%;

    animation:
        kycRingSpin
        14s
        linear
        infinite;

}


.kyc-shield{

    position:relative;

    z-index:2;

    font-size:78px;

}


@keyframes kycShieldFloat{

    50%{

        transform:translateY(-10px);

    }

}


@keyframes kycRingSpin{

    to{

        transform:rotate(360deg);

    }

}


/* ============================================================
   COMPLIANCE STEPS
   ============================================================ */

.kyc-checks{

    position:relative;

    z-index:2;

    display:grid;

    grid-template-columns:1fr;

    gap:10px;

}


.kyc-check{

    display:flex;

    align-items:center;

    gap:12px;

    padding:
        15px
        14px;

    border:
        1px solid
        rgba(255,255,255,.10);

    border-radius:13px;

    background:
        rgba(255,255,255,.08);

    transition:
        transform .25s ease,
        background .25s ease;

}


.kyc-check:hover{

    transform:translateX(5px);

    background:
        rgba(255,255,255,.13);

}


.kyc-check-icon{

    width:38px;

    height:38px;

    flex:0 0 auto;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:10px;

    color:#1a420f;

    background:var(--kyc-yellow);

    font-size:12px;

    font-weight:900;

}


.kyc-check-text strong{

    display:block;

    font-size:11px;

}


.kyc-check-text small{

    display:block;

    margin-top:3px;

    color:
        rgba(255,255,255,.65);

    font-size:9px;

    line-height:1.4;

}


/* ============================================================
   COMPLIANCE STATUS CARD
   ============================================================ */

.kyc-status{

    position:relative;

    z-index:2;

    margin-top:25px;

    padding:
        16px;

    border:
        1px solid
        rgba(255,255,255,.12);

    border-radius:14px;

    background:
        rgba(0,0,0,.10);

}


.kyc-status-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:12px;

    margin-bottom:12px;

}


.kyc-status-row:last-child{

    margin-bottom:0;

}


.kyc-status-label{

    font-size:10px;

    color:
        rgba(255,255,255,.70);

}


.kyc-status-value{

    font-size:10px;

    font-weight:900;

    color:#ffffff;

}


.kyc-status-value.pending{

    color:var(--kyc-yellow);

}


/* ============================================================
   TABLET
   ============================================================ */

@media(max-width:950px){

    .kyc-screen{

        padding:
            20px
            14px
            30px;

    }


    .kyc-layout{

        width:min(780px,96vw);

        grid-template-columns:1fr;

    }


    .kyc-form-panel{

        padding:
            32px
            34px
            42px;

    }


    .kyc-side{

        min-height:720px;

        padding:
            40px
            34px;

    }

}


/* ============================================================
   MOBILE
   ============================================================ */

@media(max-width:600px){

    body.kyc-page{

        background:#ffffff;

    }


    .kyc-money-layer{

        display:none;

    }


    .kyc-screen{

        display:block;

        padding:0;

    }


    .kyc-layout{

        width:100%;

        border-radius:0;

        box-shadow:none;

    }


    .kyc-form-panel{

        padding:
            max(
                22px,
                env(safe-area-inset-top)
            )
            17px
            35px;

    }


    .kyc-top{

        gap:8px;

    }


    .kyc-back{

        font-size:12px;

    }


    .kyc-badge{

        padding:
            7px
            8px;

        font-size:9px;

    }


    .kyc-brand img{

        width:58px;

        height:58px;

    }


    .kyc-brand strong{

        font-size:20px;

    }


    .kyc-heading{

        margin-top:22px;

    }


    .kyc-heading h1{

        font-size:30px;

    }


    .kyc-heading p{

        font-size:12px;

    }


    .kyc-progress{

        margin:
            23px
            0
            27px;

    }


    .kyc-progress-label{

        display:none;

    }


    .kyc-form-grid{

        grid-template-columns:1fr;

        gap:15px;

    }


    .kyc-field.full,
    .kyc-section-title{

        grid-column:auto;

    }


    .kyc-field label{

        font-size:12px;

    }


    .kyc-field input,
    .kyc-field select{

        height:50px;

        font-size:16px;

    }


    .kyc-upload{

        min-height:100px;

    }


    .kyc-upload-content{

        min-height:100px;

    }


    .kyc-terms{

        font-size:10.5px;

    }


    .kyc-submit{

        height:52px;

        font-size:13px;

    }


    .kyc-side{

        min-height:auto;

        padding:
            32px
            18px
            max(
                40px,
                env(safe-area-inset-bottom)
            );

    }


    .kyc-side h2{

        font-size:31px;

    }


    .kyc-side-description{

        font-size:12px;

    }


    .kyc-shield-ring{

        width:155px;

        height:155px;

    }


    .kyc-shield{

        font-size:62px;

    }

}


/* ============================================================
   SMALL MOBILE
   ============================================================ */

@media(max-width:390px){

    .kyc-form-panel{

        padding-left:14px;

        padding-right:14px;

    }


    .kyc-heading h1{

        font-size:27px;

    }


    .kyc-brand{

        gap:10px;

    }


    .kyc-brand img{

        width:52px;

        height:52px;

    }

}


/* ============================================================
   ACCESSIBILITY
   ============================================================ */

.kyc-page a:focus-visible,
.kyc-page button:focus-visible,
.kyc-page input:focus-visible,
.kyc-page select:focus-visible{

    outline:
        3px solid
        rgba(255,213,42,.90);

    outline-offset:2px;

}


@media(prefers-reduced-motion:reduce){

    .kyc-page *,
    .kyc-page *::before,
    .kyc-page *::after{

        animation-duration:.001ms !important;

        animation-iteration-count:1 !important;

        transition-duration:.001ms !important;

    }

}

</style>

</head>


<body class="kyc-page">


<!-- =========================================================
     MONEY BACKGROUND
     ========================================================= -->

<div class="kyc-money-layer">

    <div class="kyc-money">
        ₦
    </div>

    <div class="kyc-money gold">
        $
    </div>

    <div class="kyc-money red">
        £
    </div>

    <div class="kyc-money gold">
        €
    </div>

    <div class="kyc-money">
        ₵
    </div>

    <div class="kyc-money red">
        K
    </div>

</div>



<div class="kyc-screen">


<main class="kyc-layout">


<!-- =========================================================
     LEFT FORM
     ========================================================= -->

<section class="kyc-form-panel">


    <div class="kyc-top">

        <a
            class="kyc-back"
            href="otp.php"
        >
            ← Verification
        </a>


        <div class="kyc-badge">

            <span class="kyc-badge-dot"></span>

            KYC Step 3 of 4

        </div>

    </div>



    <!-- BRAND -->

    <div class="kyc-brand">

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

    <div class="kyc-heading">

        <h1>
            Identity &
            <span>
                compliance.
            </span>
        </h1>


        <p>
            Complete your identity profile so Cash4Africa
            can perform appropriate verification, fraud
            prevention and compliance checks before wallet
            activation.
        </p>

    </div>



    <!-- PROGRESS -->

    <div class="kyc-progress">


        <div class="kyc-progress-item active">

            <div class="kyc-progress-bar"></div>

            <div class="kyc-progress-label">

                <span>Account</span>

                <span>01</span>

            </div>

        </div>


        <div class="kyc-progress-item active">

            <div class="kyc-progress-bar"></div>

            <div class="kyc-progress-label">

                <span>Verify</span>

                <span>02</span>

            </div>

        </div>


        <div class="kyc-progress-item active">

            <div class="kyc-progress-bar"></div>

            <div class="kyc-progress-label">

                <span>KYC</span>

                <span>03</span>

            </div>

        </div>


        <div class="kyc-progress-item">

            <div class="kyc-progress-bar"></div>

            <div class="kyc-progress-label">

                <span>Wallet</span>

                <span>04</span>

            </div>

        </div>


    </div>



    <!-- =====================================================
         KYC FORM
         ===================================================== -->


@php $isZm = $customer && $customer->country_code === 'ZM'; @endphp

@if(config('app.debug') && $isZm)
{{-- ===== DEMO PANEL (dev/debug mode only) ===== --}}
<div style="background:#fffbea;border:2px dashed #e6b800;border-radius:14px;padding:18px 22px;margin-bottom:22px;">
    <strong style="color:#7a5c00;font-size:14px;">🧪 Demo KYC Scenarios (dev mode)</strong>
    <p style="color:#7a5c00;font-size:13px;margin:8px 0 14px;">Click to prefill the form with a test scenario:</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <button type="button"
            onclick="prefillKycScenario('wrong')"
            style="background:#d50b0b;color:#fff;border:none;border-radius:10px;padding:10px 18px;font-weight:700;cursor:pointer;font-size:13px;">
            ✗ Wrong Name (KYC Fail)
        </button>
        <button type="button"
            onclick="prefillKycScenario('correct')"
            style="background:#118c1c;color:#fff;border:none;border-radius:10px;padding:10px 18px;font-weight:700;cursor:pointer;font-size:13px;">
            ✓ Correct Name (KYC Pass)
        </button>
    </div>
    <p style="color:#7a5c00;font-size:11px;margin:10px 0 0;">
        <em>Correct scenario name will be confirmed after first test call to Kazang test server.</em>
    </p>
</div>
@endif

@if($isZm && isset($kazangError) && $kazangError)
<div style="background:#fff0f0;border:1px solid #f5c2c7;border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#842029">
    ⚠ Identity verification service is temporarily unavailable. Please try again shortly.
</div>
@endif

  @if($errors->any())<div style="background:#fff0f0;border:1px solid #f5c2c7;border-radius:12px;padding:14px 18px;margin:16px 0;color:#842029">@foreach($errors->all() as $e)<p style="margin:4px 0">⚠ {{ $e }}</p>@endforeach</div>@endif
<form
    action="/kyc/process"
    method="post"
    class="kyc-form"
    id="kycForm"
    enctype="multipart/form-data"
>
@csrf


        <div class="kyc-form-grid">



@if($isZm)

            <!-- NFS IDENTITY VERIFICATION (Zambia) -->

            <div class="kyc-section-title" style="grid-column:1/-1;">
                <span class="kyc-section-icon">🏦</span>
                Identity verification via NFS
            </div>

            <div class="kyc-field" style="grid-column:1/-1;">
                <label for="nfsInstitution">
                    Your bank or mobile money provider
                </label>
                <select
                    id="nfsInstitution"
                    name="nfs_institution"
                    class="kyc-select"
                    required
                    onchange="updateNfsRefLabel(this)"
                >
                    <option value="" disabled selected>Select institution…</option>
                    @foreach($institutions as $inst)
                    <option
                        value="{{ $inst['product_id'] }}"
                        data-category="{{ $inst['product_category'] ?? '' }}"
                        {{ old('nfs_institution') == $inst['product_id'] ? 'selected' : '' }}
                    >{{ $inst['product_description'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="kyc-field" style="grid-column:1/-1;">
                <label for="nfsReference" id="nfsRefLabel">
                    Account / mobile number
                </label>
                <input
                    type="text"
                    id="nfsReference"
                    name="nfs_reference"
                    class="kyc-input"
                    placeholder="Enter account or mobile number…"
                    value="{{ old('nfs_reference') }}"
                    maxlength="30"
                    required
                >
                <span id="nfsRefHint" style="font-size:12px;color:#6d786f;margin-top:4px;display:block;">
                    For mobile money: enter number starting with 0, without country code (e.g. 0971234567)
                </span>
            </div>

@endif

            <!-- PERSONAL DETAILS -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    👤
                </span>

                Personal information

            </div>







            <div class="kyc-field">

                <label for="dob">
                    Date of birth
                </label>

                <input
                    id="dob"
                    name="date_of_birth"
                    type="date"
                    value="{{ old('date_of_birth') }}"
                    required
                >

            </div>











            <!-- IDENTITY -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    🪪
                </span>

                Identity information

            </div>



            <div class="kyc-field">

                <label for="idType">
                    Identification type
                </label>

                <select
                    id="idType"
                    name="id_type"
                    required
                >

                    <option value="" disabled {{ old('id_type') ? '' : 'selected' }}>Select ID type…</option>
                    <option {{ old('id_type')=='National ID / NIN'?'selected':'' }}>National ID / NIN</option>
                    <option {{ old('id_type')=='Passport'?'selected':'' }}>Passport</option>
                    <option {{ old('id_type')=='Ghana Card'?'selected':'' }}>Ghana Card</option>
                    <option {{ old('id_type')=='NRC'?'selected':'' }}>NRC</option>
                    <option {{ old('id_type')=="Driver's Licence"?'selected':'' }}>Driver's Licence</option>

                </select>

            </div>



            <div class="kyc-field">

                <label for="idNumber">
                    ID number
                </label>

                <input
                    id="idNumber"
                    name="id_number"
                    type="text"
                    value="{{ old('id_number') }}"
                    required
                >

            </div>



            <!-- FINANCIAL PROFILE -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    💼
                </span>

                Financial profile

            </div>



            <div class="kyc-field">

                <label for="occupation">
                    Occupation / business activity
                </label>

                <input
                    id="occupation"
                    name="occupation"
                    type="text"
                    value="{{ old('occupation') }}"
                >

            </div>



            <div class="kyc-field">

                <label for="taxReference">
                    Tax / national reference
                </label>

                <input
                    id="taxReference"
                    name="tax_reference"
                    type="text"
                    value="{{ old('tax_reference') }}"
                >

            </div>



            <div class="kyc-field">

                <label for="sourceFunds">
                    Source of funds
                </label>

                <select
                    id="sourceFunds"
                    name="source_of_funds"
                    required
                >
                    <option value="" disabled {{ old('source_of_funds') ? '' : 'selected' }}>Select source of funds…</option>
                    <option {{ old('source_of_funds')=='Employment / salary'?'selected':'' }}>Employment / salary</option>
                    <option {{ old('source_of_funds')=='Business income'?'selected':'' }}>Business income</option>

                    <option>
                        Investments
                    </option>

                    <option>
                        Family support
                    </option>

                    <option>
                        Other
                    </option>

                </select>

            </div>



            <div class="kyc-field">

                <label for="walletPurpose">
                    Purpose of wallet
                </label>

                <select
                    id="walletPurpose"
                    name="wallet_purpose"
                    required
                >
                    <option value="" disabled {{ old('wallet_purpose') ? '' : 'selected' }}>Select purpose…</option>
                    <option {{ old('wallet_purpose')=='Transfers & payments'?'selected':'' }}>Transfers & payments</option>

                    <option>
                        Online shopping
                    </option>

                    <option>
                        Business collections
                    </option>

                    <option>
                        Cross-border remittance
                    </option>

                </select>

            </div>



            <!-- DOCUMENTS -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    📄
                </span>

                Verification documents

            </div>



            <div class="kyc-field">

                <label>
                    National ID document
                </label>

                <div class="kyc-upload">

                    <input
                        type="file"
                        name="government_id"
                        required
                        accept=".jpg,.jpeg,.png,.pdf"
                    >

                    <div class="kyc-upload-content">

                        <div class="kyc-upload-icon">
                            🪪
                        </div>

                        <div class="kyc-upload-text">

                            <strong>
                                Upload National ID
                            </strong>

                            <small>
                                JPG, PNG or PDF.
                                Clear and readable document.
                            </small>

                        </div>

                    </div>

                </div>

            </div>



            <div class="kyc-field">

                <label>
                    Proof of address
                </label>

                <div class="kyc-upload">

                    <input
                        type="file"
                        name="proof_address"
                        required
                        accept=".jpg,.jpeg,.png,.pdf"
                    >

                    <div class="kyc-upload-content">

                        <div class="kyc-upload-icon">
                            🏠
                        </div>

                        <div class="kyc-upload-text">

                            <strong>
                                Upload proof of address
                            </strong>

                            <small>
                                Utility bill, bank statement
                                or accepted document.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

           <!-- =========================================================
     LIVE SELFIE / CAMERA CAPTURE
     ========================================================= -->

<div class="kyc-field full">

    <label>
        Selfie / liveness capture
    </label>

    <div class="kyc-live-selfie">

        <!-- CAMERA PREVIEW -->
        <div
            id="selfieCameraBox"
            style="
                width:100%;
                max-width:520px;
                margin:0 auto;
                background:#f8fcf8;
                border:1.5px dashed #b7d1b9;
                border-radius:18px;
                padding:18px;
                text-align:center;
            "
        >

            <!-- START CAMERA AREA -->
            <div id="cameraStartArea">

                <div
                    style="
                        width:70px;
                        height:70px;
                        margin:5px auto 14px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        border-radius:50%;
                        background:#e9f7eb;
                        font-size:30px;
                    "
                >
                    📷
                </div>

                <strong
                    style="
                        display:block;
                        color:#304036;
                        font-size:15px;
                        margin-bottom:6px;
                    "
                >
                    Take a live selfie
                </strong>

                <small
                    style="
                        display:block;
                        color:#7b867d;
                        line-height:1.5;
                        margin-bottom:15px;
                    "
                >
                    Position your face clearly in the camera.
                    Make sure there is sufficient lighting.
                </small>

                <button
                    type="button"
                    id="openCameraBtn"
                    onclick="openSelfieCamera()"
                    style="
                        border:0;
                        border-radius:12px;
                        padding:13px 22px;
                        background:#118c1c;
                        color:#ffffff;
                        font-weight:800;
                        cursor:pointer;
                    "
                >
                    📷 Open Camera
                </button>

            </div>


            <!-- LIVE CAMERA -->
            <div
                id="liveCameraArea"
                style="display:none;"
            >

                <div
                    style="
                        position:relative;
                        width:100%;
                        max-width:380px;
                        margin:0 auto 15px;
                        overflow:hidden;
                        border-radius:18px;
                        background:#111;
                    "
                >

                    <video
                        id="selfieVideo"
                        autoplay
                        playsinline
                        muted
                        style="
                            display:block;
                            width:100%;
                            aspect-ratio:3/4;
                            object-fit:cover;
                            transform:scaleX(-1);
                        "
                    ></video>

                    <!-- FACE GUIDE -->
                    <div
                        style="
                            position:absolute;
                            top:50%;
                            left:50%;
                            width:65%;
                            height:72%;
                            transform:translate(-50%,-50%);
                            border:3px solid rgba(255,255,255,.85);
                            border-radius:50%;
                            pointer-events:none;
                            box-shadow:
                                0 0 0 999px rgba(0,0,0,.12);
                        "
                    ></div>

                </div>

                <p
                    style="
                        color:#68746b;
                        font-size:12px;
                        margin:8px 0 15px;
                    "
                >
                    Keep your face inside the guide and look directly
                    at the camera.
                </p>

                <button
                    type="button"
                    onclick="captureSelfie()"
                    style="
                        border:0;
                        border-radius:12px;
                        padding:13px 22px;
                        background:#118c1c;
                        color:#ffffff;
                        font-weight:800;
                        cursor:pointer;
                        margin-right:7px;
                    "
                >
                    📸 Capture Selfie
                </button>

                <button
                    type="button"
                    onclick="closeSelfieCamera()"
                    style="
                        border:1px solid #d8e3d9;
                        border-radius:12px;
                        padding:12px 18px;
                        background:#ffffff;
                        color:#344238;
                        font-weight:700;
                        cursor:pointer;
                    "
                >
                    Cancel
                </button>

            </div>


            <!-- CAPTURED SELFIE -->
            <div
                id="capturedSelfieArea"
                style="display:none;"
            >

                <strong
                    style="
                        display:block;
                        color:#118c1c;
                        margin-bottom:12px;
                    "
                >
                    ✓ Selfie captured successfully
                </strong>

                <img
                    id="selfiePreview"
                    alt="Captured selfie"
                    style="
                        display:block;
                        width:100%;
                        max-width:320px;
                        aspect-ratio:3/4;
                        object-fit:cover;
                        margin:0 auto 15px;
                        border-radius:18px;
                        border:3px solid #118c1c;
                    "
                >

                <button
                    type="button"
                    onclick="retakeSelfie()"
                    style="
                        border:1px solid #118c1c;
                        border-radius:12px;
                        padding:12px 20px;
                        background:#ffffff;
                        color:#118c1c;
                        font-weight:800;
                        cursor:pointer;
                    "
                >
                    ↻ Retake Selfie
                </button>

            </div>

        </div>


        <!-- HIDDEN CANVAS -->
        <canvas
            id="selfieCanvas"
            style="display:none;"
        ></canvas>


        <!--
            Captured selfie will be stored here as Base64.
            Your PHP backend can read:
            $_POST['selfie_data']
        -->
        <input
            type="hidden"
            name="selfie_data"
            id="selfieData"
            required
        >

    </div>

</div>


<script>

let selfieStream = null;


/* ============================================================
   OPEN FRONT CAMERA
   ============================================================ */

async function openSelfieCamera() {

    const startArea =
        document.getElementById("cameraStartArea");

    const cameraArea =
        document.getElementById("liveCameraArea");

    const capturedArea =
        document.getElementById("capturedSelfieArea");

    const video =
        document.getElementById("selfieVideo");


    if (!navigator.mediaDevices ||
        !navigator.mediaDevices.getUserMedia) {

        alert(
            "Your browser does not support live camera capture. " +
            "Please use a modern browser such as Chrome, Edge, Firefox or Safari."
        );

        return;
    }


    try {

        selfieStream =
            await navigator.mediaDevices.getUserMedia({

                video: {

                    facingMode: "user",

                    width: {
                        ideal: 1280
                    },

                    height: {
                        ideal: 1280
                    }

                },

                audio: false

            });


        video.srcObject = selfieStream;


        startArea.style.display = "none";

        capturedArea.style.display = "none";

        cameraArea.style.display = "block";


        await video.play();


    } catch (error) {

        console.error(
            "Camera error:",
            error
        );


        let message =
            "Unable to access your camera.";


        if (error.name === "NotAllowedError") {

            message =
                "Camera permission was denied. " +
                "Please allow camera access in your browser and try again.";

        }

        else if (error.name === "NotFoundError") {

            message =
                "No camera was detected on this device.";

        }

        else if (error.name === "NotReadableError") {

            message =
                "Your camera is currently being used by another application.";

        }


        alert(message);

    }

}


/* ============================================================
   CAPTURE SELFIE
   ============================================================ */

function captureSelfie() {

    const video =
        document.getElementById("selfieVideo");

    const canvas =
        document.getElementById("selfieCanvas");

    const preview =
        document.getElementById("selfiePreview");

    const selfieData =
        document.getElementById("selfieData");

    const cameraArea =
        document.getElementById("liveCameraArea");

    const capturedArea =
        document.getElementById("capturedSelfieArea");


    if (!video.videoWidth ||
        !video.videoHeight) {

        alert(
            "Camera is not ready. Please wait a moment and try again."
        );

        return;

    }


    canvas.width =
        video.videoWidth;

    canvas.height =
        video.videoHeight;


    const context =
        canvas.getContext("2d");


    /*
     * Mirror the captured image so it matches
     * what the user sees in the preview.
     */

    context.save();

    context.translate(
        canvas.width,
        0
    );

    context.scale(
        -1,
        1
    );

    context.drawImage(
        video,
        0,
        0,
        canvas.width,
        canvas.height
    );

    context.restore();


    /*
     * Convert captured image to JPEG.
     */

    const imageData =
        canvas.toDataURL(
            "image/jpeg",
            0.90
        );


    preview.src =
        imageData;


    selfieData.value =
        imageData;


    stopSelfieStream();


    cameraArea.style.display =
        "none";

    capturedArea.style.display =
        "block";

}


/* ============================================================
   RETAKE SELFIE
   ============================================================ */

function retakeSelfie() {

    document.getElementById(
        "selfieData"
    ).value = "";


    document.getElementById(
        "selfiePreview"
    ).src = "";


    document.getElementById(
        "capturedSelfieArea"
    ).style.display = "none";


    document.getElementById(
        "cameraStartArea"
    ).style.display = "block";

}


/* ============================================================
   CLOSE CAMERA
   ============================================================ */

function closeSelfieCamera() {

    stopSelfieStream();


    document.getElementById(
        "liveCameraArea"
    ).style.display = "none";


    document.getElementById(
        "cameraStartArea"
    ).style.display = "block";

}


/* ============================================================
   STOP CAMERA
   ============================================================ */

function stopSelfieStream() {

    if (selfieStream) {

        selfieStream
            .getTracks()
            .forEach(function(track) {

                track.stop();

            });


        selfieStream = null;

    }

}


/* ============================================================
   STOP CAMERA IF USER LEAVES PAGE
   ============================================================ */

window.addEventListener(
    "beforeunload",
    stopSelfieStream
);

</script>
            <!-- SCREENING -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    🛡
                </span>

                Compliance screening

            </div>
            <div class="kyc-field full">

                <label for="pep">
                    PEP / sanctions declaration
                </label>

                <select
                    id="pep"
                    name="pep_declaration"
                    required
                >

                    <option selected>
                        No known PEP or sanctions relationship
                    </option>

                    <option>
                        Requires enhanced review
                    </option>

                </select>

            </div>


        </div>



        <!-- CONSENT -->

        <label class="kyc-terms">

            <input
                type="checkbox"
                name="consent"
                checked
                required
            >

            <span>
                I confirm that the information provided is accurate
                and consent to verification against approved identity,
                sanctions, fraud-prevention and compliance services.
            </span>

        </label>



        <!-- SUBMIT -->

     <button
    type="submit"
    class="kyc-submit"
    id="kycSubmit"
    
>
    Submit for review & activate demo wallet →
</button>


    </form>


</section>



<!-- =========================================================
     RIGHT PANEL
     ========================================================= -->

<section class="kyc-side">


    <div class="kyc-side-top">

        <div class="kyc-side-badge">
            🛡 Identity & compliance protection
        </div>


        <h2>
            Risk-based
            <span>
                onboarding.
            </span>
        </h2>


        <p class="kyc-side-description">
            Cash4Africa's onboarding workflow is designed
            to support identity verification, document checks,
            selfie/liveness validation, address verification,
            sanctions and PEP screening, risk assessment
            and enhanced review when required.
        </p>

    </div>



    <!-- SHIELD -->

    <div class="kyc-shield-area">

        <div class="kyc-shield-ring">

            <div class="kyc-shield">
                🛡️
            </div>

        </div>

    </div>



    <!-- COMPLIANCE CHECKS -->

    <div class="kyc-checks">


        <div class="kyc-check">

            <div class="kyc-check-icon">
                ID
            </div>

            <div class="kyc-check-text">

                <strong>
                    Identity verification
                </strong>

                <small>
                    Personal data and document validation.
                </small>

            </div>

        </div>



        <div class="kyc-check">

            <div class="kyc-check-icon">
                DOC
            </div>

            <div class="kyc-check-text">

                <strong>
                    Document authenticity
                </strong>

                <small>
                    Government ID and supporting documents.
                </small>

            </div>

        </div>



        <div class="kyc-check">

            <div class="kyc-check-icon">
                FACE
            </div>

            <div class="kyc-check-text">

                <strong>
                    Selfie / liveness
                </strong>

                <small>
                    Identity matching and liveness controls.
                </small>

            </div>

        </div>



        <div class="kyc-check">

            <div class="kyc-check-icon">
                PEP
            </div>

            <div class="kyc-check-text">

                <strong>
                    Sanctions & PEP screening
                </strong>

                <small>
                    Risk-based compliance screening.
                </small>

            </div>

        </div>



        <div class="kyc-check">

            <div class="kyc-check-icon">
                RISK
            </div>

            <div class="kyc-check-text">

                <strong>
                    Risk assessment
                </strong>

                <small>
                    Account tier, limits and enhanced review.
                </small>

            </div>

        </div>



        <div class="kyc-check">

            <div class="kyc-check-icon">
                ✓
            </div>

            <div class="kyc-check-text">

                <strong>
                    Wallet activation
                </strong>

                <small>
                    Wallet becomes available after approval.
                </small>

            </div>

        </div>


    </div>



    <!-- STATUS -->

    <div class="kyc-status">

        <div class="kyc-status-row">

            <span class="kyc-status-label">
                Account registration
            </span>

            <span class="kyc-status-value">
                Completed
            </span>

        </div>


        <div class="kyc-status-row">

            <span class="kyc-status-label">
                Contact verification
            </span>

            <span class="kyc-status-value">
                Completed
            </span>

        </div>


        <div class="kyc-status-row">

            <span class="kyc-status-label">
                KYC review
            </span>

            <span class="kyc-status-value pending">
                In progress
            </span>

        </div>


        <div class="kyc-status-row">

            <span class="kyc-status-label">
                Wallet activation
            </span>

            <span class="kyc-status-value pending">
                Pending
            </span>

        </div>

    </div>


</section>


</main>


</div>



<script>

/* ============================================================
   FILE UPLOAD DISPLAY
   ============================================================ */

document.querySelectorAll(
    ".kyc-upload input[type='file']"
).forEach(
    function(input){

        input.addEventListener(
            "change",
            function(){

                const upload =
                    this.closest(
                        ".kyc-upload"
                    );


                const title =
                    upload.querySelector(
                        ".kyc-upload-text strong"
                    );


                if(
                    this.files &&
                    this.files.length
                ){

                    title.textContent =
                        this.files[0].name;

                    upload.style.borderColor =
                        "#118c1c";

                    upload.style.background =
                        "#eef8ef";

                }

            }
        );

    }
);



/* ============================================================
   FORM SUBMIT TRANSITION
   ============================================================ */

const kycForm =
    document.getElementById(
        "kycForm"
    );


const kycSubmit =
    document.getElementById(
        "kycSubmit"
    );


if(
    kycForm &&
    kycSubmit
){

    kycForm.addEventListener(
        "submit",
        function(){

            kycSubmit.textContent =
                "Submitting for review...";

            kycSubmit.style.opacity =
                ".8";

            kycSubmit.style.pointerEvents =
                "none";

        }
    );

}


/* ============================================================
   KYC DEMO PANEL PREFILL
   ============================================================ */
function prefillKycScenario(scenario) {
    // Institution and reference — using Kazang test product ID 1648 (NFS Sim Deposit)
    var instSel = document.getElementById('nfsInstitution');
    var refInput = document.getElementById('nfsReference');
    if (instSel) {
        // Try to select option with value 1648; fall back to first option
        var opt = instSel.querySelector('option[value="1648"]') || instSel.options[1];
        if (opt) { instSel.value = opt.value; updateNfsRefLabel(instSel); }
    }
    if (refInput) refInput.value = '0971234567';
    if (scenario === 'wrong') {
        // Name that will NOT match what NFS returns
        document.getElementById('kycSubmit') && console.log('Wrong scenario loaded — name mismatch will be tested');
    } else {
        // Correct name — to be updated after first test call to Kazang
        console.log('Correct scenario loaded — update name after test call result');
    }
    alert('Form prefilled with ' + (scenario === 'wrong' ? '✗ Wrong' : '✓ Correct') + ' KYC scenario.\nNote: correct account holder name confirmed after Kazang test call.');
}

function updateNfsRefLabel(sel) {
    var opt = sel.options[sel.selectedIndex];
    var cat = opt ? (opt.getAttribute('data-category') || '') : '';
    var label = document.getElementById('nfsRefLabel');
    var hint  = document.getElementById('nfsRefHint');
    if (!label) return;
    if (cat.toLowerCase().includes('mobile')) {
        label.textContent = 'Mobile number';
        if (hint) hint.style.display = 'block';
    } else {
        label.textContent = 'Account number';
        if (hint) hint.style.display = 'none';
    }
}
</script>


</body>

</html>