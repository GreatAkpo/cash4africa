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
            href="/otp"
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
    <p style="color:#7a5c00;font-size:12px;margin:6px 0 4px;">
        NFS Simulator test persona: <strong>Daisy Nosiku Mombotwa</strong> &mdash; 248B Kambule Street, Mongu
    </p>
    <p style="color:#7a5c00;font-size:12px;margin:0 0 12px;">
        <em>Correct pass requires account registered as that name. Wrong pass uses any other name.</em>
    </p>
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
                    @php
                    $instLabels = [
                        'Airtel Deposit'          => 'Airtel Money',
                        'MTN Deposit'             => 'MTN Money',
                        'Zamtel Kwacha Deposit'   => 'Zamtel Kwacha',
                        'Zoona Deposit'           => 'Zoona',
                        'NFS Sim Deposit'         => 'NFS Simulator',
                        'Airtel Zambia NFS'       => 'Airtel Money',
                        'MTN Money'               => 'MTN Money',
                        'ABSA Bank Zambia'        => 'ABSA Bank',
                        'FNB Zambia'              => 'FNB Zambia',
                        'Standard Chartered Zambia' => 'Standard Chartered',
                        'Bevura'                  => 'Bevura',
                    ];
                    @endphp
                    @foreach($institutions as $inst)
                    @php
                        $raw   = $inst['product_description'];
                        $label = $instLabels[$raw] ?? $instLabels[$inst['product_provider'] ?? ''] ?? $raw;
                    @endphp
                    <option
                        value="{{ $inst['product_id'] }}"
                        data-category="{{ $inst['product_category'] ?? '' }}"
                        {{ old('nfs_institution') == $inst['product_id'] ? 'selected' : '' }}
                    >{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="kyc-field" style="grid-column:1/-1;">
                <label for="nfsReference" id="nfsRefLabel">
                    Mobile Number/Account Number
                </label>
                <input
                    type="text"
                    id="nfsReference"
                    name="nfs_reference"
                    class="kyc-input"
                    placeholder="Enter mobile or account number…"
                    value="{{ old('nfs_reference') }}"
                    maxlength="30"
                    required
                >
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
                    onchange="updateGovIdLabel(this)"
                >

                    <option value="" disabled {{ old('id_type') ? '' : 'selected' }}>Select ID type…</option>
                    @foreach($idTypes as $idType)
                    <option value="{{ $idType->name }}" {{ old('id_type')==$idType->name?'selected':'' }}>{{ $idType->name }}</option>
                    @endforeach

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






            <!-- DOCUMENTS -->

            <div class="kyc-section-title">

                <span class="kyc-section-icon">
                    📄
                </span>

                Verification documents

            </div>



            <div class="kyc-field">

                <label id="govIdFieldLabel">
                    National ID document
                </label>

                <div class="kyc-upload">

                    <input
                        type="file"
                        name="government_id"
                        id="govIdInput"
                        required
                        accept=".jpg,.jpeg,.png"
                        onchange="checkFileSize(this)"
                    >

                    <div class="kyc-upload-content">

                        <div class="kyc-upload-icon">
                            🪪
                        </div>

                        <div class="kyc-upload-text">

                            <strong id="govIdUploadLabel">
                                Upload National ID
                            </strong>

                            <small>
                                JPG or PNG only &mdash; max 5 MB. Clear and readable image.
                            </small>

                        </div>

                    </div>

                </div>

                <p id="govIdNotice" role="status" hidden style="margin:10px 0 0;padding:12px 14px;border:1.5px solid;border-radius:12px;font-size:14px;font-weight:700"></p>

            </div>



            <div class="kyc-field">

                <label>
                    Proof of address
                </label>

                <div class="kyc-upload">

                    <input
                        type="file"
                        name="proof_address"
                        id="proofAddrInput"
                        required
                        accept=".jpg,.jpeg,.png,.pdf"
                        onchange="checkFileSize(this)"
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
                                Utility bill, bank statement or accepted document &mdash; max 5 MB.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

           <!-- =========================================================
     LIVE SELFIE / LIVENESS DETECTION
     ========================================================= -->
           <div class="kyc-field full" id="selfieField">
               <label class="kyc-label">
                   Live Selfie
                   <span class="kyc-required">*</span>
               </label>

               <!-- ── Idle state ─────────────────────────────────── -->
               <div id="selfieIdle" class="kyc-upload-area selfie-state" style="text-align:center;padding:32px 20px;">
                   <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin:0 auto 12px;display:block;">
                       <circle cx="28" cy="28" r="27" stroke="#D1D5DB" stroke-width="2" fill="#F9FAFB"/>
                       <path d="M22 24a6 6 0 1 1 12 0 6 6 0 0 1-12 0zM14 42c0-6.627 6.268-12 14-12s14 5.373 14 12" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round"/>
                   </svg>
                   <p style="font-weight:600;color:#374151;margin-bottom:4px;">Live Selfie Required</p>
                   <p style="font-size:0.82rem;color:#6B7280;margin-bottom:16px;max-width:300px;margin-left:auto;margin-right:auto;">
                       We will ask you to perform a quick action to confirm you are live and present.
                   </p>
                   <button type="button" class="btn-kyc-action" onclick="openSelfieCamera()">
                       <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px;vertical-align:middle;">
                           <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>
                       </svg>
                       Start Camera
                   </button>
               </div>

               <!-- ── Loading state ──────────────────────────────── -->
               <div id="selfieLoading" class="selfie-state" style="display:none;text-align:center;padding:40px 20px;">
                   <div style="width:40px;height:40px;border:3px solid #E5E7EB;border-top-color:#3B82F6;border-radius:50%;animation:spin 0.8s linear infinite;margin:0 auto 12px;"></div>
                   <p style="color:#6B7280;font-size:0.88rem;">Loading liveness system&hellip;</p>
               </div>

               <!-- ── Active state (camera + challenge) ──────────── -->
               <div id="selfieActive" class="selfie-state" style="display:none;">
                   <div style="position:relative;display:inline-block;width:100%;max-width:420px;border-radius:12px;overflow:hidden;background:#000;">

                       <video id="selfieVideo" autoplay playsinline muted
                              style="width:100%;display:block;transform:scaleX(-1);border-radius:12px;"></video>

                       <!-- Face guide oval -->
                       <div style="position:absolute;inset:0;pointer-events:none;display:flex;align-items:center;justify-content:center;">
                           <div id="faceOval" style="width:55%;padding-top:70%;border:2.5px solid rgba(255,255,255,0.55);border-radius:50%;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);transition:border-color 0.25s ease;"></div>
                       </div>

                       <!-- Challenge overlay at bottom -->
                       <div style="position:absolute;bottom:0;left:0;right:0;padding:10px 12px;background:linear-gradient(0deg,rgba(0,0,0,0.65) 0%,transparent 100%);border-bottom-left-radius:12px;border-bottom-right-radius:12px;">
                           <!-- waiting for face -->
                           <div id="challengeWaiting" style="display:flex;align-items:center;gap:8px;color:#fff;font-size:0.85rem;">
                               <span style="font-size:1.1rem;">&#128100;</span>
                               <span id="alignText">Position your face inside the oval</span>
                           </div>
                           <!-- active challenge pill -->
                           <div id="challengePill" style="display:none;align-items:center;gap:10px;">
                               <div style="width:9px;height:9px;border-radius:50%;background:#22C55E;flex-shrink:0;animation:selfie-pulse 1s ease-in-out infinite;"></div>
                               <span id="challengeText" style="color:#fff;font-size:0.9rem;font-weight:500;"></span>
                           </div>
                           <!-- capturing -->
                           <div id="challengeCapturing" style="display:none;align-items:center;gap:8px;color:#22C55E;font-weight:600;font-size:0.9rem;">
                               <span>&#10003;</span> Verifying&hellip;
                           </div>
                       </div>
                   </div>

                   <div style="text-align:center;margin-top:10px;">
                       <button type="button" class="btn-kyc-secondary" onclick="closeSelfieCamera()">Cancel</button>
                   </div>
               </div>

               <!-- ── Done state ─────────────────────────────────── -->
               <div id="selfieDone" class="selfie-state" style="display:none;text-align:center;padding:20px;">
                   <div style="display:inline-block;position:relative;border-radius:10px;overflow:hidden;width:160px;height:160px;border:3px solid #22C55E;">
                       <img id="selfiePreview" src="" alt="Captured selfie"
                            style="width:100%;height:100%;object-fit:cover;display:block;transform:scaleX(-1);">
                       <div style="position:absolute;top:6px;right:6px;width:24px;height:24px;background:#22C55E;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                       </div>
                   </div>
                   <p style="margin:10px 0 4px;font-weight:600;color:#166534;">&#10003;&nbsp; Liveness verified</p>
                   <button type="button" class="btn-kyc-secondary" onclick="retakeSelfie()">&#8635; Retake</button>
               </div>

               <!-- Hidden canvas + inputs -->
               <canvas id="selfieCanvas"  style="display:none;"></canvas>
               <input  type="hidden" name="selfie_data"   id="selfieData"  required>
               <input  type="hidden" name="selfie_data_2" id="selfieData2">
               <input  type="hidden" name="selfie_data_3" id="selfieData3">
           </div>
           <!-- END LIVE SELFIE -->

           <style>
               @keyframes spin { to { transform: rotate(360deg); } }
               @keyframes selfie-pulse {
                   0%,100% { opacity:1; transform:scale(1); }
                   50%      { opacity:.5; transform:scale(1.4); }
               }
               .selfie-state { width:100%; }
               .btn-kyc-action {
                   display:inline-flex;align-items:center;justify-content:center;
                   background:#3B82F6;color:#fff;border:none;border-radius:8px;
                   padding:9px 20px;font-size:0.88rem;font-weight:600;cursor:pointer;
                   transition:background .15s;
               }
               .btn-kyc-action:hover { background:#2563EB; }
               .btn-kyc-secondary {
                   background:transparent;border:1.5px solid #D1D5DB;color:#374151;
                   border-radius:7px;padding:6px 16px;font-size:0.82rem;cursor:pointer;
                   transition:border-color .15s;
               }
               .btn-kyc-secondary:hover { border-color:#9CA3AF; }
           </style>

           <script>
           // ============================================================
           // LIVENESS DETECTION  —  MediaPipe FaceMesh
           // ============================================================

           let selfieStream  = null;
           let faceMeshInst  = null;
           let livenessFAF   = null;

           // State machine: idle | loading | waiting (aligning) | challenge | capturing | done
           let lState    = 'idle';

           // Frontal alignment: photo is taken after STABLE_NEEDED consecutive aligned frames
           const STABLE_NEEDED = 12;
           let stableFrames = 0;
           let lastNose     = null;
           let frontalFrame = null;
           let challenge = null;   // 'blink' | 'turn_left' | 'turn_right'

           // Blink detection
           let blinkPhase  = 'open';   // 'open' | 'closed'
           let closedFrames = 0;

           // Head turn detection
           let baseRatio = null;

           const CHALLENGES = ['blink', 'turn_left', 'turn_right'];
           const LABELS = {
               blink:      '\u{1F60C}  Blink',
               turn_left:  '\u2190  Turn your head left',
               turn_right: 'Turn your head right  \u2192'
           };

           // MediaPipe FaceMesh landmark indices
           const LE   = {t:159, b:145, i:133, o:33};    // left eye
           const RE   = {t:386, b:374, i:362, o:263};   // right eye
           const NOSE = 1, FL = 234, FR = 454;           // nose tip, face edges

           // ── UI helpers ───────────────────────────────────────────────

           function setLiveState(state, msg) {
               lState = state;
               ['selfieIdle','selfieLoading','selfieActive','selfieDone'].forEach(id => {
                   const n = document.getElementById(id);
                   if (n) n.style.display = 'none';
               });
               const waiting   = document.getElementById('challengeWaiting');
               const pill      = document.getElementById('challengePill');
               const capturing = document.getElementById('challengeCapturing');
               const hideAll   = () => {
                   if (waiting)   waiting.style.display   = 'none';
                   if (pill)      pill.style.display      = 'none';
                   if (capturing) capturing.style.display = 'none';
               };
               switch (state) {
                   case 'idle':
                       document.getElementById('selfieIdle').style.display = 'block';
                       break;
                   case 'loading':
                       document.getElementById('selfieLoading').style.display = 'block';
                       break;
                   case 'waiting':
                       document.getElementById('selfieActive').style.display = 'block';
                       hideAll();
                       if (waiting) waiting.style.display = 'flex';
                       break;
                   case 'challenge':
                       document.getElementById('selfieActive').style.display = 'block';
                       hideAll();
                       if (pill) pill.style.display = 'flex';
                       if (msg) document.getElementById('challengeText').textContent = msg;
                       break;
                   case 'capturing':
                       document.getElementById('selfieActive').style.display = 'block';
                       hideAll();
                       if (capturing) capturing.style.display = 'flex';
                       break;
                   case 'done':
                       document.getElementById('selfieDone').style.display = 'block';
                       break;
               }
           }

           // ── Open camera ──────────────────────────────────────────────

           async function openSelfieCamera() {
               if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                   alert('Your browser does not support camera access. Please use a modern browser.');
                   return;
               }
               setLiveState('loading');
               try {
                   selfieStream = await navigator.mediaDevices.getUserMedia({
                       video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 640 } },
                       audio: false
                   });
                   const video = document.getElementById('selfieVideo');
                   video.srcObject = selfieStream;
                   await video.play();

                   await loadFaceMesh();

                   setLiveState('waiting');
                   startFaceLoop();
               } catch (err) {
                   stopSelfieStream();
                   setLiveState('idle');
                   let msg = 'Unable to access camera.';
                   if      (err.name === 'NotAllowedError')  msg = 'Camera permission denied. Please allow camera access and try again.';
                   else if (err.name === 'NotFoundError')    msg = 'No camera found on this device.';
                   else if (err.name === 'NotReadableError') msg = 'Camera is in use by another app. Please close it and retry.';
                   alert(msg);
               }
           }

           async function loadFaceMesh() {
               if (faceMeshInst) return;
               if (!window.FaceMesh) {
                   await new Promise((resolve, reject) => {
                       const s = document.createElement('script');
                       s.src = 'https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4.1633559619/face_mesh.js';
                       s.crossOrigin = 'anonymous';
                       s.onload  = resolve;
                       s.onerror = reject;
                       document.head.appendChild(s);
                   });
               }
               faceMeshInst = new FaceMesh({
                   locateFile: (f) => 'https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4.1633559619/' + f
               });
               faceMeshInst.setOptions({
                   maxNumFaces: 1,
                   refineLandmarks: false,
                   minDetectionConfidence: 0.5,
                   minTrackingConfidence: 0.5
               });
               faceMeshInst.onResults(onFaceResults);
               // Warm up with a blank canvas so first real frame is fast
               const dummy = document.createElement('canvas');
               dummy.width = dummy.height = 64;
               await faceMeshInst.send({ image: dummy });
           }

           // ── Detection loop ───────────────────────────────────────────

           async function startFaceLoop() {
               if (lState === 'done' || lState === 'idle' || lState === 'loading' || !selfieStream) return;
               const video = document.getElementById('selfieVideo');
               if (video.readyState >= 2) {
                   try { await faceMeshInst.send({ image: video }); } catch(e) { /* ignore */ }
               }
               livenessFAF = requestAnimationFrame(startFaceLoop);
           }

           const TOP = 10, CHIN = 152;   // forehead and chin landmarks

           // Returns a guidance message, or null when the face is frontal, centred and well framed
           function alignmentIssue(lm) {
               const leftX = lm[FL].x, rightX = lm[FR].x;
               const w = Math.abs(rightX - leftX);
               if (w < 0.01) return 'Position your face inside the oval';
               if (w < 0.28) return 'Move closer to the camera';
               if (w > 0.65) return 'Move back a little';

               const cx = (leftX + rightX) / 2;
               const cy = (lm[TOP].y + lm[CHIN].y) / 2;
               if (Math.abs(cx - 0.5) > 0.10 || Math.abs(cy - 0.5) > 0.12) return 'Centre your face in the oval';

               const yaw = (lm[NOSE].x - cx) / w;
               if (Math.abs(yaw) > 0.07) return 'Look straight at the camera';

               const faceH = lm[CHIN].y - lm[TOP].y;
               const pitch = faceH > 0 ? (lm[NOSE].y - lm[TOP].y) / faceH : 0.5;
               if (pitch < 0.42 || pitch > 0.68) return 'Keep your head level';

               const ear = (eyeAR(lm, LE) + eyeAR(lm, RE)) / 2;
               if (ear < 0.18) return 'Keep your eyes open';

               return null;
           }

           function setOvalColor(color) {
               const oval = document.getElementById('faceOval');
               if (oval) oval.style.borderColor = color;
           }

           function setAlignText(t) {
               const el = document.getElementById('alignText');
               if (el && el.textContent !== t) el.textContent = t;
           }

           function resetLiveness() {
               stableFrames = 0; lastNose = null; frontalFrame = null;
               blinkPhase = 'open'; closedFrames = 0; baseRatio = null;
           }

           function onFaceResults(results) {
               if (lState === 'done' || lState === 'capturing') return;

               const lm = results.multiFaceLandmarks && results.multiFaceLandmarks[0];

               if (!lm) {
                   setOvalColor('#EF4444');
                   if (lState !== 'waiting') { resetLiveness(); setLiveState('waiting'); }
                   setAlignText('Position your face inside the oval');
                   stableFrames = 0; lastNose = null;
                   return;
               }

               // Step 1: frontal photo — auto-captured once aligned and still
               if (lState === 'waiting') {
                   const issue = alignmentIssue(lm);
                   if (issue) {
                       setOvalColor('#EF4444');
                       setAlignText(issue);
                       stableFrames = 0; lastNose = null;
                       return;
                   }
                   const nose = lm[NOSE];
                   const moved = lastNose ? Math.hypot(nose.x - lastNose.x, nose.y - lastNose.y) : 0;
                   lastNose = { x: nose.x, y: nose.y };
                   if (moved > 0.012) {
                       stableFrames = 0;
                       setOvalColor('#EF4444');
                       setAlignText('Hold still');
                       return;
                   }
                   setOvalColor('#22C55E');
                   setAlignText('Hold still…');
                   if (++stableFrames >= STABLE_NEEDED) {
                       frontalFrame = grabFrame();
                       challenge = CHALLENGES[Math.floor(Math.random() * CHALLENGES.length)];
                       blinkPhase = 'open'; closedFrames = 0; baseRatio = null;
                       setLiveState('challenge', LABELS[challenge]);
                   }
                   return;
               }

               // Step 2: random liveness challenge
               if (lState === 'challenge') {
                   setOvalColor('#22C55E');
                   if (challenge === 'blink') checkBlink(lm);
                   else                        checkTurn(lm, challenge);
               }
           }

           // ── Blink detection ──────────────────────────────────────────

           function eyeAR(lm, eye) {
               const v = Math.abs(lm[eye.t].y - lm[eye.b].y);
               const h = Math.abs(lm[eye.o].x - lm[eye.i].x);
               return h > 0 ? v / h : 0;
           }

           function checkBlink(lm) {
               const e = (eyeAR(lm, LE) + eyeAR(lm, RE)) / 2;
               if (blinkPhase === 'open' && e < 0.22) {
                   blinkPhase = 'closed'; closedFrames = 1;
               } else if (blinkPhase === 'closed') {
                   if (e < 0.22) {
                       closedFrames++;
                   } else if (closedFrames >= 1) {
                       challengeComplete();
                   } else {
                       blinkPhase = 'open'; closedFrames = 0;
                   }
               }
           }

           // ── Head-turn detection ──────────────────────────────────────

           function checkTurn(lm, dir) {
               const noseX  = lm[NOSE].x;
               const leftX  = lm[FL].x;
               const rightX = lm[FR].x;
               const w      = Math.abs(rightX - leftX);
               if (w < 0.01) return;

               const mid   = (leftX + rightX) / 2;
               const ratio = (noseX - mid) / w;

               if (baseRatio === null) { baseRatio = ratio; return; }

               const offset = ratio - baseRatio;
               // MediaPipe coords are non-mirrored (x=0 is left of raw image).
               // User turns their LEFT  → nose moves image-right → offset > 0
               // User turns their RIGHT → nose moves image-left  → offset < 0
               if (dir === 'turn_left'  && offset >  0.12) challengeComplete();
               if (dir === 'turn_right' && offset < -0.12) challengeComplete();
           }

           // ── Capture ──────────────────────────────────────────────────

           // Frame 1 = frontal photo (ID match + profile). Frames 2 & 3 = taken during the
           // challenge at random times; the server checks both are the same person as frame 1.
           function challengeComplete() {
               if (lState !== 'challenge' || !frontalFrame) return;
               setLiveState('capturing');
               if (livenessFAF) { cancelAnimationFrame(livenessFAF); livenessFAF = null; }

               const f2 = grabFrame();
               const d3 = 200 + Math.floor(Math.random() * 500);
               setTimeout(function() {
                   const f3 = grabFrame();
                   document.getElementById('selfieData').value  = frontalFrame;
                   document.getElementById('selfieData2').value = f2;
                   document.getElementById('selfieData3').value = f3;
                   document.getElementById('selfiePreview').src = frontalFrame;
                   stopSelfieStream();
                   setLiveState('done');
               }, d3);
           }

           function grabFrame() {
               const video  = document.getElementById('selfieVideo');
               const canvas = document.getElementById('selfieCanvas');
               canvas.width  = video.videoWidth  || 640;
               canvas.height = video.videoHeight || 640;
               const ctx = canvas.getContext('2d');
               // Mirror to match what user sees (CSS scaleX(-1) mirrors the display;
               // we mirror the saved frame too so both frames appear natural)
               ctx.save();
               ctx.translate(canvas.width, 0);
               ctx.scale(-1, 1);
               ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
               ctx.restore();
               return canvas.toDataURL('image/jpeg', 0.90);
           }

           // ── Retake / close ───────────────────────────────────────────

           function retakeSelfie() {
               document.getElementById('selfieData').value  = '';
               document.getElementById('selfieData2').value = '';
               document.getElementById('selfieData3').value = '';
               document.getElementById('selfiePreview').src = '';
               resetLiveness();
               setLiveState('idle');
           }

           function stopSelfieStream() {
               if (livenessFAF) { cancelAnimationFrame(livenessFAF); livenessFAF = null; }
               if (selfieStream) { selfieStream.getTracks().forEach(t => t.stop()); selfieStream = null; }
               if (faceMeshInst) { try { faceMeshInst.close(); } catch(e) {} faceMeshInst = null; }
               const v = document.getElementById('selfieVideo');
               if (v) { v.srcObject = null; }
           }

           function closeSelfieCamera() {
               stopSelfieStream();
               setLiveState('idle');
           }

           window.addEventListener('beforeunload', stopSelfieStream);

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

                    <option value="" disabled {{ old('pep_declaration') ? '' : 'selected' }}>Select…</option>

                    <option {{ old('pep_declaration')=='No known PEP or sanctions relationship'?'selected':'' }}>
                        No known PEP or sanctions relationship
                    </option>

                    <option {{ old('pep_declaration')=='Requires enhanced review'?'selected':'' }}>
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
                required
            >

            <span>
                I confirm that the information provided is accurate
                and consent to verification against approved identity,
                sanctions, fraud-prevention and compliance services.
            </span>

        </label>



        <!-- SUBMIT -->

<div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
     <button
    type="submit"
    class="kyc-submit"
    id="kycSubmit"
    style="flex:1;min-width:200px"
>
    Submit for review & activate demo wallet →
</button>
<button
    type="button"
    onclick="document.querySelectorAll('#kycForm input:not([type=hidden]):not([type=checkbox]):not([type=radio]), #kycForm select, #kycForm textarea').forEach(function(el){el.value=''; if(el.tagName==='SELECT'){el.selectedIndex=0;}}); var sp=document.getElementById('selfiePreview'); if(sp)sp.src=''; var gp=document.getElementById('govIdPreview'); if(gp)gp.src=''; setGovIdNotice('');"
    style="height:54px;padding:0 22px;border:1.5px solid #d0ddd1;border-radius:14px;background:#fff;color:#536057;font-size:14px;font-weight:800;cursor:pointer;white-space:nowrap;flex-shrink:0;transition:border-color .2s,color .2s"
    onmouseover="this.style.borderColor='#118c1c';this.style.color='#118c1c'"
    onmouseout="this.style.borderColor='#d0ddd1';this.style.color='#536057'"
>
    Clear
</button>
</div>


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
).forEach(function(input) {
    input.addEventListener("change", function() {
        const upload = this.closest(".kyc-upload");
        const title  = upload.querySelector(".kyc-upload-text strong");
        const small  = upload.querySelector(".kyc-upload-text small");

        // Remove any existing preview
        var old = upload.querySelector(".kyc-file-preview");
        if (old) old.remove();

        if (this.files && this.files.length) {
            const file = this.files[0];
            title.textContent = file.name;
            upload.style.borderColor = "#118c1c";
            upload.style.background  = "#eef8ef";
            if (small) small.style.display = "none";

            const preview = document.createElement("div");
            preview.className = "kyc-file-preview";
            preview.style.cssText = "margin-top:10px;text-align:center;";

            if (file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.style.cssText = "max-width:100%;max-height:160px;border-radius:8px;object-fit:contain;border:1px solid #d1d5db;";
                    preview.appendChild(img);
                };
                reader.readAsDataURL(file);
            } else {
                // PDF — show icon + filename
                preview.innerHTML = '<div style="display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid #d1d5db;border-radius:8px;padding:8px 14px;font-size:0.82rem;color:#374151;">'
                    + '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><text x="6" y="19" font-size="5" fill="#EF4444" stroke="none">PDF</text></svg>'
                    + '<span>' + file.name + '</span></div>';
            }

            upload.querySelector(".kyc-upload-content").appendChild(preview);
        } else {
            if (small) small.style.display = "";
        }
    });
});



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
    if (refInput) refInput.value = '0750216868';
    if (scenario === 'wrong') {
        alert('✗ Wrong KYC scenario loaded.\nNFS Simulator will return "Daisy Nosiku Mombotwa".\nIf your registered name is different, the name check will fail (as expected).');
    } else {
        alert('✓ Correct KYC scenario loaded.\nNFS Simulator returns "Daisy Nosiku Mombotwa" for any number.\nThis will only PASS if your account was registered under that exact name.');
    }
}

function updateGovIdLabel(sel) {
    var val = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].value : '';
    var lbl = document.getElementById('govIdUploadLabel');
    var fieldLbl = document.getElementById('govIdFieldLabel');
    if (lbl) lbl.textContent = val ? 'Upload ' + val : 'Upload National ID';
    if (fieldLbl) fieldLbl.textContent = val ? val : 'National ID document';
}
// Repopulate label after validation error
(function() {
    var sel = document.getElementById('idType');
    if (sel && sel.value) updateGovIdLabel(sel);
})();

function checkFileSize(input) {
    const maxBytes = 5 * 1024 * 1024; // 5 MB
    if (input.files && input.files[0] && input.files[0].size > maxBytes) {
        alert('File is too large. Maximum allowed size is 5 MB. Please choose a smaller file.');
        input.value = '';
    }
}

function updateNfsRefLabel(sel) {
    var opt = sel.options[sel.selectedIndex];
    var cat = opt ? (opt.getAttribute('data-category') || '') : '';
    var label = document.getElementById('nfsRefLabel');
    var hint  = document.getElementById('nfsRefHint');
    if (!label) return;
    if (cat.toLowerCase().includes('mobile')) {
        label.textContent = 'Mobile Number';
    } else {
        label.textContent = 'Account Number';
    }
}
</script>

<script src="{{ asset('assets/js/face-api-1.7.15.js') }}" async id="faceApiScript"></script>
<script>
function setGovIdNotice(text, color, background) {
    var el = document.getElementById('govIdNotice');
    el.textContent = text;
    el.style.color = color || '';
    el.style.background = background || '';
    el.hidden = !text;
    document.getElementById('govIdInput').setCustomValidity('');
}

(function() {
    var input = document.getElementById('govIdInput');
    var latest = 0;
    var checking = false;
    var NO_FACE = 'No clear face was found in this image, so it was removed. Trying the same image again will not work. Please upload a clearer image where the face on the ID can be seen.';
    var WAITING = 'Waiting for a clearer ID image. No face was found in the last one, so please upload a different image where the face can be seen.';

    var detectorReady = new Promise(function(resolve, reject) {
        var script = document.getElementById('faceApiScript');
        if (window.faceapi) return resolve();
        script.addEventListener('load', resolve);
        script.addEventListener('error', reject);
    }).then(async function() {
        // Without an explicit fallback the library fails when WebGL is unavailable
        var webgl = await faceapi.tf.setBackend('webgl').catch(function() { return false; });
        if (!webgl) await faceapi.tf.setBackend('cpu');
        await faceapi.tf.ready();
        return faceapi.nets.tinyFaceDetector.loadFromUri('{{ asset('assets/models') }}');
    });
    detectorReady.catch(function() {});

    function toCanvas(file) {
        return new Promise(function(resolve, reject) {
            var img = new Image();
            var url = URL.createObjectURL(file);
            img.onload = function() {
                var scale = Math.min(1, 1280 / Math.max(img.naturalWidth, img.naturalHeight));
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(img.naturalWidth * scale);
                canvas.height = Math.round(img.naturalHeight * scale);
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                URL.revokeObjectURL(url);
                resolve(canvas);
            };
            img.onerror = function() { URL.revokeObjectURL(url); reject(); };
            img.src = url;
        });
    }

    async function detect(canvas) {
        var faces = await faceapi.detectAllFaces(canvas,
            new faceapi.TinyFaceDetectorOptions({ inputSize: 512, scoreThreshold: 0.4 }));
        return faces.some(function(f) { return Math.min(f.box.width, f.box.height) >= 40; });
    }

    async function hasFace(file) {
        await detectorReady;
        var canvas = await toCanvas(file);
        if (await detect(canvas)) return true;
        // Shrinking inside a border hides security lines printed over the portrait
        var smaller = document.createElement('canvas');
        smaller.width = canvas.width;
        smaller.height = canvas.height;
        smaller.getContext('2d').drawImage(canvas, 0, 0, canvas.width / 2, canvas.height / 2);
        return detect(smaller);
    }

    function timeout(ms) {
        return new Promise(function(resolve, reject) {
            setTimeout(function() { reject(new Error('timed out')); }, ms);
        });
    }

    input.addEventListener('change', async function() {
        var run = ++latest;
        var file = input.files[0];
        checking = !!file;
        setGovIdNotice(file ? 'Checking your ID photo…' : '', '#536057', '#f3f6f3');
        if (!file) return;
        try {
            var found = await Promise.race([hasFace(file), timeout(20000)]);
            if (run !== latest || input.files[0] !== file) return;
            checking = false;
            if (found) {
                setGovIdNotice('✓ Face found on your ID', '#118c1c', '#eef8ef');
                return;
            }
            // Emptying this required field is what stops the form being submitted
            input.value = '';
            input.dispatchEvent(new Event('change'));
            var box = input.closest('.kyc-upload');
            box.style.borderColor = box.style.background = '';
            updateGovIdLabel(document.getElementById('idType'));
            setGovIdNotice('⚠ ' + WAITING, '#b3261e', '#fff0f0');
            input.setCustomValidity(WAITING);
            setTimeout(function() { alert(NO_FACE); }, 50);
        } catch (e) {
            // The check itself failed, so let the customer continue; the server still verifies the ID
            console.warn('ID photo check unavailable', e);
            if (run !== latest) return;
            checking = false;
            setGovIdNotice('');
        }
    });

    document.addEventListener('submit', function(e) {
        if (e.target.id !== 'kycForm' || !checking || !input.files.length) return;
        e.preventDefault();
        e.stopPropagation();
        alert('We are still checking your ID photo. Please wait a moment and try again.');
    }, true);
})();
</script>


</body>

</html>