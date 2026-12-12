@extends('layouts.app')
@php $page = 'fx'; @endphp
@section('title','FX Exchange | Cash4Africa')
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
                    Foreign exchange
                </p>

                <h1>
                    Exchange currencies
                </h1>

            </div>


            <div class="topbar-actions">

                <span class="status-pill warn">
                    Indicative demo rates
                </span>

                <div class="avatar">
                    CL
                </div>

            </div>


        </header>



        <!-- =====================================================
             MAIN FX AREA
             ===================================================== -->

        <section class="content-grid equal">


            <!-- =================================================
                 FX QUOTE
                 ================================================= -->

            <article class="panel">


                <p class="eyebrow">
                    FX quote
                </p>


                <h3>
                    Convert within your wallet
                </h3>



                <!-- FROM / TO CURRENCY -->

                <div class="grid-2">


                    <div>

                        <label>
                            From
                        </label>

                        <select>

                            <option>
                                NGN • ₦1,850,000
                            </option>

                            <option>
                                USD • $4205
                            </option>

                            <option>
                                GHS • $2453
                            </option>
                            <option>
                                ZMW • ZK6051
                            </option>
                            <option>
                                C$ • C$4156
                            </option>
                             <option>
                                ZAR • R4156
                            </option>

                        </select>

                    </div>



                    <div>

                        <label>
                            To
                        </label>

                        <select>
                            <option>
                                NGN
                            </option>
                            <option>
                                USD
                            </option>

                            <option>
                                GHS
                            </option>

                            <option>
                                CAD
                            </option>

                            <option>
                                ZMW
                            </option>
                            <option>
                                ZAR
                            </option>

                        </select>

                    </div>


                </div>



                <!-- AMOUNT -->

                <label>
                    Amount to exchange
                </label>

                <input
                    type="number"
                    value="100000"
                >



                <!-- =================================================
                     FX QUOTE DETAILS
                     ================================================= -->

                <div class="receipt mt-18">


                    <div class="receipt-row">

                        <span>
                            Indicative rate
                        </span>

                        <b>
                            ₦1 = $0.00066
                        </b>

                    </div>



                    <div class="receipt-row">

                        <span>
                            Gross receive
                        </span>

                        <b>
                            $66.00
                        </b>

                    </div>



                    <div class="receipt-row">

                        <span>
                            FX spread / fee
                        </span>

                        <b>
                            $0.82
                        </b>

                    </div>



                    <div class="receipt-row">

                        <span>
                            You receive
                        </span>

                        <b>
                            $65.18
                        </b>

                    </div>



                    <div class="receipt-row">

                        <span>
                            Quote expires
                        </span>

                        <b>
                            00:28
                        </b>

                    </div>


                </div>



                <!-- CONFIRM EXCHANGE -->

                <button
                    class="btn btn-primary full mt-18"
                    type="button"
                    onclick="prototypeNotice(
                        'FX conversion confirmed. Both currency legs and fee would be posted as balanced ledger entries using the approved rate.'
                    )"
                >
                    Confirm exchange
                </button>



                <p
                    class="muted"
                    style="font-size:.75rem"
                >
                    Final rate, fee, source debit and target amount
                    are disclosed before confirmation.
                </p>


            </article>



            <!-- =================================================
                 LIVE WALLET VIEW
                 ================================================= -->

            <article class="panel">


                <p class="eyebrow">
                    Live wallet view
                </p>


                <h3>
                    Currency pockets
                </h3>



                <div class="action-list mt-18">


                    <!-- NGN -->

                    <div class="action-item">

                        <div>

                            <b>
                                🇳🇬 NGN
                            </b>

                            <small>
                                Nigerian Naira
                            </small>

                        </div>

                        <b>
                            ₦1,850,000
                        </b>

                    </div>



                    <!-- USD -->

                    <div class="action-item">

                        <div>

                            <b>
                                🇺🇸 USD
                            </b>

                            <small>
                                US Dollar
                            </small>

                        </div>

                        <b>
                            $420.00
                        </b>

                    </div>
                 <!-- ZMW -->

                    <div class="action-item">

                        <div>

                            <b>
                                ZK ZMW
                            </b>

                            <small>
                                Zambian Kwacha 
                            </small>

                        </div>

                        <b>
                            ZK820.00
                        </b>

                    </div>
                    <!-- RAN -->

                    <div class="action-item">

                        <div>

                            <b>
                                R ZAR
                            </b>

                            <small>
                                South African Rand 
                            </small>

                        </div>

                        <b>
                            R570.00
                        </b>

                    </div>           
                    
                    <!--  Cedi  -->

                    <div class="action-item">

                        <div>
                            <b>
                                C GHS
                            </b>
                            <small>
                                Ghanaian Cedi 
                            </small>

                        </div>

                        <b>
                            C570.00
                        </b>

                    </div>
                    <!-- GBP -->
                     <!--Canadian -->

                    <div class="action-item">

                        <div>
                            <b>
                                C$ CAD
                            </b>
                            <small>
                                Canadian Dollar 
                            </small>

                        </div>

                        <b>
                            C$170.00
                        </b>

                    </div>
                    <!-- GBP -->

                    <div class="action-item">

                        <div>

                            <b>
                                🇬🇧 GBP
                            </b>

                            <small>
                                British Pound
                            </small>

                        </div>

                        <b>
                            £105.00
                        </b>

                    </div>



                    <!-- EUR -->

                    <div class="action-item">

                        <div>

                            <b>
                                🇪🇺 EUR
                            </b>

                            <small>
                                Euro
                            </small>

                        </div>

                        <b>
                            €87.50
                        </b>

                    </div>


                </div>



                <a
                    class="btn btn-secondary full mt-18"
                    href="/personal-wallet"
                >
                    Personal Wallet
                </a>


            </article>


        </section>



        <!-- =====================================================
             RECENT FX ACTIVITY
             ===================================================== -->

        <section class="panel mt-18">


            <div class="panel-head">


                <div>

                    <p class="eyebrow">
                        Recent quotes
                    </p>

                    <h3>
                        FX activity
                    </h3>

                </div>


            </div>



            <div class="table-wrap">


                <table class="data-table">


                    <thead>

                        <tr>

                            <th>
                                Reference
                            </th>

                            <th>
                                Pair
                            </th>

                            <th>
                                Source
                            </th>

                            <th>
                                Rate
                            </th>

                            <th>
                                Fee
                            </th>

                            <th>
                                Target
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                        <!-- FX TRANSACTION 1 -->

                        <tr>

                            <td>
                                FX-8821
                            </td>

                            <td>
                                NGN/USD
                            </td>

                            <td>
                                ₦150,000
                            </td>

                            <td>
                                0.00066
                            </td>

                            <td>
                                $1.23
                            </td>

                            <td>
                                $97.77
                            </td>

                            <td>

                                <span class="tag success">
                                    Completed
                                </span>

                            </td>

                        </tr>



                        <!-- FX TRANSACTION 2 -->

                        <tr>

                            <td>
                                FX-8784
                            </td>

                            <td>
                                USD/GBP
                            </td>

                            <td>
                                $100
                            </td>

                            <td>
                                0.742
                            </td>

                            <td>
                                £0.93
                            </td>

                            <td>
                                £73.27
                            </td>

                            <td>

                                <span class="tag success">
                                    Completed
                                </span>

                            </td>

                        </tr>


                    </tbody>


                </table>


            </div>


        </section>
@endsection
