@extends('layouts.admin')
@php $page = 'admin'; @endphp
@section('title','Admin | Cash4Africa')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div><p class="eyebrow">Operations control centre</p><h1>Admin dashboard</h1></div>
    <div class="topbar-actions"><div class="avatar">AD</div></div>
</header>
<div class="admin-strip">
    <div class="metric"><span>Customers</span><strong>{{ number_format($stats['customers']) }}</strong></div>
    <div class="metric"><span>KYC approved</span><strong>{{ number_format($stats['approved']) }}</strong></div>
    <div class="metric"><span>Active wallets</span><strong>{{ number_format($stats['wallets']) }}</strong></div>
    <div class="metric"><span>Transactions</span><strong>{{ number_format($stats['transactions']) }}</strong></div>
</div>
<section class="content-grid equal mt-18">
    <article class="panel"><p class="eyebrow">Quick links</p><h3>Operations</h3>
        <div class="action-list mt-18">
            <a class="action-item" href="/admin/customers"><div><b>Customers</b><small>Manage accounts & KYC</small></div></a>
            <a class="action-item" href="/admin/transactions"><div><b>Transactions</b><small>Review & investigate</small></div></a>
            <a class="action-item" href="/admin/compliance"><div><b>Compliance</b><small>KYC / KYB cases</small></div></a>
            <a class="action-item" href="/admin/risk"><div><b>Risk & Fraud</b><small>Alerts and rules</small></div></a>
            <a class="action-item" href="/admin/ledger"><div><b>Ledger</b><small>Double-entry records</small></div></a>
            <a class="action-item" href="/admin/settlement"><div><b>Settlement</b><small>Maker-checker</small></div></a>
        </div>
    </article>
</section>
@endsection
