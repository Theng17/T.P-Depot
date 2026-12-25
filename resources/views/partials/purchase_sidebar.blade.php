<aside class="sidebar">
    <div class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img">
        <span class="logo-text">T.P Depot</span>
    </div>
    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
        @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
        <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
        <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}"><span class="nav-ic">📥</span> ការទិញចូល</a>
        <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
        @endif
        @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
        <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
        <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
        @endif
        @if (auth()->user()->isAdmin())
        <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៏</a>
        <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
        <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> ការកំណត់</a>
        @endif
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit" class="logout-btn">⏻ ចាកចេញ</button>
    </form>
</aside>
