<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ការកំណត់ — DEPOT</title>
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
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> ការទិញចូល</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
                @endif
                @if (auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
                <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
                <a href="{{ route('settings.index') }}" class="nav-item active"><span class="nav-ic">⚙</span>
                    ការកំណត់</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit" class="logout-btn">⏻ ចាកចេញ</button>
            </form>
        </aside>

        {{-- Main --}}
        <main class="main">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            <header class="page-head">
                <h1 class="page-title">ការកំណត់</h1>
                <p class="page-sub">គ្រប់គ្រងអ្នកប្រើប្រាស់ និងការកំណត់ហាង</p>
            </header>

            {{-- Tabs --}}
            <div class="tabs">
                <button class="tab-btn active" data-tab="users">👥 គ្រប់គ្រងអ្នកប្រើប្រាស់</button>
                <button class="tab-btn" data-tab="shop">🏪 ហាង និងពន្ធ</button>
            </div>

            {{-- ===== TAB 1: Users ===== --}}
            <div class="tab-content active" id="tab-users">
                <div class="section-grid">
                    {{-- Add user form --}}
                    <div class="panel">
                        <h2 class="panel-title">បង្កើតអ្នកប្រើថ្មី</h2>
                        <p class="panel-sub">អ្នកគិតលុយ ឬអ្នកគ្រប់គ្រងស្តុក</p>

                        <div id="createUserAlert"></div>

                        <form id="createUserForm" class="user-form" autocomplete="off">
                            <div class="form-group">
                                <label>ឈ្មោះពេញ *</label>
                                <input type="text" name="name" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label>អ៊ីមែល *</label>
                                <input type="email" name="email" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label>ទូរស័ព្ទ</label>
                                <input type="text" name="phone" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>តួនាទី *</label>
                                <select name="role" required>
                                    <option value="">-- ជ្រើសរើសតួនាទី --</option>
                                    <option value="cashier">អ្នកគិតលុយ</option>
                                    <option value="stock_keeper">អ្នកគ្រប់គ្រងស្តុក</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>លេខសម្ងាត់ *</label>
                                <div class="password-field">
                                    <input type="password" name="password" id="newUserPassword" autocomplete="new-password" required>
                                    <span class="ic eye" data-toggle-for="newUserPassword" role="button" tabindex="0">&#128065;</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>បញ្ជាក់លេខសម្ងាត់ *</label>
                                <div class="password-field">
                                    <input type="password" name="password_confirmation" id="newUserPasswordConfirm" autocomplete="new-password" required>
                                    <span class="ic eye" data-toggle-for="newUserPasswordConfirm" role="button" tabindex="0">&#128065;</span>
                                </div>
                            </div>
                            <button type="submit" class="btn-save">+ បង្កើតអ្នកប្រើប្រាស់</button>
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
                                                🔒 ចាក់សោ — ដោះសោ
                                            </button>
                                        @else
                                            <button type="button" class="btn-lock js-lock-user" data-id="{{ $u['id'] }}" title="ចាក់សោគណនី">🔒</button>
                                        @endif
                                        <button type="button" class="status-badge js-toggle-user {{ $u['is_active'] ? 'active' : 'inactive' }}"
                                            data-id="{{ $u['id'] }}">
                                            {{ $u['is_active'] ? '● Active' : '○ Off' }}
                                        </button>
                                        <button type="button" class="btn-edit js-edit-user" data-id="{{ $u['id'] }}" data-name="{{ $u['name'] }}" title="កែប្រែ">✏</button>
                                        <button type="button" class="btn-delete js-delete-user" data-id="{{ $u['id'] }}">🗑</button>
                                    </div>
                                </div>
                            @empty
                                <div class="empty" id="emptyUserMsg">មិនទាន់មានអ្នកប្រើប្រាស់</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== TAB 2: Shop & Tax ===== --}}
            <div class="tab-content" id="tab-shop">
                <div class="panel" style="max-width:520px">
                    <h2 class="panel-title">ការកំណត់ពន្ធ (TVA)</h2>
                    <p class="panel-sub">ពន្ធសម្រាប់គណនាការលក់</p>

                    <form method="POST" action="{{ route('settings.tax.update') }}" class="user-form">
                        @csrf
                        <div class="form-group">
                            <label>ឈ្មោះពន្ធ *</label>
                            <input type="text" name="tax_name" value="{{ old('tax_name', $tax->name ?? 'VAT') }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>អត្រាពន្ធ (%) *</label>
                            <input type="text" inputmode="decimal" data-numeric name="tax_rate"
                                value="{{ old('tax_rate', $tax->rate ?? 10) }}" required>
                        </div>
                        <button type="submit" class="btn-save">រក្សាទុកការកំណត់ពន្ធ</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    {{-- Edit User Modal --}}
    <div class="modal-overlay" id="editUserModal" style="display:none">
        <div class="modal">
            <div class="modal-head">
                <h3>✏ កែប្រែអ្នកប្រើប្រាស់</h3>
                <button class="modal-close" id="closeEditUser">✕</button>
            </div>
            <div class="modal-body">
                <div id="editUserAlert"></div>
                <form id="editUserForm">
                    <div class="form-group">
                        <label>ឈ្មោះពេញ *</label>
                        <input type="text" name="name" id="editUserName" required>
                    </div>
                    <div class="form-group">
                        <label>លេខសម្ងាត់ថ្មី (ទុកទទេ បើមិនប្ដូរ)</label>
                        <input type="password" name="password" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label>បញ្ជាក់លេខសម្ងាត់ថ្មី</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password">
                    </div>
                </form>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancelEditUser">បោះបង់</button>
                <button type="submit" form="editUserForm" class="btn-save">រក្សាទុកការកែប្រែ</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/numeric-input.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
</body>

</html>