@extends('layouts.app')
@php $page = 'personal-wallet'; @endphp
@section('title','Personal Wallet | Cash4Africa')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div><p class="eyebrow">Your wallets</p><h1>Personal Wallet</h1></div>
    <div class="topbar-actions">
        <span class="status-pill">{{ $customer?->isApproved() ? '✓ Active' : 'Pending' }}</span>
        <div class="avatar">{{ $customer?->initials }}</div>
    </div>
</header>
<section class="currency-grid">
@foreach($balances as $b)
<article class="currency-card" style="cursor:pointer" onclick="prototypeNotice('{{ $b->name }} wallet details.')">
    <span class="flag">{{ $b->flag }}</span>
    <h3>{{ $b->currency }} Wallet</h3>
    <strong>{{ $b->symbol }}{{ number_format($b->available_balance,2) }}</strong>
    <small>Available</small>
    <div style="margin-top:8px;font-size:.8rem;color:#6d786f">
        Pending: {{ $b->symbol }}{{ number_format($b->pending_balance,2) }}<br>
        Ledger:  {{ $b->symbol }}{{ number_format($b->ledger_balance,2) }}
    </div>
    <div class="card-actions mt-18">
        <a class="btn btn-secondary" href="/send" style="font-size:.8rem;padding:8px 14px">Send</a>
        <a class="btn btn-primary"   href="/fund" style="font-size:.8rem;padding:8px 14px">Add</a>
    </div>
</article>
@endforeach
@if($balances->isEmpty())
<p style="padding:40px;text-align:center;color:#888">No wallet balances. Complete KYC to activate.</p>
@endif
</section>
@endsection
