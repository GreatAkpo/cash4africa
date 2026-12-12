@extends('layouts.app')
@php $page = 'receive'; @endphp
@section('title','Receive | Cash4Africa')
@section('content')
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
                    Incoming payments
                </p>

                <h1>
                    Receive money
                </h1>

            </div>


            <div class="topbar-actions">

                <div class="avatar">
                    CL
                </div>

            </div>

        </header>



        <!-- =====================================================
             RECEIVE MONEY OPTIONS
             ===================================================== -->

        <section class="content-grid equal">


            <!-- =================================================
                 CASH4AFRICA WALLET
                 ================================================= -->

            <article class="panel">

                <p class="eyebrow">
                    Cash4Africa wallet
                </p>

                <h3>
                    Share your wallet details
                </h3>



                <!-- CURRENCY -->

                <label>
                    Currency
                </label>

                <select>

                    <option>
                        NGN
                    </option>

                    <option>
                        USD
                    </option>

                    <option>
                        CAD
                    </option>

                    <option>
                        GHS
                    </option>
                    <option>
                        ZMW
                    </option>
                    <option>
                        ZAR
                    </option>

                </select>



                <!-- WALLET ID -->

                <div class="wallet-id">

                    <small>
                        Wallet ID
                    </small>

                    <strong>
                        C4A-NG-883920
                    </strong>

                </div>



                <!-- ACCOUNT NAME -->

                <div class="wallet-id">

                    <small>
                        Account name
                    </small>

                    <strong>
                        CHARLES LUPER
                    </strong>

                </div>



                <!-- QR CODE AREA -->

                <div class="qr-box"></div>



                <!-- ACTION BUTTONS -->

                <div class="grid-2">

                    <button
                        class="btn btn-primary"
                        type="button"
                        onclick="copyText('C4A-NG-883920')"
                    >
                        Copy wallet ID
                    </button>


                    <button
                        class="btn btn-secondary"
                        type="button"
                        onclick="prototypeNotice('A secure payment link would be generated with optional amount and expiry.')"
                    >
                        Create payment link
                    </button>

                </div>

            </article>



            <!-- =================================================
                 BANK RECEIPT DETAILS
                 ================================================= -->

            <article class="panel">

                <p class="eyebrow">
                    Bank receipt details
                </p>

                <h3>
                    Receive by local account
                </h3>



                <!-- BANK -->

                <div class="wallet-id">

                    <small>
                        Bank
                    </small>

                    <strong>
                        Cash4Africa Partner Bank
                    </strong>

                </div>



                <!-- VIRTUAL ACCOUNT -->

                <div class="wallet-id">

                    <small>
                        Virtual account
                    </small>

                    <strong>
                        0234 8839 20
                    </strong>

                </div>



                <!-- BENEFICIARY -->

                <div class="wallet-id">

                    <small>
                        Beneficiary
                    </small>

                    <strong>
                        Cash4Africa / Charles Luper
                    </strong>

                </div>



                <!-- RECONCILIATION NOTICE -->

                <div class="notice info mt-18">

                    Incoming bank credits are matched by unique
                    reference before wallet posting.

                    Unmatched credits enter reconciliation review.

                </div>



                <!-- COPY BANK DETAILS -->

                <button
                    class="btn btn-secondary full mt-18"
                    type="button"
                    onclick="prototypeNotice('Account details copied. Production setup may use country-specific partner banks.')"
                >
                    Copy bank details
                </button>

            </article>

        </section>



        <!-- =====================================================
             RECENT RECEIPTS
             ===================================================== -->

        <section class="panel mt-18">


            <div class="panel-head">


                <div>

                    <p class="eyebrow">
                        Incoming activity
                    </p>

                    <h3>
                        Recent receipts
                    </h3>

                </div>


                <a href="/transactions">
                    Transaction history
                </a>


            </div>



            <!-- =================================================
                 TRANSACTION TABLE
                 ================================================= -->

            <div class="table-wrap">


                <table class="data-table">


                    <thead>

                        <tr>

                            <th>
                                Date
                            </th>

                            <th>
                                Sender
                            </th>

                            <th>
                                Method
                            </th>

                            <th>
                                Reference
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                        <!-- RECEIPT 1 -->

                        <tr>

                            <td>
                                25 Aug 2026
                            </td>

                            <td>
                                Amina Yusuf
                            </td>

                            <td>
                                Wallet
                            </td>

                            <td>
                                C4A-TXN-8831
                            </td>

                            <td>
                                ₦250,000
                            </td>

                            <td>

                                <span class="tag success">
                                    Success
                                </span>

                            </td>

                        </tr>



                        <!-- RECEIPT 2 -->

                        <tr>

                            <td>
                                22 Aug 2026
                            </td>

                            <td>
                                G-Luper Tech
                            </td>

                            <td>
                                Bank credit
                            </td>

                            <td>
                                BNK-771021
                            </td>

                            <td>
                                ₦550,000
                            </td>

                            <td>

                                <span class="tag success">
                                    Matched
                                </span>

                            </td>

                        </tr>


                    </tbody>


                </table>


            </div>


        </section>
@endsection
