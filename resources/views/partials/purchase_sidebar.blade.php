<aside class="sidebar">
    <div class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img">
        <span class="logo-text">T.P Depot</span>
    </div>
    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
        @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
        <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
        <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}"><span class="nav-ic">📥</span> Purchases</a>
        <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><span class="nav-ic">🚚</span> Suppliers</a>
        @endif
        @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
        <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales</a>
        <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> Customers</a>
        @endif
        @if (auth()->user()->isAdmin())
        <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
        <div class="nav-section">ADMIN CONTROL</div>
        <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> Settings</a>
        @endif
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit" class="logout-btn">⏻ Logout</button>
    </form>
</aside>
