@extends('layouts.admin')
@php $page = 'admin-customers'; @endphp
@section('title','Customers | Cash4Africa Admin')
@section('content')
<header class="topbar">
    <button class="menu" onclick="toggleSidebar()">☰</button>
    <div><p class="eyebrow">Account management</p><h1>Customers</h1></div>
    <div class="topbar-actions"><div class="avatar">AD</div></div>
</header>
<section class="panel">
    <div class="panel-head">
        <div><p class="eyebrow">All customers</p><h3>Registered accounts</h3></div>
        <div class="searchbar"><input id="custSearch" placeholder="Search name or email..." oninput="filterTable('custSearch','custTable')"></div>
    </div>
    <div class="table-wrap">
        <table class="data-table" id="custTable">
            <thead><tr><th>Name</th><th>Reference</th><th>Type</th><th>Email</th><th>Country</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($customers as $c)
            <tr>
                <td>{{ $c->first_name }} {{ $c->last_name }}</td>
                <td>{{ $c->customer_reference }}</td>
                <td>{{ ucfirst($c->account_type) }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->country_code }}</td>
                <td>
                    @if($c->registration_status === 'approved') <span class="tag success">KYC Approved</span>
                    @elseif($c->registration_status === 'suspended') <span class="tag danger">Suspended</span>
                    @else <span class="tag pending">{{ ucfirst(str_replace('_',' ',$c->registration_status)) }}</span>
                    @endif
                </td>
                <td><button class="mini-btn" onclick="prototypeNotice('Customer {{ $c->customer_reference }} – admin actions.')">Review</button></td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:28px;color:#888">No customers yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
