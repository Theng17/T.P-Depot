<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ស្តុកទំនិញ — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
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
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper() || auth()->user()->isCashier())
                <a href="{{ route('inventory.index') }}" class="nav-item active"><span class="nav-ic">▤</span>
                    ស្តុកទំនិញ</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> ការទិញចូល</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
                @endif
                @if (auth()->user()->isAdmin())
                <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
                <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> ការកំណត់</a>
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

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            {{-- Top bar --}}
            <header class="topbar">
                <h1 class="page-title">ស្តុកទំនិញ</h1>
                <form method="GET" action="{{ route('inventory.index') }}" class="search">
                    <span class="search-ic">🔍</span>
                    <input type="text" name="search" value="{{ $searchTerm }}"
                        placeholder="ស្វែងរកតាមឈ្មោះផលិតផល SKU ឬលេខឡូត៍...">
                    @if ($activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                </form>
                <div class="topbar-right">
                    @unless (auth()->user()->isCashier())
                    <button type="button" class="add-btn secondary" id="openAddCategory">+ បន្ថែមប្រភេទ</button>
                    <button type="button" class="add-btn secondary" onclick="window.print()">🖨 បោះពុម្ព (A4)</button>
                    <a href="{{ route('inventory.create') }}" class="add-btn">+ បន្ថែមផលិតផល</a>
                    @endunless
                    <a href="{{ route('profile.edit') }}" class="avatar">
                        @if (auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar">
                        @endif
                    </a>
                </div>
            </header>

            {{-- Manage Categories Modal --}}
            <div class="modal-overlay" id="addCategoryModal" style="display:none">
                <div class="modal">
                    <div class="modal-head">
                        <h3>📂 គ្រប់គ្រងប្រភេទ</h3>
                        <button class="modal-close" id="closeAddCategory">✕</button>
                    </div>
                    <div class="modal-body">
                        <div id="addCategoryAlert"></div>

                        <ul class="category-manage-list" id="categoryManageList">
                            @forelse ($categoryList as $cat)
                                <li class="category-manage-row" data-id="{{ $cat->id }}" data-name="{{ $cat->name }}"
                                    data-description="{{ $cat->description }}">
                                    <span class="cat-name">{{ $cat->name }}</span>
                                    <span class="cat-count">{{ $cat->products_count }} products</span>
                                    <button type="button" class="act-btn edit cat-edit-btn" title="កែប្រែ">✎</button>
                                    <button type="button" class="act-btn del cat-delete-btn" title="លុប">🗑</button>
                                </li>
                            @empty
                                <li class="category-manage-empty">មិនទាន់មានប្រភេទនៅឡើយទេ</li>
                            @endforelse
                        </ul>

                        <form id="addCategoryForm">
                            <input type="hidden" name="id" id="categoryFormId" value="">
                            <div class="form-group">
                                <label id="categoryFormLabel">ឈ្មោះប្រភេទ *</label>
                                <input type="text" name="name" id="categoryFormName" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>ការពិពណ៌នា</label>
                                <input type="text" name="description" id="categoryFormDescription" autocomplete="off">
                            </div>
                        </form>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" id="cancelCategoryEdit" style="display:none">បោះបង់ការកែប្រែ</button>
                        <button type="button" class="btn-cancel" id="cancelAddCategory">បិទ</button>
                        <button type="submit" form="addCategoryForm" class="btn-save" id="categorySaveBtn">រក្សាទុកប្រភេទ</button>
                    </div>
                </div>
            </div>

            {{-- Filter bar --}}
            <div class="filter-bar">
                <span class="filter-label">ច្រោះតាមប្រភេទ៖</span>
                <div class="chips">
                    <a href="{{ route('inventory.index', ['search' => $searchTerm]) }}"
                        class="chip {{ $activeCategory === 'all' ? 'active' : '' }}">ទំនិញទាំងអស់</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('inventory.index', ['category' => $cat, 'search' => $searchTerm]) }}"
                            class="chip {{ $activeCategory === $cat ? 'active' : '' }}">{{ $cat }}</a>
                    @endforeach
                </div>
                <div class="filter-actions">
                    <button class="icon-btn" title="ច្រោះ">⚲</button>
                    <button class="icon-btn" title="នាំចេញ">⤓</button>
                </div>
            </div>

            {{-- Table --}}
            <div class="panel">
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ឈ្មោះផលិតផល</th>
                                <th>ប្រភេទ</th>
                                <th>បរិមាណ</th>
                                @unless (auth()->user()->isStockKeeper())
                                <th>តម្លៃឯកតា</th>
                                @endunless
                                <th>ស្ថានភាព</th>
                                <th>សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-ic">📦</div>
                                            <div>
                                                <div class="product-name">{{ $product['name'] }}</div>
                                                <div class="product-sku">Code: {{ $product['sku'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="cat-tag">{{ $product['category'] }}</span></td>
                                    <td>
                                        <div class="qty-value">{{ $product['quantity'] }}</div>
                                        <div class="qty-note">Old: {{ $product['old_quantity'] }} · New: {{ $product['new_quantity'] }}</div>
                                        <div class="qty-note {{ $product['low'] ? 'qty-low' : 'qty-ok' }}">
                                            {{ $product['note'] }}</div>
                                    </td>
                                    @unless (auth()->user()->isStockKeeper())
                                    <td class="price">${{ number_format($product['price'], 2) }}</td>
                                    @endunless
                                    <td>
                                        @if (!$product['is_active'])
                                            <span class="status status-inactive">● អសកម្ម</span>
                                        @else
                                            <span class="status {{ $product['low'] ? 'status-low' : 'status-ok' }}">
                                                ● {{ $product['low'] ? 'LOW STOCK' : 'IN STOCK' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @unless (auth()->user()->isCashier())
                                        <a href="{{ route('inventory.restock.form', $product['id']) }}"
                                            class="act-btn restock" title="បញ្ចូលស្តុក">📥</a>
                                        <a href="{{ route('inventory.history', $product['id']) }}" class="act-btn history"
                                            title="ប្រវត្តិ">🕐</a>
                                        <a href="{{ route('inventory.edit', $product['id']) }}" class="act-btn edit"
                                            title="កែប្រែ">✎</a>
                                        @endunless
                                        <button class="act-btn toggle" data-id="{{ $product['id'] }}"
                                            title="{{ $product['is_active'] ? 'Deactivate' : 'Activate' }}">
                                            {{ $product['is_active'] ? '⏸' : '▶' }}
                                        </button>
                                        @unless (auth()->user()->isCashier())
                                        <button class="act-btn del" data-id="{{ $product['id'] }}"
                                            title="លុប">🗑</button>
                                        @endunless
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isStockKeeper() ? 5 : 6 }}" class="empty-row">គ្មានផលិតផល</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span class="showing">សរុប <b>{{ $total }}</b> products</span>
                </div>
            </div>

            {{-- Print-only report, grouped by category --}}
            <div class="print-only">
                <h1>របាយការណ៍ស្តុក</h1>
                <p class="print-meta">Generated: {{ now()->format('d/m/Y H:i') }} &middot; Total {{ $total }} products</p>

                @foreach ($productsByCategory as $categoryName => $items)
                    <h2 class="print-category-heading">{{ $categoryName }} ({{ $items->count() }})</h2>
                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>ឈ្មោះផលិតផល</th>
                                <th>កូដ</th>
                                <th>ឯកតា</th>
                                <th>Old stock</th>
                                <th>New stock</th>
                                <th>Total stock</th>
                                @unless (auth()->user()->isStockKeeper())
                                <th>តម្លៃដើម</th>
                                <th>តម្លៃលក់</th>
                                <th>ស្ថានភាព</th>
                                @endunless
                                <th class="print-remark-col">កំណត់សម្គាល់</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->code }}</td>
                                    <td>{{ $p->unit }}</td>
                                    <td>{{ $p->stock_old_qty }}</td>
                                    <td>{{ $p->stock_new_qty }}</td>
                                    <td>{{ $p->stock_qty }}</td>
                                    @unless (auth()->user()->isStockKeeper())
                                    <td>${{ number_format($p->cost_price, 2) }}</td>
                                    <td>${{ number_format($p->sell_price, 2) }}</td>
                                    <td>{{ $p->stock_qty <= $p->stock_alert ? 'Low Stock' : 'In Stock' }}</td>
                                    @endunless
                                    <td class="print-remark-col">&nbsp;</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>
        </main>
    </div>

    {{-- Hidden delete form --}}
    <form id="deleteForm" method="POST" style="display:none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Hidden toggle-active form --}}
    <form id="toggleForm" method="POST" style="display:none">
        @csrf
    </form>

    <script src="{{ asset('js/inventory.js') }}"></script>
    <script src="{{ asset('js/list-refresh.js') }}"></script>
</body>

</html>