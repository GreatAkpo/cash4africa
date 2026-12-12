@extends('layouts.app')
@php $page = 'overview'; @endphp
@section('title','Dashboard | Cash4Africa')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div>
        <p class="eyebrow">Customer wallet</p>
        <h1>{{ $greet }}, {{ $customer->first_name }}</h1>
    </div>
    <div class="topbar-actions">
        <span class="status-pill">{{ $customer->isApproved() ? '✓ Verified • Tier 3' : 'Pending verification' }}</span>
        <a class="icon-btn" href="/notifications">◉</a>
        <div class="avatar">{{ $customer->initials }}</div>
    </div>
</header>

@if(session('success'))
<div class="flow-banner"><div>✅</div><div><b>{{ session('success') }}</b></div></div>
@endif

<section class="balance-card">
    <div>
        <p>Total portfolio balance</p>
        <h2>₦ {{ number_format($balances->firstWhere('currency','NGN')?->available_balance ?? 0, 2) }}</h2>
        <span>≈ ${{ number_format($balances->firstWhere('currency','USD')?->available_balance ?? 0, 2) }} USD • {{ $balances->count() }} wallets</span>
    </div>
    <div class="balance-actions">
        <a class="accent" href="/fund">＋ Add money</a>
        <a href="/send">↗ Send</a>
        <a href="/receive">↙ Receive</a>
        <a href="/withdraw">⇣ Withdraw</a>
    </div>
</section>

<section class="quick-actions">
    <a class="quick-action" href="/send"><div class="qa-icon">↗</div><strong>Send</strong><small>Wallet or bank</small></a>
    <a class="quick-action" href="/receive"><div class="qa-icon">↙</div><strong>Receive</strong><small>Account & link</small></a>
    <a class="quick-action" href="/payments"><div class="qa-icon">▣</div><strong>Pay</strong><small>Bills & wallet payments</small></a>
    <a class="quick-action" href="/fx"><div class="qa-icon">⇄</div><strong>Exchange</strong><small>Multi-currency FX</small></a>
    <a class="quick-action" href="/beneficiaries"><div class="qa-icon">◎</div><strong>Beneficiaries</strong><small>Saved recipients</small></a>
    <a class="quick-action" href="/transactions"><div class="qa-icon">≡</div><strong>History</strong><small>Receipts & status</small></a>
</section>

<section class="currency-grid">
    @foreach($balances as $b)
    <article class="currency-card">
        <span class="flag">{{ $b->flag }}</span>
        <h3>{{ $b->currency }} Wallet</h3>
        <strong>{{ $b->symbol }}{{ number_format($b->available_balance,2) }}</strong>
        <small>Available • {{ $b->symbol }}{{ number_format($b->pending_balance,2) }} pending</small>
    </article>
    @endforeach
    @if($balances->isEmpty())
    <article class="currency-card"><p>No wallet balances yet.</p></article>
    @endif
</section>

<section class="content-grid mt-18">
    <article class="panel">
        <div class="panel-head"><div><p class="eyebrow">Activity</p><h3>Recent transactions</h3></div><a href="/transactions">View all</a></div>
        @forelse($txns as $t)
        <div class="transaction">
            <div class="tx-icon {{ $t->direction === 'credit' ? 'in' : 'out' }}">{{ $t->direction === 'credit' ? '↙' : '↗' }}</div>
            <div><strong>{{ ucwords(str_replace('_',' ',$t->type)) }}</strong><small>{{ $t->ref }}</small></div>
            <div class="amount {{ $t->direction === 'credit' ? 'positive' : 'negative' }}">
                {{ $t->direction === 'credit' ? '+' : '−' }} {{ $t->currency }} {{ number_format($t->amount,2) }}
            </div>
        </div>
        @empty
        <p class="muted" style="padding:20px;text-align:center">No transactions yet.</p>
        @endforelse
    </article>
    <article class="panel">
        <div class="panel-head"><div><p class="eyebrow">FX facility</p><h3>Exchange preview</h3></div><a href="/fx">Open FX</a></div>
        <label>Amount (NGN)</label>
        <input id="fxAmount" value="100000" oninput="calcFx()">
        <label>Convert NGN to</label>
        <select id="fxCurrency" onchange="calcFx()">
            <option data-rate="0.00066">USD</option>
            <option data-rate="0.00049">GBP</option>
            <option data-rate="0.00057">EUR</option>
        </select>
        <div class="exchange-result"><span>Estimated receive</span><strong id="fxResult">65.18</strong></div>
        <p class="muted" style="font-size:.75rem">Indicative rate. Final rate and fees shown before confirmation.</p>
    </article>
</section>
@endsection
