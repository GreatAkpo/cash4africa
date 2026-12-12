@extends('layouts.app')
@php $page = 'transactions'; @endphp
@section('title','Transactions | Cash4Africa')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div><p class="eyebrow">Immutable references & receipts</p><h1>Transactions</h1></div>
    <div class="topbar-actions"><div class="avatar">{{ auth()->user()->customer?->initials }}</div></div>
</header>
<section class="panel">
    <div class="panel-head">
        <div><p class="eyebrow">Wallet activity</p><h3>Search and filter</h3></div>
        <div class="searchbar">
            <input id="txSearch" placeholder="Search reference..." oninput="filterTable('txSearch','txTable')">
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table" id="txTable">
            <thead><tr><th>Date</th><th>Reference</th><th>Type</th><th>Amount</th><th>Status</th><th>Receipt</th></tr></thead>
            <tbody>
            @forelse($txns as $t)
            @php
                $sym   = ['NGN'=>'₦','USD'=>'$','GBP'=>'£','EUR'=>'€'][$t->currency] ?? ($t->currency.' ');
                $sign  = $t->direction === 'credit' ? '+' : '−';
                $cls   = $t->direction === 'credit' ? 'positive' : 'negative';
                $date  = \Carbon\Carbon::parse($t->created_at)->format('d M Y');
            @endphp
            <tr>
                <td>{{ $date }}</td>
                <td>{{ $t->ref }}</td>
                <td>{{ ucwords(str_replace('_',' ',$t->btype)) }}</td>
                <td class="{{ $cls }}">{{ $sign }}{{ $sym }}{{ number_format($t->amount,2) }}</td>
                <td><span class="tag {{ $t->status==='posted'?'success':($t->status==='reversed'?'danger':'pending') }}">{{ strtoupper($t->status) }}</span></td>
                <td><button class="mini-btn" onclick="showReceipt('{{ $t->ref }}')">View</button></td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:28px;color:#888">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
@push('modals')
<div class="modal" id="receiptModal">
    <div class="modal-card">
        <button class="close" onclick="closeModal('receiptModal')">×</button>
        <p class="eyebrow">Receipt</p><h2>Transaction details</h2>
        <div class="receipt">
            <div class="receipt-row"><span>Reference</span><b id="receiptRef">—</b></div>
            <div class="receipt-row"><span>Status</span><b>POSTED</b></div>
            <div class="receipt-row"><span>Date</span><b>{{ now()->format('d M Y H:i') }}</b></div>
        </div>
    </div>
</div>
@endpush
