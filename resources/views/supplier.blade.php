<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>អ្នកផ្គត់ផ្គង់ — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo"><img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img"><span class="logo-text">T.P Depot</span></div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
            <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
            <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> ការទិញចូល</a>
            <a href="{{ route('suppliers.index') }}" class="nav-item active"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
                <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
                <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> ការកំណត់</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" class="logout-btn">⏻ ចាកចេញ</button>
        </form>
    </aside>

    <main class="main">
        @if (session('status')) <div class="flash">{{ session('status') }}</div> @endif
        @if (session('error')) <div class="flash flash-error">{{ session('error') }}</div> @endif

        <header class="page-head">
            <div>
                <h1 class="page-title">អ្នកផ្គត់ផ្គង់</h1>
                <p class="page-sub">គ្រប់គ្រងអ្នកផ្គត់ផ្គង់ទំនិញ និងបំណុលដែលយើងជំពាក់</p>
            </div>
            <div class="head-actions">
                <form method="GET" action="{{ route('suppliers.index') }}" class="search">
                    <input type="text" name="search" value="{{ $searchTerm }}" placeholder="ស្វែងរកអ្នកផ្គត់ផ្គង់...">
                </form>
                <button class="add-btn" onclick="openModal()">+ បន្ថែមអ្នកផ្គត់ផ្គង់</button>
            </div>
        </header>

        @php $isStockKeeper = auth()->user()->isStockKeeper(); @endphp

        <section class="stats">
            <div class="stat-card"><div class="stat-label">អ្នកផ្គត់ផ្គង់សរុប</div><div class="stat-value">{{ $stats['total'] }}</div></div>
            @unless ($isStockKeeper)
            <div class="stat-card"><div class="stat-label">ការទិញសរុប</div><div class="stat-value">${{ number_format($stats['purchased'], 2) }}</div></div>
            <div class="stat-card"><div class="stat-label">យើងជំពាក់ (នៅសល់)</div><div class="stat-value orange">${{ number_format($stats['outstanding'], 2) }}</div></div>
            @endunless
            <div class="stat-card"><div class="stat-label">ថ្មីក្នុងខែនេះ</div><div class="stat-value">{{ $stats['newThisMonth'] }}</div></div>
        </section>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="col-name">អ្នកផ្គត់ផ្គង់</th>
                        <th class="col-contact">ទំនាក់ទំនង</th>
                        <th class="col-orders">ការបញ្ជាទិញ</th>
                        @unless ($isStockKeeper)
                        <th class="col-total">ការទិញសរុប</th>
                        <th class="col-balance">យើងជំពាក់</th>
                        @endunless
                        <th class="col-actions">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $s)
                        <tr>
                            <td class="col-name">
                                <div class="cell">
                                    <div class="avatar">{{ $s['initials'] }}</div>
                                    <div>
                                        <div class="s-name">{{ $s['name'] }}</div>
                                        <div class="s-sub">{{ $s['address'] ?: '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="col-contact">
                                <div>{{ $s['phone'] }}</div>
                                <div class="s-sub">{{ $s['email'] }}</div>
                            </td>
                            <td class="col-orders">{{ $s['orders'] }}</td>
                            @unless ($isStockKeeper)
                            <td class="col-total strong">${{ number_format($s['total_purchased'], 2) }}</td>
                            <td class="col-balance">
                                @if ($s['balance'] > 0)
                                    <span class="debt-tag">${{ number_format($s['balance'], 2) }}</span>
                                @else
                                    <span class="no-debt">គ្មានបំណុល</span>
                                @endif
                            </td>
                            @endunless
                            <td class="col-actions">
                                <button class="act-edit"
                                    data-id="{{ $s['id'] }}" data-name="{{ $s['name'] }}"
                                    data-phone="{{ $s['phone'] === '-' ? '' : $s['phone'] }}"
                                    data-email="{{ $s['email'] === '-' ? '' : $s['email'] }}"
                                    data-address="{{ $s['address'] }}" data-note="{{ $s['note'] }}"
                                    onclick="editSupplier(this)">កែ</button>
                                <form method="POST" action="{{ route('suppliers.destroy', $s['id']) }}" style="display:inline"
                                      onsubmit="return confirm('លុបអ្នកផ្គត់ផ្គង់នេះ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act-delete">លុប</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isStockKeeper ? 4 : 6 }}" class="empty-row">មិនទាន់មានអ្នកផ្គត់ផ្គង់</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">Showing {{ count($suppliers) }} suppliers</div>
        </div>
    </main>
</div>

{{-- Add / Edit modal --}}
<div class="modal-overlay" id="supplierModal" style="display:none">
    <div class="modal">
        <div class="modal-head">
            <h3 id="modalTitle">បន្ថែមអ្នកផ្គត់ផ្គង់</h3>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <form method="POST" id="supplierForm" action="{{ route('suppliers.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="modal-body">
                @if ($errors->any())
                    <div class="alert-error"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <div class="form-group">
                    <label>ឈ្មោះអ្នកផ្គត់ផ្គង់ *</label>
                    <input type="text" name="name" id="f_name" value="{{ old('name') }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>ទូរស័ព្ទ</label><input type="text" name="phone" id="f_phone" value="{{ old('phone') }}"></div>
                    <div class="form-group"><label>អ៊ីមែល</label><input type="email" name="email" id="f_email" value="{{ old('email') }}"></div>
                </div>
                <div class="form-group"><label>អាសយដ្ឋាន</label><textarea name="address" id="f_address" rows="2">{{ old('address') }}</textarea></div>
                <div class="form-group"><label>កំណត់ចំណាំ</label><textarea name="note" id="f_note" rows="2">{{ old('note') }}</textarea></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">បោះបង់</button>
                <button type="submit" class="btn-save">រក្សាទុកអ្នកផ្គត់ផ្គង់</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.SUPPLIER_CONFIG = {
        storeUrl: "{{ route('suppliers.store') }}",
        baseUrl: "{{ url('/suppliers') }}",
        reopen: {{ $errors->any() ? 'true' : 'false' }}
    };
</script>
<script src="{{ asset('js/suppliers.js') }}"></script>
    <script src="{{ asset('js/list-refresh.js') }}"></script>
</body>
</html>