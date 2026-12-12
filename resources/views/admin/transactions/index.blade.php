@extends('layouts.admin')
@php $page = 'admin-transactions'; @endphp
@section('title','Transactions | Cash4Africa Admin')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div><p class="eyebrow">Transaction management</p><h1>All transactions</h1></div>
    <div class="topbar-actions"><div class="avatar">AD</div></div>
</header>
<section class="panel">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Reference</th><th>Wallet</th><th>Type</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($transactions as $t)
            @php
                $sym = ['NGN'=>'₦','USD'=>'$','GBP'=>'£','EUR'=>'€'][$t->currency] ?? ($t->currency.' ');
                $date = \Carbon\Carbon::parse($t->created_at)->format('d M Y');
            @endphp
            <tr>
                <td>{{ $t->transaction_reference }}</td>
                <td>WLT-{{ $t->wallet_id }}</td>
                <td>{{ ucwords(str_replace('_',' ',$t->business_type)) }}</td>
                <td>{{ $sym }}{{ number_format($t->amount,2) }}</td>
                <td><span class="tag {{ $t->status==='posted'?'success':($t->status==='reversed'?'danger':'pending') }}">{{ strtoupper($t->status) }}</span></td>
                <td>{{ $date }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:28px;color:#888">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
