@extends('layouts.app')
@php $page = 'send'; @endphp
@section('title','Send Money | Cash4Africa')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- =====================================================
             TOP BAR
             ===================================================== -->

        <header class="topbar">

            <button
                class="menu"
                type="button"
                onclick="toggleSidebar()"
            >
                ☰
            </button>


            <div>

                <p class="eyebrow">
                    Money transfer
                </p>

                <h1>
                    Send money
                </h1>

            </div>


            <div class="topbar-actions">

                <span class="status-pill">
                    MFA protected
                </span>

                <div class="avatar">
                    CL
                </div>

            </div>

        </header>



        <!-- =====================================================
             MAIN CONTENT
             ===================================================== -->

        <section class="content-grid equal">


            <!-- =================================================
                 NEW TRANSFER
                 ================================================= -->

            <article class="panel">

                <p class="eyebrow">
                    New transfer
                </p>

                <h3>
                    Recipient and amount
                </h3>


                <!-- TRANSFER ROUTE -->

                <label>
                    Transfer route
                </label>

                <select id="transferRoute">

                    <option value="wallet">
                        Cash4Africa wallet
                    </option>

                </select>



                <!-- RECIPIENT -->

                <label>
                    Recipient
                </label>

                <select
                    id="recipientSelect"
                    onchange="handleRecipientChange()"
                >

                    <option
                        value=""
                        selected
                        disabled
                    >
                        Select recipient
                    </option>

                    <option
                        value="amina"
                        data-name="Amina Yusuf"
                        data-account="C4A-NG-509811"
                        data-currency="NGN"
                    >
                        Amina Yusuf • C4A-NG-509811
                    </option>

                    <option
                        value="samuel"
                        data-name="Samuel Ade"
                        data-account="C4A-NG-4302"
                        data-currency="NGN"
                    >
                        Samuel Ade • C4A-NG-4302
                    </option>

                    <option
                        value="add_new"
                    >
                        + Add new beneficiary
                    </option>

                </select>



                <!-- CURRENCY AND AMOUNT -->

                <div class="grid-2">

                    <div>

                        <label>
                            Send currency
                        </label>

                        <select id="sendCurrency">

                            <option value="NGN">
                                NGN
                            </option>

                            <option value="USD">
                                USD
                            </option>

                            <option value="ZAR">
                                ZAR
                            </option>

                            <option value="CAD">
                                CAD
                            </option>

                            <option value="GHS">
                                GHS
                            </option>

                            <option value="ZMW">
                                ZMW
                            </option>

                            <option value="CAD">
                                CAD
                            </option>

                        </select>

                    </div>


                    <div>

                        <label>
                            Amount
                        </label>

                        <input
                            id="sendAmount"
                            type="number"
                            min="1"
                            step="0.01"
                            placeholder="Enter amount"
                        >

                    </div>

                </div>



                <!-- PURPOSE -->

                <label>
                    Purpose / narration
                </label>

                <input
                    id="sendNarration"
                    type="text"
                    placeholder="e.g. Family support"
                >



                <!-- SECURITY NOTICE -->

                <div class="notice info mt-18">

                    Recipient, wallet status, account tier,
                    transaction/velocity limits, sanctions and
                    fraud rules are checked before execution.

                </div>



                <!-- REVIEW BUTTON -->

                <button
                    class="btn btn-primary full mt-18"
                    type="button"
                    onclick="reviewTransfer()"
                >
                    Review transfer
                </button>

            </article>



            <!-- =================================================
                 SAVED RECIPIENTS
                 ================================================= -->

            <article class="panel">

                <p class="eyebrow">
                    Saved recipients
                </p>

                <h3>
                    Quick send
                </h3>


                <div
                    class="action-list mt-18"
                    id="beneficiaryList"
                >


                    <!-- AMINA -->

                    <div
                        class="action-item"
                        id="quick-amina"
                    >

                        <div>

                            <b>
                                AY • Amina Yusuf
                            </b>

                            <small>
                                Cash4Africa • NGN • C4A-NG-509811
                            </small>

                        </div>

                        <button
                            class="mini-btn"
                            type="button"
                            onclick="selectBeneficiary('amina')"
                        >
                            Select
                        </button>

                    </div>



                    <!-- SAMUEL -->

                    <div
                        class="action-item"
                        id="quick-samuel"
                    >

                        <div>

                            <b>
                                SA • Samuel Ade
                            </b>

                            <small>
                                Cash4Africa • NGN • C4A-NG-4302
                            </small>

                        </div>

                        <button
                            class="mini-btn"
                            type="button"
                            onclick="selectBeneficiary('samuel')"
                        >
                            Select
                        </button>

                    </div>

                </div>



                <!-- ADD BENEFICIARY BUTTON -->

                <button
                    class="btn btn-primary full mt-18"
                    type="button"
                    onclick="openAddBeneficiaryModal()"
                >
                    + Add beneficiary
                </button>



                <a
                    class="btn btn-secondary full mt-18"
                    href="beneficiaries.php"
                >
                    Manage beneficiaries
                </a>

            </article>


        </section>
@endsection
