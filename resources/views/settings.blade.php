<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Settings — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>
    <div class="layout">

        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="logo">
                <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img">
                <span class="logo-text">T.P Depot</span>
            </div>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> Dashboard</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> Purchases</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> Customers</a>
                @endif
                @if (auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
                <div class="nav-section">ADMIN CONTROL</div>
                <a href="{{ route('settings.index') }}" class="nav-item active"><span class="nav-ic">⚙</span>
                    Settings</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit" class="logout-btn">⏻ Logout</button>
            </form>
        </aside>

        {{-- Main --}}
        <main class="main">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            <header class="page-head">
                <h1 class="page-title">Settings</h1>
                <p class="page-sub">គ្រប់គ្រងអ្នកប្រើប្រាស់ និងការកំណត់ហាង</p>
            </header>

            {{-- Tabs --}}
            <div class="tabs">
                <button class="tab-btn active" data-tab="users">👥 User Management</button>
                <button class="tab-btn" data-tab="shop">🏪 Shop & Tax</button>
            </div>

            {{-- ===== TAB 1: Users ===== --}}
            <div class="tab-content active" id="tab-users">
                <div class="section-grid">
                    {{-- Add user form --}}
                    <div class="panel">
                        <h2 class="panel-title">បង្កើតអ្នកប្រើថ្មី</h2>
                        <p class="panel-sub">Cashier ឬ Stock Keeper</p>

                        <div id="createUserAlert"></div>

                        <form id="createUserForm" class="user-form" autocomplete="off">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="name" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Role *</label>
                                <select name="role" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="cashier">Cashier</option>
                                    <option value="stock_keeper">Stock Keeper</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Password *</label>
                                <div class="password-field">
                                    <input type="password" name="password" id="newUserPassword" autocomplete="new-password" required>
                                    <span class="ic eye" data-toggle-for="newUserPassword" role="button" tabindex="0">&#128065;</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Confirm Password *</label>
                                <div class="password-field">
                                    <input type="password" name="password_confirmation" id="newUserPasswordConfirm" autocomplete="new-password" required>
                                    <span class="ic eye" data-toggle-for="newUserPasswordConfirm" role="button" tabindex="0">&#128065;</span>
                                </div>
                            </div>
                            <button type="submit" class="btn-save">+ Create User</button>
                        </form>
                    </div>

                    {{-- User list --}}
                    <div class="panel">
                        <h2 class="panel-title">អ្នកប្រើប្រាស់ (<span id="userCount">{{ count($users) }}</span>)</h2>
                        <div class="user-list" id="userList">
                            @forelse ($users as $u)
                                <div class="user-card" id="user-row-{{ $u['id'] }}">
                                    <div class="user-avatar">{{ strtoupper(substr($u['name'], 0, 2)) }}</div>
                                    <div class="user-info">
                                        <div class="user-name">{{ $u['name'] }}</div>
                                        <div class="user-email">{{ $u['email'] }}</div>
                                        <div class="user-meta">
                                            <span
                                                class="role-badge {{ $u['role'] === 'cashier' ? 'role-cashier' : 'role-keeper' }}">
                                                {{ $u['role_label'] }}
                                            </span>
                                            <span class="phone">{{ $u['phone'] }}</span>
                                        </div>
                                    </div>
                                    <div class="user-actions">
                                        @if ($u['is_locked'])
                                            <button type="button" class="status-badge locked js-unlock-user" data-id="{{ $u['id'] }}">
                                                🔒 Locked — Unlock
                                            </button>
                                        @else
                                            <button type="button" class="btn-lock js-lock-user" data-id="{{ $u['id'] }}" title="Lock account">🔒</button>
                                        @endif
                                        <button type="button" class="status-badge js-toggle-user {{ $u['is_active'] ? 'active' : 'inactive' }}"
                                            data-id="{{ $u['id'] }}">
                                            {{ $u['is_active'] ? '● Active' : '○ Off' }}
                                        </button>
                                        <button type="button" class="btn-edit js-edit-user" data-id="{{ $u['id'] }}" data-name="{{ $u['name'] }}" title="Edit">✏</button>
                                        <button type="button" class="btn-delete js-delete-user" data-id="{{ $u['id'] }}">🗑</button>
                                    </div>
                                </div>
                            @empty
                                <div class="empty" id="emptyUserMsg">មិនទាន់មាន user</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== TAB 2: Shop & Tax ===== --}}
            <div class="tab-content" id="tab-shop">
                <div class="panel" style="max-width:520px">
                    <h2 class="panel-title">ការកំណត់ពន្ធ (Tax/VAT)</h2>
                    <p class="panel-sub">ពន្ធសម្រាប់គណនាការលក់</p>

                    <form method="POST" action="{{ route('settings.tax.update') }}" class="user-form">
                        @csrf
                        <div class="form-group">
                            <label>Tax Name *</label>
                            <input type="text" name="tax_name" value="{{ old('tax_name', $tax->name ?? 'VAT') }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Tax Rate (%) *</label>
                            <input type="text" inputmode="decimal" data-numeric name="tax_rate"
                                value="{{ old('tax_rate', $tax->rate ?? 10) }}" required>
                        </div>
                        <button type="submit" class="btn-save">Save Tax Settings</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    {{-- Edit User Modal --}}
    <div class="modal-overlay" id="editUserModal" style="display:none">
        <div class="modal">
            <div class="modal-head">
                <h3>✏ កែប្រែ User</h3>
                <button class="modal-close" id="closeEditUser">✕</button>
            </div>
            <div class="modal-body">
                <div id="editUserAlert"></div>
                <form id="editUserForm">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" id="editUserName" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (ទុកទទេ បើមិនប្ដូរ)</label>
                        <input type="password" name="password" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password">
                    </div>
                </form>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancelEditUser">Cancel</button>
                <button type="submit" form="editUserForm" class="btn-save">Save Changes</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/numeric-input.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
</body>

</html>