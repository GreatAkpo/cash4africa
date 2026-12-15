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

<title>Create Account | Cash4Africa</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>
/* ============================================================
   CASH4AFRICA WALLET
   CREATE ACCOUNT / SIGNUP PAGE
   Complete Responsive Stylesheet
   ============================================================ */


/* ============================================================
   1. ROOT VARIABLES
   ============================================================ */

:root {
    --c4-green: #118c1c;
    --c4-green-light: #36b63e;
    --c4-green-dark: #087313;
    --c4-green-deep: #04540d;

    --c4-yellow: #ffd52a;
    --c4-red: #d50b0b;

    --c4-white: #ffffff;
    --c4-bg: #f4faf3;

    --c4-text: #17221a;
    --c4-muted: #6d786f;

    --c4-border: #d8e3d9;

    --c4-shadow:
        0 30px 80px rgba(0, 0, 0, 0.15),
        0 8px 24px rgba(0, 0, 0, 0.08);

    --c4-radius: 30px;
}


/* ============================================================
   2. GLOBAL RESET
   ============================================================ */

html {
    width: 100%;
    min-height: 100%;

    margin: 0;
    padding: 0;

    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;

    scroll-behavior: smooth;
}


body.c4a-page,
body.c4a-page *,
body.c4a-page *::before,
body.c4a-page *::after {
    box-sizing: border-box;
}


body.c4a-page {
    width: 100%;
    min-width: 320px;
    min-height: 100vh;
    min-height: 100dvh;

    margin: 0 !important;
    padding: 0 !important;

    overflow-x: hidden !important;
    overflow-y: auto !important;

    color: var(--c4-text);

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
            rgba(211, 233, 90, 0.45),
            transparent 27%
        ),
        radial-gradient(
            circle at 96% 88%,
            rgba(210, 99, 68, 0.18),
            transparent 25%
        ),
        linear-gradient(
            135deg,
            #f3f8ee 0%,
            #ffffff 48%,
            #edf7ed 100%
        );

    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}


body.c4a-page button,
body.c4a-page input,
body.c4a-page select {
    font: inherit;
}


body.c4a-page img {
    max-width: 100%;
    height: auto;
}


body.c4a-page a {
    color: inherit;
}


/* ============================================================
   3. BACKGROUND MONEY ANIMATION
   ============================================================ */

.c4a-money-layer {
    position: fixed;

    inset: 0;

    z-index: 0;

    width: 100%;
    height: 100%;

    overflow: hidden;

    pointer-events: none;
}


.c4a-money {
    position: absolute;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 60px;
    height: 60px;

    border-radius: 50%;

    color: #ffffff;

    font-size: 21px;
    font-weight: 900;

    opacity: 0.17;

    background:
        linear-gradient(
            135deg,
            var(--c4-green),
            var(--c4-green-deep)
        );

    box-shadow:
        0 14px 32px rgba(4, 84, 13, 0.18);

    animation:
        c4aMoneyFloat
        9s
        ease-in-out
        infinite;

    will-change: transform;
}


.c4a-money.gold {
    color: #514100;

    background:
        linear-gradient(
            145deg,
            #ffe972,
            var(--c4-yellow)
        );
}


.c4a-money.red {
    color: #ffffff;

    background:
        linear-gradient(
            145deg,
            #eb4545,
            #a50000
        );
}


/* Money positions */

.c4a-money:nth-child(1) {
    left: 3%;
    top: 10%;
}


.c4a-money:nth-child(2) {
    left: 7%;
    top: 55%;

    animation-delay: 1s;
}


.c4a-money:nth-child(3) {
    right: 4%;
    top: 15%;

    animation-delay: 2s;
}


.c4a-money:nth-child(4) {
    right: 8%;
    top: 65%;

    animation-delay: 3s;
}


.c4a-money:nth-child(5) {
    left: 47%;
    top: 5%;

    animation-delay: 4s;
}


.c4a-money:nth-child(6) {
    right: 34%;
    bottom: 5%;

    animation-delay: 5s;
}


@keyframes c4aMoneyFloat {

    0%,
    100% {
        transform:
            translate3d(0, 0, 0)
            rotate(0deg)
            scale(1);
    }

    25% {
        transform:
            translate3d(12px, -28px, 0)
            rotate(12deg)
            scale(1.05);
    }

    50% {
        transform:
            translate3d(-8px, 15px, 0)
            rotate(-9deg)
            scale(0.97);
    }

    75% {
        transform:
            translate3d(7px, -18px, 0)
            rotate(7deg)
            scale(1.03);
    }
}


/* ============================================================
   4. PAGE WRAPPER
   ============================================================ */

.c4a-screen {
    position: relative;

    z-index: 2;

    width: 100%;
    min-height: 100vh;
    min-height: 100dvh;

    height: auto;

    display: flex;

    align-items: flex-start;
    justify-content: center;

    padding:
        35px
        20px
        45px;

    overflow: visible;
}


/* ============================================================
   5. MAIN AUTH CONTAINER
   Narrower + Taller + Scrollable
   ============================================================ */

.c4a-auth-layout {
    position: relative;

    width: min(1180px, 94vw);
    max-width: 1180px;

    min-height: 1000px;

    height: auto;

    display: grid;

    grid-template-columns:
        minmax(0, 58%)
        minmax(0, 42%);

    align-items: stretch;

    overflow: hidden;

    border:
        1px solid
        rgba(255, 255, 255, 0.9);

    border-radius: var(--c4-radius);

    background: #ffffff;

    box-shadow: var(--c4-shadow);

    isolation: isolate;

    animation:
        c4aPageEnter
        0.7s
        cubic-bezier(0.2, 0.7, 0.2, 1);
}


@keyframes c4aPageEnter {

    from {
        opacity: 0;

        transform:
            translateY(20px)
            scale(0.98);
    }

    to {
        opacity: 1;

        transform:
            translateY(0)
            scale(1);
    }
}


/* ============================================================
   6. LEFT FORM PANEL
   ============================================================ */

.c4a-form-card {
    position: relative;

    width: 100%;

    min-width: 0;
    min-height: 1000px;

    padding:
        35px
        48px
        45px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #fbfefb
        );
}


/* ============================================================
   7. TOP BAR
   ============================================================ */

.c4a-top {
    width: 100%;
    min-height: 40px;

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;

    margin-bottom: 12px;
}


.c4a-back {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    color: #536057;

    font-size: 14px;
    font-weight: 700;

    text-decoration: none;

    transition:
        color 0.25s ease,
        transform 0.25s ease;
}


.c4a-back:hover {
    color: var(--c4-green);

    transform: translateX(-4px);
}


/* ============================================================
   8. SECURE REGISTRATION BADGE
   ============================================================ */

.c4a-secure {
    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding:
        9px
        14px;

    border-radius: 999px;

    color: var(--c4-green-dark);

    background: #edf8ed;

    font-size: 12px;
    font-weight: 800;

    white-space: nowrap;
}


.c4a-secure-dot {
    width: 8px;
    height: 8px;

    flex: 0 0 auto;

    border-radius: 50%;

    background: #16a328;

    animation:
        c4aSecurePulse
        1.8s
        ease-in-out
        infinite;
}


@keyframes c4aSecurePulse {

    0%,
    100% {
        box-shadow:
            0 0 0 0
            rgba(22, 163, 40, 0.25);
    }

    50% {
        box-shadow:
            0 0 0 8px
            rgba(22, 163, 40, 0);
    }
}


/* ============================================================
   9. BRAND / LOGO
   ============================================================ */

.c4a-brand {
    display: flex;

    align-items: center;

    gap: 15px;

    margin-top: 10px;
}


.c4a-brand img {
    width: 72px;
    height: 72px;

    object-fit: contain;

    border-radius: 12px;

    box-shadow:
        0 8px 20px
        rgba(0, 0, 0, 0.10);
}


.c4a-brand-name strong {
    display: block;

    color: var(--c4-text);

    font-size: 25px;
    font-weight: 800;

    line-height: 1.1;
}


.c4a-brand-name small {
    display: block;

    margin-top: 4px;

    color: var(--c4-muted);

    font-size: 12px;
}


/* ============================================================
   10. MAIN HEADING
   ============================================================ */

.c4a-heading {
    margin-top: 18px;
}


.c4a-heading h1 {
    margin: 0;

    color: var(--c4-text);

    font-size:
        clamp(
            32px,
            3vw,
            42px
        );

    font-weight: 800;

    line-height: 1.08;

    letter-spacing: -1px;
}


.c4a-heading h1 span {
    color: var(--c4-green);
}


.c4a-heading p {
    max-width: 650px;

    margin:
        10px
        0
        0;

    color: var(--c4-muted);

    font-size: 14px;

    line-height: 1.6;
}


/* ============================================================
   11. REGISTRATION PROGRESS
   ============================================================ */

.c4a-progress {
    display: grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0, 1fr)
        );

    gap: 9px;

    margin:
        24px
        0
        28px;
}


.c4a-progress-item {
    min-width: 0;
}


.c4a-progress-bar {
    width: 100%;
    height: 6px;

    overflow: hidden;

    border-radius: 999px;

    background: #dce8dd;
}


.c4a-progress-item.active
.c4a-progress-bar {
    background:
        linear-gradient(
            90deg,
            var(--c4-green),
            var(--c4-green-light)
        );
}


.c4a-progress-label {
    display: flex;

    justify-content: space-between;

    gap: 5px;

    margin-top: 7px;

    color: #89918b;

    font-size: 10px;
    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: 0.2px;
}


.c4a-progress-item.active
.c4a-progress-label {
    color: var(--c4-green);
}


/* ============================================================
   12. FORM
   ============================================================ */

.c4a-form {
    width: 100%;
}


.c4a-form-grid {
    display: grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0, 1fr)
        );

    column-gap: 18px;
    row-gap: 18px;
}


.c4a-field {
    min-width: 0;
}


.c4a-field label {
    display: block;

    margin:
        0
        0
        7px
        2px;

    color: #344238;

    font-size: 13px;
    font-weight: 800;

    line-height: 1.3;
}


/* ============================================================
   13. FORM INPUTS
   ============================================================ */

.c4a-field input,
.c4a-field select {
    display: block;

    width: 100%;
    height: 52px;

    min-width: 0;

    margin: 0;

    padding:
        0
        16px;

    border:
        1px solid
        var(--c4-border);

    border-radius: 13px;

    outline: none;

    color: #263129;

    background: #fcfdfc;

    font-size: 16px;

    -webkit-appearance: none;
    appearance: none;

    transition:
        border-color 0.25s ease,
        background-color 0.25s ease,
        box-shadow 0.25s ease,
        transform 0.25s ease;
}


.c4a-field input:hover,
.c4a-field select:hover {
    border-color: #a8cbaa;

    background: #ffffff;
}


.c4a-field input:focus,
.c4a-field select:focus {
    border-color: var(--c4-green);

    background: #ffffff;

    box-shadow:
        0 0 0 4px
        rgba(17, 140, 28, 0.10);

    transform: translateY(-1px);
}


.c4a-field input::placeholder {
    color: #959d97;

    opacity: 1;
}


/* ============================================================
   14. CUSTOM SELECT ARROW
   ============================================================ */

.c4a-field select {
    padding-right: 40px;

    cursor: pointer;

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

    background-repeat: no-repeat;
}


/* ============================================================
   15. PASSWORD
   ============================================================ */

.c4a-password-field {
    grid-column: 1 / -1;
}

.c4a-field-row .c4a-password-field {
    grid-column: auto;
}


.c4a-password-wrap {
    position: relative;

    width: 100%;
}


.c4a-password-wrap input {
    padding-right: 82px;
}


.c4a-password-toggle {
    position: absolute;

    top: 50%;
    right: 8px;

    transform: translateY(-50%);

    min-width: 58px;
    height: 36px;

    padding:
        0
        10px;

    border: 0;

    border-radius: 9px;

    cursor: pointer;

    color: var(--c4-green-dark);

    background: #eaf7eb;

    font-size: 12px;
    font-weight: 800;

    transition:
        color 0.2s ease,
        background 0.2s ease,
        transform 0.2s ease,
        box-shadow 0.2s ease;
}


.c4a-password-toggle:hover {
    color: #ffffff;

    background: var(--c4-green);

    transform:
        translateY(-50%)
        scale(1.03);

    box-shadow:
        0 5px 12px
        rgba(17, 140, 28, 0.20);
}


/* ============================================================
   16. TERMS AND CONDITIONS
   ============================================================ */

.c4a-terms {
    display: flex;

    align-items: flex-start;

    gap: 10px;

    margin-top: 22px;

    color: #68746b;

    font-size: 12px;

    line-height: 1.55;

    cursor: pointer;
}


.c4a-terms input {
    width: 18px;
    height: 18px;

    flex: 0 0 auto;

    margin:
        1px
        0
        0;

    accent-color: var(--c4-green);

    cursor: pointer;
}


/* ============================================================
   17. SUBMIT AREA
   ============================================================ */

.c4a-submit-row {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        auto
        auto;

    align-items: center;

    gap: 12px;

    margin-top: 22px;
}


.c4a-submit {
    position: relative;

    width: 100%;
    height: 54px;

    overflow: hidden;

    border: 0;

    border-radius: 14px;

    cursor: pointer;

    color: #ffffff;

    background:
        linear-gradient(
            135deg,
            var(--c4-green),
            var(--c4-green-dark)
        );

    font-size: 15px;
    font-weight: 900;

    box-shadow:
        0 10px 24px
        rgba(17, 140, 28, 0.20);

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease,
        background 0.25s ease;
}


.c4a-submit::before {
    content: "";

    position: absolute;

    top: 0;
    left: -120%;

    width: 70%;
    height: 100%;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.35),
            transparent
        );

    transform: skewX(-20deg);

    transition:
        left
        0.65s
        ease;
}


.c4a-submit:hover {
    transform: translateY(-2px);

    box-shadow:
        0 16px 30px
        rgba(17, 140, 28, 0.28);
}


.c4a-submit:hover::before {
    left: 140%;
}


.c4a-submit:active {
    transform: translateY(0);
}


/* ============================================================
   18. LOGIN LINK
   ============================================================ */

.c4a-login {
    color: #717b73;

    font-size: 11px;

    white-space: nowrap;
}


.c4a-login a {
    color: var(--c4-green-dark);

    font-weight: 900;

    text-decoration: none;

    transition:
        color
        0.2s
        ease;
}


.c4a-login a:hover {
    color: var(--c4-green);

    text-decoration: underline;
}


/* ============================================================
   19. RIGHT GREEN PANEL
   ============================================================ */

.c4a-side {
    position: relative;

    width: 100%;

    min-width: 0;
    min-height: 1000px;

    padding:
        45px
        36px;

    display: flex;

    flex-direction: column;

    justify-content: space-between;

    overflow: hidden;

    color: #ffffff;

    background:
        linear-gradient(
            145deg,
            #075f11 0%,
            #087b14 45%,
            #11921a 100%
        );
}


/* ============================================================
   20. RIGHT PANEL DECORATION
   ============================================================ */

.c4a-side::before {
    content: "";

    position: absolute;

    width: 430px;
    height: 430px;

    right: -230px;
    top: -150px;

    border-radius: 50%;

    border:
        65px solid
        rgba(255, 255, 255, 0.05);
}


.c4a-side::after {
    content: "";

    position: absolute;

    width: 340px;
    height: 340px;

    left: -190px;
    bottom: -210px;

    border-radius: 50%;

    background:
        rgba(255, 213, 42, 0.07);
}


.c4a-side-content,
.c4a-wallet-card,
.c4a-currencies,
.c4a-process {
    position: relative;

    z-index: 2;
}


/* ============================================================
   21. GLOBAL BADGE
   ============================================================ */

.c4a-global {
    display: inline-flex;

    align-items: center;

    align-self: flex-start;

    padding:
        9px
        13px;

    border:
        1px solid
        rgba(255, 255, 255, 0.17);

    border-radius: 999px;

    background:
        rgba(255, 255, 255, 0.10);

    font-size: 11px;
    font-weight: 800;

    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
}


/* ============================================================
   22. RIGHT HEADING
   ============================================================ */

.c4a-side h2 {
    max-width: 430px;

    margin:
        22px
        0
        0;

    color: #ffffff;

    font-size:
        clamp(
            34px,
            3.4vw,
            48px
        );

    font-weight: 900;

    line-height: 1.06;

    letter-spacing: -1px;
}


.c4a-side h2 span {
    color: var(--c4-yellow);
}


.c4a-side-intro {
    max-width: 430px;

    margin:
        14px
        0
        0;

    color:
        rgba(255, 255, 255, 0.82);

    font-size: 13px;

    line-height: 1.65;
}


/* ============================================================
   23. WALLET PREVIEW CARD
   ============================================================ */

.c4a-wallet-card {
    width: 92%;
    max-width: 450px;

    margin:
        35px
        auto;

    padding: 24px;

    border:
        1px solid
        rgba(255, 255, 255, 0.18);

    border-radius: 24px;

    background:
        linear-gradient(
            145deg,
            rgba(255, 255, 255, 0.17),
            rgba(255, 255, 255, 0.08)
        );

    box-shadow:
        0 22px 44px
        rgba(0, 0, 0, 0.16);

    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);

    animation:
        c4aWalletFloat
        4.5s
        ease-in-out
        infinite;
}


@supports not (
    (backdrop-filter: blur(10px))
    or
    (-webkit-backdrop-filter: blur(10px))
) {

    .c4a-wallet-card {
        background:
            rgba(255, 255, 255, 0.14);
    }
}


@keyframes c4aWalletFloat {

    0%,
    100% {
        transform:
            translateY(0)
            rotate(-0.4deg);
    }

    50% {
        transform:
            translateY(-8px)
            rotate(0.4deg);
    }
}


/* ============================================================
   24. WALLET TOP
   ============================================================ */

.c4a-wallet-top {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;
}


.c4a-wallet-label {
    color:
        rgba(255, 255, 255, 0.75);

    font-size: 11px;
}


.c4a-wallet-logo {
    width: 44px;
    height: 44px;

    object-fit: contain;

    border-radius: 8px;

    background: #ffffff;
}


/* ============================================================
   25. WALLET BALANCE
   ============================================================ */

.c4a-balance {
    margin-top: 20px;

    color: #ffffff;

    font-size: 32px;
    font-weight: 900;

    line-height: 1.1;

    white-space: nowrap;
}


.c4a-usd {
    margin-top: 6px;

    color:
        rgba(255, 255, 255, 0.68);

    font-size: 11px;
}


/* ============================================================
   26. WALLET ACTIONS
   ============================================================ */

.c4a-wallet-actions {
    display: grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0, 1fr)
        );

    gap: 10px;

    margin-top: 22px;
}


.c4a-wallet-action {
    padding:
        14px
        6px;

    border:
        1px solid
        rgba(255, 255, 255, 0.05);

    border-radius: 12px;

    background:
        rgba(255, 255, 255, 0.11);

    color: #ffffff;

    text-align: center;

    font-size: 10px;
    font-weight: 800;

    transition:
        transform 0.25s ease,
        background 0.25s ease,
        box-shadow 0.25s ease;
}


.c4a-wallet-action:hover {
    transform: translateY(-4px);

    background:
        rgba(255, 255, 255, 0.18);

    box-shadow:
        0 10px 20px
        rgba(0, 0, 0, 0.10);
}


.c4a-wallet-action span {
    display: block;

    margin-bottom: 4px;

    font-size: 18px;
}


/* ============================================================
   27. CURRENCY CARDS
   ============================================================ */

.c4a-currencies {
    display: grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0, 1fr)
        );

    gap: 10px;

    margin-top: 28px;
}


.c4a-currency {
    min-width: 0;

    padding:
        14px
        7px;

    border:
        1px solid
        rgba(255, 255, 255, 0.11);

    border-radius: 13px;

    background:
        rgba(255, 255, 255, 0.10);

    text-align: center;

    transition:
        transform 0.25s ease,
        background 0.25s ease,
        box-shadow 0.25s ease;
}


.c4a-currency:hover {
    transform: translateY(-4px);

    background:
        rgba(255, 255, 255, 0.17);

    box-shadow:
        0 10px 20px
        rgba(0, 0, 0, 0.10);
}


.c4a-currency b {
    display: block;

    color: #ffffff;

    font-size: 13px;
}


.c4a-currency small {
    display: block;

    margin-top: 4px;

    color:
        rgba(255, 255, 255, 0.70);

    font-size: 9px;
}


/* ============================================================
   28. ONBOARDING PROCESS
   ============================================================ */

.c4a-process {
    margin-top: 45px;
}


.c4a-process h3 {
    margin:
        0
        0
        12px;

    color: #ffffff;

    font-size: 12px;
    font-weight: 800;
}


.c4a-process-grid {
    display: grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0, 1fr)
        );

    gap: 10px;
}


.c4a-step {
    padding:
        14px
        6px;

    border-radius: 12px;

    background:
        rgba(0, 0, 0, 0.10);

    color:
        rgba(255, 255, 255, 0.85);

    text-align: center;

    font-size: 9px;

    transition:
        transform 0.25s ease,
        background 0.25s ease;
}


.c4a-step:hover {
    transform: translateY(-4px);

    background:
        rgba(255, 255, 255, 0.12);
}


.c4a-step b {
    display: flex;

    align-items: center;
    justify-content: center;

    width: 27px;
    height: 27px;

    margin:
        0
        auto
        7px;

    border-radius: 50%;

    color: #18420f;

    background: var(--c4-yellow);

    font-size: 10px;
    font-weight: 900;
}


/* ============================================================
   29. LARGE DESKTOPS
   1440px+
   ============================================================ */

@media (min-width: 1440px) {

    .c4a-auth-layout {
        width: min(1180px, 90vw);
    }

}


/* ============================================================
   30. NORMAL LAPTOP / DESKTOP
   ============================================================ */

@media
(min-width: 951px)
and
(max-width: 1250px) {

    .c4a-auth-layout {
        width: min(1080px, 94vw);

        grid-template-columns:
            minmax(0, 59%)
            minmax(0, 41%);
    }


    .c4a-form-card {
        padding:
            32px
            38px
            42px;
    }


    .c4a-side {
        padding:
            42px
            30px;
    }


    .c4a-heading h1 {
        font-size: 36px;
    }


    .c4a-side h2 {
        font-size: 38px;
    }

}


/* ============================================================
   31. TABLETS
   Below 950px becomes vertical
   ============================================================ */

@media (max-width: 950px) {

    .c4a-screen {
        padding:
            20px
            14px
            30px;
    }


    .c4a-auth-layout {
        width: min(760px, 96vw);

        min-height: auto;

        grid-template-columns: 1fr;

        border-radius: 25px;

        overflow: hidden;
    }


    .c4a-form-card {
        min-height: auto;

        padding:
            30px
            34px
            40px;
    }


    .c4a-side {
        min-height: 700px;

        padding:
            40px
            34px;
    }


    .c4a-wallet-card {
        width: min(100%, 500px);
    }


    .c4a-side h2 {
        max-width: 550px;
    }


    .c4a-side-intro {
        max-width: 550px;
    }

}


/* ============================================================
   32. MOBILE PHONES
   ============================================================ */

@media (max-width: 600px) {

    body.c4a-page {
        background: #ffffff;
    }


    .c4a-screen {
        display: block;

        width: 100%;

        padding: 0;
    }


    .c4a-auth-layout {
        width: 100%;

        border: 0;

        border-radius: 0;

        box-shadow: none;
    }


    .c4a-form-card {
        width: 100%;

        padding:
            max(
                22px,
                env(safe-area-inset-top)
            )
            17px
            32px;
    }


    .c4a-top {
        min-height: 36px;

        margin-bottom: 10px;
    }


    .c4a-back {
        font-size: 13px;
    }


    .c4a-secure {
        padding:
            7px
            9px;

        font-size: 9px;
    }


    .c4a-brand {
        gap: 11px;
    }


    .c4a-brand img {
        width: 58px;
        height: 58px;
    }


    .c4a-brand-name strong {
        font-size: 20px;
    }


    .c4a-brand-name small {
        font-size: 10px;
    }


    .c4a-heading {
        margin-top: 15px;
    }


    .c4a-heading h1 {
        font-size: 30px;

        letter-spacing: -0.6px;
    }


    .c4a-heading p {
        font-size: 13px;

        line-height: 1.55;
    }


    .c4a-progress {
        margin:
            20px
            0
            24px;
    }


    .c4a-progress-label {
        font-size: 8px;
    }


    .c4a-form-grid {
        grid-template-columns: 1fr;

        row-gap: 15px;
    }


    .c4a-password-field {
        grid-column: auto;
    }


    .c4a-field label {
        font-size: 12px;
    }


    .c4a-field input,
    .c4a-field select {
        height: 50px;

        font-size: 16px;
    }


    .c4a-password-toggle {
        height: 34px;

        font-size: 11px;
    }


    .c4a-terms {
        margin-top: 18px;

        font-size: 10.5px;

        line-height: 1.5;
    }


    .c4a-submit-row {
        grid-template-columns: 1fr;

        gap: 13px;

        margin-top: 20px;
    }


    .c4a-submit {
        height: 52px;

        font-size: 14px;
    }


    .c4a-login {
        font-size: 11px;

        text-align: center;
    }


    /* Right side */

    .c4a-side {
        min-height: 650px;

        padding:
            32px
            18px
            max(
                38px,
                env(safe-area-inset-bottom)
            );
    }


    .c4a-global {
        font-size: 9px;
    }


    .c4a-side h2 {
        margin-top: 16px;

        font-size: 32px;
    }


    .c4a-side-intro {
        font-size: 12px;
    }


    .c4a-wallet-card {
        width: 100%;

        margin:
            30px
            auto;

        padding: 20px;
    }


    .c4a-balance {
        font-size: 27px;
    }


    .c4a-wallet-action {
        font-size: 9px;
    }


    .c4a-currencies {
        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );

        gap: 9px;
    }


    .c4a-currency b {
        font-size: 12px;
    }


    .c4a-currency small {
        font-size: 8px;
    }


    .c4a-process-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );

        gap: 9px;
    }


    .c4a-process h3 {
        font-size: 11px;
    }


    .c4a-step {
        font-size: 8px;
    }


    /* Hide background money on phones
       for cleaner appearance */

    .c4a-money-layer {
        display: none;
    }

}


/* ============================================================
   33. VERY SMALL MOBILE
   ============================================================ */

@media (max-width: 390px) {

    .c4a-form-card {
        padding-left: 14px;
        padding-right: 14px;
    }


    .c4a-secure {
        padding:
            6px
            7px;

        font-size: 8px;
    }


    .c4a-brand img {
        width: 52px;
        height: 52px;
    }


    .c4a-brand-name strong {
        font-size: 18px;
    }


    .c4a-heading h1 {
        font-size: 27px;
    }


    .c4a-heading p {
        font-size: 12px;
    }


    .c4a-balance {
        font-size: 24px;
    }

}


/* ============================================================
   34. LANDSCAPE MOBILE
   ============================================================ */

@media
(max-width: 950px)
and
(max-height: 500px)
and
(orientation: landscape) {

    .c4a-screen {
        padding:
            12px
            14px
            25px;
    }


    .c4a-auth-layout {
        width: min(850px, 96vw);
    }


    .c4a-form-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );
    }


    .c4a-password-field {
        grid-column: 1 / -1;
    }

}


/* ============================================================
   35. FOCUS / ACCESSIBILITY
   ============================================================ */

.c4a-page a:focus-visible,
.c4a-page button:focus-visible,
.c4a-page input:focus-visible,
.c4a-page select:focus-visible {

    outline:
        3px solid
        rgba(255, 213, 42, 0.90);

    outline-offset: 2px;
}


/* ============================================================
   36. REDUCED MOTION
   ============================================================ */

@media (prefers-reduced-motion: reduce) {

    .c4a-page *,
    .c4a-page *::before,
    .c4a-page *::after {

        animation-duration:
            0.001ms !important;

        animation-iteration-count:
            1 !important;

        transition-duration:
            0.001ms !important;

        scroll-behavior:
            auto !important;
    }

}


/* ============================================================
   37. PRINT
   ============================================================ */

@media print {

    body.c4a-page {
        background: #ffffff;

        overflow: visible;
    }


    .c4a-money-layer {
        display: none;
    }


    .c4a-screen {
        display: block;

        padding: 0;
    }


    .c4a-auth-layout {
        width: 100%;

        display: block;

        box-shadow: none;

        border: 0;
    }


    .c4a-form-card {
        min-height: auto;
    }


    .c4a-side {
        display: none;
    }

}
</style>

</head>

<body class="c4a-page">


<!-- ======================================================
     FLOATING MONEY SIGNS
     ====================================================== -->

<div class="c4a-money-layer">

    <div class="c4a-money">
        ₦
    </div>

    <div class="c4a-money gold">
        $
    </div>

    <div class="c4a-money red">
        £
    </div>

    <div class="c4a-money gold">
        €
    </div>

    <div class="c4a-money">
        ₵
    </div>

    <div class="c4a-money red">
        K
    </div>

</div>



<!-- DEMO PANEL (sandbox only) -->
<style>
#demoDetails summary::-webkit-details-marker { display:none; }
#demoDetails[open] .demo-chevron { transform:rotate(180deg); }
.demo-chevron { transition:transform 0.2s ease; display:inline-block; }
</style>
<div style="width:100%;padding:16px 20px 0;position:relative;z-index:10;box-sizing:border-box">
<div style="width:min(1180px,94vw);margin:0 auto">
<details id="demoDetails" style="background:#111;border:1px solid #333;border-radius:18px;overflow:hidden;box-shadow:0 6px 32px rgba(0,0,0,0.35)">
    <summary style="padding:14px 22px;cursor:pointer;display:flex;align-items:center;gap:10px;font-size:13px;font-weight:800;color:#e8f5e9;list-style:none;-webkit-appearance:none;user-select:none;background:#1a1a1a">
        <span style="font-size:15px">&#x1F9EA;</span>
        <span>Demo / Sandbox Test Accounts</span>
        <span style="margin-left:auto;display:flex;align-items:center;gap:10px">
            <span style="padding:4px 11px;border-radius:999px;background:#118c1c;color:#fff;font-size:11px;font-weight:800;letter-spacing:0.2px">Sandbox only</span>
            <span class="demo-chevron" style="font-size:14px;color:#888">&#x25BC;</span>
        </span>
    </summary>
    <div style="padding:18px 22px;border-top:1px solid #2a2a2a">
        <p style="margin:0 0 6px;font-size:12px;color:#9e9e9e;line-height:1.6">
            <strong style="color:#ffd52a">&#x26A0; Zamtel only is active for testing at this time.</strong>
            Airtel, MTN and Zoona are listed but not yet connected — use number <span style="font-family:monospace;color:#ffd52a">0750216868</span> (Zamtel) on the KYC page.
        </p>
        <p style="margin:0 0 14px;font-size:12px;color:#9e9e9e;line-height:1.6">
            <strong style="color:#e8f5e9">How to test:</strong> Sign up with any name that includes <em style="color:#ccc">aaa killian</em> (the name on the test account), enter <span style="font-family:monospace;color:#ffd52a">0750216868</span> as your Zamtel number on the KYC page, then complete the selfie + ID upload.
            Hit <strong style="color:#e8f5e9">Clear</strong> below to wipe all records and start fresh.
        </p>
        <div id="demoTable" style="font-size:13px;color:#9e9e9e">Loading&#x2026;</div>
    </div>
</details>
</div>
</div>

<div class="c4a-screen">


<main class="c4a-auth-layout">


<!-- ======================================================
     LEFT SIDE
     ====================================================== -->

<section class="c4a-form-card">


    <!-- TOP -->

    <div class="c4a-top">

        <a
            href="/"
            class="c4a-back"
        >
            ← Back
        </a>


        <div class="c4a-secure">

            <span class="c4a-secure-dot"></span>

            Secure registration

        </div>

    </div>



    <!-- BRAND -->

    <div class="c4a-brand">

        <img
            src="assets/img/cash4africa-logo.png"
            alt="Cash4Africa Logo"
        >

        <div class="c4a-brand-name">

            <strong>
                Cash4Africa
            </strong>

            <small>
                International Digital Wallet
            </small>

        </div>

    </div>



    <!-- HEADING -->

    <div class="c4a-heading">

        <h1>
            Create your
            <span>
                wallet.
            </span>
        </h1>

        <p>
            Open a personal or business Cash4Africa account.
            Contact verification is completed before identity review.
        </p>

    </div>



    <!-- PROGRESS -->

    <div class="c4a-progress">


        <div class="c4a-progress-item active">

            <div class="c4a-progress-bar"></div>

            <div class="c4a-progress-label">
                <span>Account</span>
                <span>01</span>
            </div>

        </div>


        <div class="c4a-progress-item">

            <div class="c4a-progress-bar"></div>

            <div class="c4a-progress-label">
                <span>Verify</span>
                <span>02</span>
            </div>

        </div>


        <div class="c4a-progress-item">

            <div class="c4a-progress-bar"></div>

            <div class="c4a-progress-label">
                <span>KYC</span>
                <span>03</span>
            </div>

        </div>


        <div class="c4a-progress-item">

            <div class="c4a-progress-bar"></div>

            <div class="c4a-progress-label">
                <span>Wallet</span>
                <span>04</span>
            </div>

        </div>


    </div>



    <!-- FORM -->

    <form
        action="/signup"
        method="post"
        class="c4a-form"
        id="registerForm"
    >

        <input
            type="hidden"
            name="mode"
            value="signup"
        >


        
        @csrf
        @if($errors->any())
        <div style="background:#fff0f0;border:1px solid #f5c2c7;border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#842029">
            @foreach($errors->all() as $e)<p style="margin:4px 0">⚠ {{ $e }}</p>@endforeach
        </div>
        @endif
<div class="c4a-form-grid">


            <div class="c4a-field">

                <label for="firstName">
                    First name
                </label>

                <input
                    id="firstName"
                    name="first_name"
                    type="text"
                    value="{{ old('first_name', $draft['first_name'] ?? '') }}"
                    required
                    autocomplete="given-name"
                >

            </div>



            <div class="c4a-field">

                <label for="lastName">
                    Last name
                </label>

                <input
                    id="lastName"
                    name="last_name"
                    type="text"
                    value="{{ old('last_name', $draft['last_name'] ?? '') }}"
                    required
                    autocomplete="family-name"
                >

            </div>



            <div class="c4a-field">

                <label for="email">
                    Email address
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $draft['email'] ?? '') }}"
                    required
                    autocomplete="email"
                >

            </div>



            <div class="c4a-field">

                <label for="mobile">
                    Mobile number
                </label>

                <input
                    id="mobile"
                    name="mobile"
                    type="tel"
                    value="{{ old('mobile', $draft['mobile'] ?? '') }}"
                    required
                    autocomplete="tel"
                >

            </div>



            
            <div class="c4a-field-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;grid-column:1/-1">
<div class="c4a-field">

                <label for="country">
                    Country of residence
                </label>

                <select
                    id="country"
                    name="country"
                    required
                >
                    <option value="" disabled {{ old('country', $draft['country'] ?? '') === '' ? 'selected' : '' }}>Select country of residence…</option>
                    @foreach($countries as $co)
                    <option value="{{ $co->name }}" {{ old('country', $draft['country'] ?? '') === $co->name ? 'selected' : '' }}>{{ $co->flag_emoji }} {{ $co->name }}</option>
                    @endforeach
                </select>

            </div>

            <div class="c4a-field">

                <label for="residential_address">
                    Residential address
                </label>

                <textarea
                    id="residential_address"
                    name="residential_address"
                    rows="3"
                    placeholder="Street, city, state / province"
                    required
                    style="resize:vertical;min-height:88px"
                >{{ old('residential_address', $draft['residential_address'] ?? '') }}</textarea>

            </div>
            </div>



            

            

            

            <div class="c4a-field">

                <label for="accountType">
                    Account type
                </label>

                <select
                    id="accountType"
                    name="account_type"
                    required
                ><option value="" disabled {{ old('account_type', $draft['account_type'] ?? '') === '' ? 'selected' : '' }}>Select account type…</option>


                    <option {{ old('account_type', $draft['account_type'] ?? '') === 'Personal' ? 'selected' : '' }}>
                        Personal
                    </option>

                    <option {{ old('account_type', $draft['account_type'] ?? '') === 'Business / Merchant' ? 'selected' : '' }}>
                        Business / Merchant
                    </option>

                </select>

            </div>



            



            



            
            <div class="c4a-field-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;grid-column:1/-1">
<div class="c4a-field c4a-password-field">

                <label for="password">
                    Create password
                </label>


                <div class="c4a-password-wrap">

                    <input
                        id="password"
                        name="password"
                        type="password"
                        value=""
                        required
                        minlength="8"
                        autocomplete="new-password"
                        oninput="checkPasswordStrength()"
                    >

                    <button
                        type="button"
                        class="c4a-password-toggle"
                        id="passwordToggle"
                    >
                        Show
                    </button>

                </div>

                <div id="pw-reqs" style="margin-top:8px;font-size:12px;color:#6d786f">
                    <span id="req-len" style="display:flex;align-items:center;gap:5px">
                        <span id="req-len-icon">○</span> At least 8 characters
                    </span>
                    <span id="req-upper" style="display:flex;align-items:center;gap:5px;margin-top:3px">
                        <span id="req-upper-icon">○</span> One uppercase letter
                    </span>
                    <span id="req-num" style="display:flex;align-items:center;gap:5px;margin-top:3px">
                        <span id="req-num-icon">○</span> One number
                    </span>
                </div>

            </div>

            <div class="c4a-field c4a-password-field">

                <label for="password_confirmation">
                    Confirm password
                </label>

                <div class="c4a-password-wrap">

                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        oninput="checkPasswordMatch()"
                    >

                    <button
                        type="button"
                        class="c4a-password-toggle"
                        id="confirmToggle"
                    >
                        Show
                    </button>

                </div>

                <small id="pw-match-msg" style="display:none;margin-top:6px;color:#d50b0b">Passwords do not match</small>

            </div>
            </div>


        </div>



        <!-- TERMS -->

        <label class="c4a-terms">

            <input
                type="checkbox"
                name="terms"
               
                required
            >

            <span>
                I agree to the Terms, Privacy Notice and consent
                to identity verification, fraud-prevention and
                compliance checks applicable to my jurisdiction.
            </span>

        </label>



        <!-- SUBMIT -->

        <div class="c4a-submit-row">

            <button
                type="submit"
                class="c4a-submit"
                id="submitButton"
            >
                Next →
            </button>

            <button
                type="button"
                onclick="document.querySelectorAll('#registerForm input:not([type=hidden]):not([type=checkbox]), #registerForm select, #registerForm textarea').forEach(function(el){el.value=''; if(el.tagName==='SELECT'){el.selectedIndex=0;}}); document.querySelectorAll('#registerForm input[type=checkbox]').forEach(function(el){el.checked=false;});"
                style="height:54px;padding:0 22px;border:1.5px solid #d0ddd1;border-radius:14px;background:#fff;color:#536057;font-size:14px;font-weight:800;cursor:pointer;white-space:nowrap;transition:border-color .2s,color .2s"
                onmouseover="this.style.borderColor='#118c1c';this.style.color='#118c1c'"
                onmouseout="this.style.borderColor='#d0ddd1';this.style.color='#536057'"
            >
                Clear
            </button>

            <div class="c4a-login">

                Already registered?

                <a href="/login">
                    Login
                </a>

            </div>

        </div>


    </form>


</section>



<!-- ======================================================
     RIGHT SIDE
     ====================================================== -->

<section class="c4a-side">


    <div class="c4a-side-content">

        <div class="c4a-global">
            🌍 Built for Africa. Connected globally.
        </div>


        <h2>
            One wallet.
            <span>
                Multiple currencies.
            </span>
        </h2>


        <p class="c4a-side-intro">
            Manage local and international payments
            through one secure Cash4Africa account.
        </p>

    </div>







    <!-- CURRENCIES -->

    <div class="c4a-currencies">

        <div class="c4a-currency">
            <b>₦ NGN</b>
            <small>Nigeria</small>
        </div>

        <div class="c4a-currency">
            <b>$ USD</b>
            <small>Dollar</small>
        </div>

        <div class="c4a-currency">
            <b>£ GBP</b>
            <small>Pound</small>
        </div>

        <div class="c4a-currency">
            <b>€ EUR</b>
            <small>Euro</small>
        </div>

    </div>



    <!-- PROCESS -->

    <div class="c4a-process">

        <h3>
            Simple. Secure. Ready in four steps.
        </h3>


        <div class="c4a-process-grid">

            <div class="c4a-step">
                <b>1</b>
                Create
            </div>

            <div class="c4a-step">
                <b>2</b>
                Verify
            </div>

            <div class="c4a-step">
                <b>3</b>
                KYC/KYB
            </div>

            <div class="c4a-step">
                <b>4</b>
                Activate
            </div>

        </div>

    </div>


</section>


</main>


</div>



<script src="assets/js/app.js"></script>

<script>
/* =========================================================
   PASSWORD SHOW / HIDE
   ========================================================= */

(function(){

    function wireToggle(inputId, btnId) {
        var inp = document.getElementById(inputId);
        var btn = document.getElementById(btnId);
        if (!inp || !btn) return;
        btn.addEventListener('click', function(){
            var showing = inp.type === 'text';
            inp.type = showing ? 'password' : 'text';
            btn.textContent = showing ? 'Show' : 'Hide';
        });
    }

    wireToggle('password', 'passwordToggle');
    wireToggle('password_confirmation', 'confirmToggle');

})();


/* =========================================================
   WALLET BALANCE ANIMATION
   ========================================================= */

(function(){

    const element =
        document.getElementById(
            "animatedBalance"
        );


    if(!element){
        return;
    }


    const finalValue =
        2450750;


    const duration =
        1600;


    let startTime =
        null;


    function animate(
        timestamp
    ){

        if(!startTime){
            startTime =
                timestamp;
        }


        const progress =
            Math.min(
                (
                    timestamp -
                    startTime
                ) /
                duration,
                1
            );


        const eased =
            1 -
            Math.pow(
                1 - progress,
                3
            );


        const current =
            finalValue *
            eased;


        element.textContent =
            "₦ " +
            current.toLocaleString(
                "en-NG",
                {
                    minimumFractionDigits:2,
                    maximumFractionDigits:2
                }
            );


        if(
            progress <
            1
        ){

            window.requestAnimationFrame(
                animate
            );

        }

    }


    window.requestAnimationFrame(
        animate
    );

})();


/* =========================================================
   FORM ENTRANCE TRANSITION
   ========================================================= */

(function(){

    const fields =
        document.querySelectorAll(
            ".c4a-field"
        );


    fields.forEach(
        function(
            field,
            index
        ){

            field.style.opacity =
                "0";

            field.style.transform =
                "translateY(8px)";


            window.setTimeout(
                function(){

                    field.style.transition =
                        "opacity .35s ease, transform .35s ease";


                    field.style.opacity =
                        "1";

                    field.style.transform =
                        "translateY(0)";

                },
                100 +
                (
                    index *
                    45
                )
            );

        }
    );

})();


/* =========================================================
   SUBMIT TRANSITION
   ========================================================= */

(function(){

    const form =
        document.getElementById(
            "registerForm"
        );

    const button =
        document.getElementById(
            "submitButton"
        );


    if(
        form &&
        button
    ){

        form.addEventListener(
            "submit",
            function(){

                button.textContent =
                    "Preparing verification...";

                button.style.opacity =
                    ".8";

                button.style.pointerEvents =
                    "none";

            }
        );

    }

})();


/* =========================================================
   VIEWPORT HEIGHT FALLBACK
   Helps Chrome / Firefox / Edge / Safari
   ========================================================= */

(function(){

    function updateViewport(){

        const vh =
            window.innerHeight *
            0.01;


        document.documentElement
            .style
            .setProperty(
                "--c4-vh",
                vh + "px"
            );

    }


    updateViewport();


    window.addEventListener(
        "resize",
        updateViewport,
        {
            passive:true
        }
    );


    window.addEventListener(
        "orientationchange",
        updateViewport,
        {
            passive:true
        }
    );

})();

</script>



<script>
function checkPasswordStrength() {
    var pw  = document.getElementById('password').value;
    var len   = pw.length >= 8;
    var upper = /[A-Z]/.test(pw);
    var num   = /[0-9]/.test(pw);

    function setReq(id, iconId, met) {
        document.getElementById(iconId).textContent = met ? '✓' : '○';
        document.getElementById(id).style.color = met ? '#118c1c' : '#6d786f';
    }
    setReq('req-len',   'req-len-icon',   len);
    setReq('req-upper', 'req-upper-icon', upper);
    setReq('req-num',   'req-num-icon',   num);

    var valid = len && upper && num;
    document.getElementById('password').setCustomValidity(
        valid ? '' : 'Password must be at least 8 characters with one uppercase letter and one number.'
    );
    checkPasswordMatch();
}

function checkPasswordMatch() {
    var pw  = document.getElementById('password');
    var cpw = document.getElementById('password_confirmation');
    var msg = document.getElementById('pw-match-msg');
    if (cpw.value.length === 0) { msg.style.display='none'; return; }
    if (pw.value !== cpw.value) {
        msg.style.display = 'block';
        cpw.setCustomValidity('Passwords do not match');
    } else {
        msg.style.display = 'none';
        cpw.setCustomValidity('');
    }
}
</script>

<script>
/* =========================================================
   DEMO TESTING PANEL
   ========================================================= */
function loadDemoStatus() {
    document.getElementById('demoTable').innerHTML = '<div style="color:#6d786f;font-size:13px">Loading…</div>';
    fetch('/demo/nfs-status')
        .then(function(r){ return r.json(); })
        .then(function(data) {
            var rows = '';
            data.forEach(function(row) {
                var numCell = row.nfs_reference
                    ? '<td style="padding:10px 12px;font-family:monospace;font-size:13px;letter-spacing:0.5px;color:#ffd52a">' + row.nfs_reference + '</td>'
                    : '<td style="padding:10px 12px;color:#555;font-style:italic;font-size:12px">No test number</td>';
                var badge = row.in_use
                    ? '<span style="padding:4px 10px;border-radius:6px;background:#fde8e8;color:#a00;font-size:11px;font-weight:800">In Use</span>'
                    : '<span style="padding:4px 10px;border-radius:6px;background:#e8f5e9;color:#1b7e24;font-size:11px;font-weight:800">Free</span>';
                var action = (row.in_use && row.nfs_reference)
                    ? '<button onclick="clearDemo(\'' + row.nfs_reference + '\',this)" style="padding:6px 16px;background:#d50b0b;color:#fff;border:0;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer">Clear</button>'
                    : '<span style="color:#ccc;font-size:13px">&mdash;</span>';
                rows += '<tr style="border-bottom:1px solid #2a2a2a">'
                    + '<td style="padding:10px 12px;font-weight:800;color:#e8f5e9">' + row.institution + '</td>'
                    + numCell
                    + '<td style="padding:10px 12px;color:#aaa">' + row.expected_name + '</td>'
                    + '<td style="padding:10px 12px">' + badge + '</td>'
                    + '<td style="padding:10px 12px">' + action + '</td>'
                    + '</tr>';
            });
            document.getElementById('demoTable').innerHTML =
                '<table style="width:100%;border-collapse:collapse">'
                + '<thead><tr style="background:#222;border-bottom:2px solid #333">'
                + '<th style="padding:9px 12px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;color:#888;letter-spacing:0.4px">Institution</th>'
                + '<th style="padding:9px 12px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;color:#888;letter-spacing:0.4px">Account Number</th>'
                + '<th style="padding:9px 12px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;color:#888;letter-spacing:0.4px">Expected Name</th>'
                + '<th style="padding:9px 12px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;color:#888;letter-spacing:0.4px">Status</th>'
                + '<th style="padding:9px 12px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;color:#888;letter-spacing:0.4px">Action</th>'
                + '</tr></thead><tbody>' + rows + '</tbody></table>';
        })
        .catch(function() {
            document.getElementById('demoTable').innerHTML = '<p style="color:#a00;font-size:13px">Failed to load.</p>';
        });
}

function clearDemo(ref, btn) {
    btn.textContent = 'Clearing…';
    btn.disabled = true;
    var token = document.querySelector('[name=_token]');
    fetch('/demo/clear', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token ? token.value : '' },
        body: JSON.stringify({ nfs_reference: ref })
    })
    .then(function(r){ return r.json(); })
    .then(function(d) {
        if (d.success) {
            btn.textContent = '✓ Cleared';
            btn.style.background = '#118c1c';
            setTimeout(function(){ loadDemoStatus(); }, 1200);
        } else {
            btn.textContent = 'Error';
            btn.style.background = '#888';
            btn.disabled = false;
        }
    })
    .catch(function() { btn.textContent = 'Error'; btn.disabled = false; });
}

document.getElementById('demoDetails').addEventListener('toggle', function() {
    if (this.open) loadDemoStatus();
});
</script>
</body>
</html>