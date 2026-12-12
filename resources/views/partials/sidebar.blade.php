<?php
$isAdmin = isset($isAdmin) && $isAdmin;
$isAdminArea = $isAdmin;
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <a class="brand-logo-lockup" href="<?= $isAdminArea ? 'admin.php' : 'dashboard.php' ?>">
            <img src="assets/img/cash4africa-logo.png" alt="Cash4Africa">
        </a>
    </div>

    <nav>
        @if(isset($isAdmin) && $isAdmin)

            <div class="sidebar-section">Administration</div>
            <a class="{{ ($page ?? '') === 'admin' ? 'active' : '' }}" href="/admin"><span>▤</span>Admin dashboard</a>
            <a class="{{ ($page ?? '') === 'admin-customers' ? 'active' : '' }}" href="/admin/customers"><span>♙</span>Customers</a>
            <a class="{{ ($page ?? '') === 'admin-wallets' ? 'active' : '' }}" href="//admin"><span>◈</span>Wallets</a>
            <a class="{{ ($page ?? '') === 'admin-transactions' ? 'active' : '' }}" href="/admin/transactions"><span>≡</span>Transactions</a>

            <div class="sidebar-section">Compliance & risk</div>
            <a class="{{ ($page ?? '') === 'compliance' ? 'active' : '' }}" href="/compliance"><span>✓</span>KYC / compliance</a>
            <a class="{{ ($page ?? '') === 'risk' ? 'active' : '' }}" href="/risk"><span>!</span>Risk & fraud</a>

            <div class="sidebar-section">Money operations</div>
            <a class="{{ ($page ?? '') === 'funding-admin' ? 'active' : '' }}" href="/funding/admin"><span>🏦</span>Funding</a>
            <a class="{{ ($page ?? '') === 'orders' ? 'active' : '' }}" href="/orders"><span>◫</span>Payment states</a>
            <a class="{{ ($page ?? '') === 'fx-admin' ? 'active' : '' }}" href="/fx/admin"><span>¤</span>FX control</a>
            <a class="{{ ($page ?? '') === 'ledger' ? 'active' : '' }}" href="/ledger"><span>≜</span>Ledger</a>
            <a class="{{ ($page ?? '') === 'reconciliation' ? 'active' : '' }}" href="/reconciliation"><span>✓</span>Reconciliation</a>
            <a class="{{ ($page ?? '') === 'settlement' ? 'active' : '' }}" href="/settlement"><span>⇆</span>Settlement</a>

            <div class="sidebar-section">Governance</div>
            <a class="{{ ($page ?? '') === 'reports' ? 'active' : '' }}" href="/reports"><span>▥</span>Reports</a>
            <a class="{{ ($page ?? '') === 'users-roles' ? 'active' : '' }}" href="/users/roles"><span>♟</span>Users & roles</a>
            <a class="{{ ($page ?? '') === 'audit' ? 'active' : '' }}" href="/audit"><span>◌</span>Audit trail</a>
            <a class="{{ ($page ?? '') === 'admin-settings' ? 'active' : '' }}" href="/admin/settings"><span>⚙</span>System settings</a>

            <div class="sidebar-section">Switch workspace</div>
            <a href="/dashboard"><span>←</span>Customer dashboard</a>

        @else

            <div class="sidebar-section">Customer wallet</div>
            <a class="{{ ($page ?? '') === 'overview' ? 'active' : '' }}" href="/dashboard"><span>⌂</span>Overview</a>
            <a class="{{ ($page ?? '') === 'personal-wallet' ? 'active' : '' }}" href="/personal/wallet"><span>◈</span>Personal Wallet</a>
            <a class="{{ ($page ?? '') === 'send' ? 'active' : '' }}" href="/send"><span>↗</span>Send money</a>
            <a class="{{ ($page ?? '') === 'receive' ? 'active' : '' }}" href="/receive"><span>↙</span>Receive money</a>
            <a class="{{ ($page ?? '') === 'fund' ? 'active' : '' }}" href="/fund"><span>＋</span>Add money</a>
            <a class="{{ ($page ?? '') === 'withdraw' ? 'active' : '' }}" href="/withdraw"><span>⇣</span>Withdraw</a>
            <a class="{{ ($page ?? '') === 'payments' ? 'active' : '' }}" href="/payments"><span>▣</span>Pay & bills</a>
            <a class="{{ ($page ?? '') === 'fx' ? 'active' : '' }}" href="/fx"><span>⇄</span>Exchange</a>
            <a class="{{ ($page ?? '') === 'transactions' ? 'active' : '' }}" href="/transactions"><span>≡</span>Transactions</a>
            <a class="{{ ($page ?? '') === 'beneficiaries' ? 'active' : '' }}" href="/beneficiaries"><span>◎</span>Beneficiaries</a>

            <div class="sidebar-section">Account & support</div>
            <a class="{{ ($page ?? '') === 'notifications' ? 'active' : '' }}" href="/notifications"><span>◉</span>Notifications</a>
            <a class="{{ ($page ?? '') === 'disputes' ? 'active' : '' }}" href="/disputes"><span>⚑</span>Disputes</a>
            <a class="{{ ($page ?? '') === 'support' ? 'active' : '' }}" href="/support"><span>?</span>Help & support</a>
            <a class="{{ ($page ?? '') === 'profile' ? 'active' : '' }}" href="/profile"><span>⚙</span>Profile & security</a>

            <div class="sidebar-section">Administration</div>
            <a href="/admin"><span>▤</span>Admin dashboard</a>

        @endif
    </nav>

    <?php include __DIR__ . '/account-requirements.php'; ?>

    <div class="sidebar-footer">
        @if(isset($isAdmin) && $isAdmin)
            <div class="sidebar-user">
                <div class="avatar">AD</div>
                <div><b>Administrator</b><small>System administrator</small></div>
            </div>
        @else
            <div class="sidebar-user">
                <div class="avatar">CL</div>
                <div><b>Charles Luper</b><small>Verified • Tier 3</small></div>
            </div>
        @endif
        <a class="logout" href="/index">↪ Sign out</a>
    </div>
</aside>

<form id="logout-form" action="/logout" method="POST" style="display:none">
    @csrf
</form>
