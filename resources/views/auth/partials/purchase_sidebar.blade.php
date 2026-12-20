<aside class="sidebar">
    <div class="logo"><div class="logo-mark">D</div><span class="logo-text">DEPOT</span></div>
    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
        <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
        <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
        <a href="{{ route('purchases.index') }}" class="nav-item active"><span class="nav-ic">📥</span> Purchases</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales (POS)</a>
            <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> Customers</a>
            <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
            <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> Settings</a>
        @endif
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit" class="logout-btn">⏻ Logout</button>
    </form>
</aside>