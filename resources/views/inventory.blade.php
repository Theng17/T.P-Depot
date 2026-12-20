<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory — DEPOT</title>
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
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> Dashboard</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper() || auth()->user()->isCashier())
                <a href="{{ route('inventory.index') }}" class="nav-item active"><span class="nav-ic">▤</span>
                    Inventory</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> Purchases</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> Customers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
                @endif
                @if (auth()->user()->isAdmin())
                <div class="nav-section">ADMIN CONTROL</div>
                <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> Settings</a>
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

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            {{-- Top bar --}}
            <header class="topbar">
                <h1 class="page-title">Inventory</h1>
                <form method="GET" action="{{ route('inventory.index') }}" class="search">
                    <span class="search-ic">🔍</span>
                    <input type="text" name="search" value="{{ $searchTerm }}"
                        placeholder="Search by product name, SKU, or batch ID...">
                    @if ($activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                </form>
                <div class="topbar-right">
                    @unless (auth()->user()->isCashier())
                    <button type="button" class="add-btn secondary" id="openAddCategory">+ ADD CATEGORY</button>
                    <button type="button" class="add-btn secondary" onclick="window.print()">🖨 PRINT (A4)</button>
                    <a href="{{ route('inventory.create') }}" class="add-btn">+ ADD PRODUCT</a>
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
                                    <button type="button" class="act-btn edit cat-edit-btn" title="Edit">✎</button>
                                    <button type="button" class="act-btn del cat-delete-btn" title="Delete">🗑</button>
                                </li>
                            @empty
                                <li class="category-manage-empty">មិនទាន់មានប្រភេទនៅឡើយទេ</li>
                            @endforelse
                        </ul>

                        <form id="addCategoryForm">
                            <input type="hidden" name="id" id="categoryFormId" value="">
                            <div class="form-group">
                                <label id="categoryFormLabel">Category Name *</label>
                                <input type="text" name="name" id="categoryFormName" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <input type="text" name="description" id="categoryFormDescription" autocomplete="off">
                            </div>
                        </form>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" id="cancelCategoryEdit" style="display:none">Cancel Edit</button>
                        <button type="button" class="btn-cancel" id="cancelAddCategory">Close</button>
                        <button type="submit" form="addCategoryForm" class="btn-save" id="categorySaveBtn">Save Category</button>
                    </div>
                </div>
            </div>

            {{-- Filter bar --}}
            <div class="filter-bar">
                <span class="filter-label">FILTER BY CATEGORY:</span>
                <div class="chips">
                    <a href="{{ route('inventory.index', ['search' => $searchTerm]) }}"
                        class="chip {{ $activeCategory === 'all' ? 'active' : '' }}">All Items</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('inventory.index', ['category' => $cat, 'search' => $searchTerm]) }}"
                            class="chip {{ $activeCategory === $cat ? 'active' : '' }}">{{ $cat }}</a>
                    @endforeach
                </div>
                <div class="filter-actions">
                    <button class="icon-btn" title="Filter">⚲</button>
                    <button class="icon-btn" title="Export">⤓</button>
                </div>
            </div>

            {{-- Table --}}
            <div class="panel">
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>PRODUCT NAME</th>
                                <th>CATEGORY</th>
                                <th>QUANTITY</th>
                                @unless (auth()->user()->isStockKeeper())
                                <th>UNIT PRICE</th>
                                @endunless
                                <th>STATUS</th>
                                <th>ACTIONS</th>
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
                                        <div class="qty-note {{ $product['low'] ? 'qty-low' : 'qty-ok' }}">
                                            {{ $product['note'] }}</div>
                                    </td>
                                    @unless (auth()->user()->isStockKeeper())
                                    <td class="price">${{ number_format($product['price'], 2) }}</td>
                                    @endunless
                                    <td>
                                        @if (!$product['is_active'])
                                            <span class="status status-inactive">● INACTIVE</span>
                                        @else
                                            <span class="status {{ $product['low'] ? 'status-low' : 'status-ok' }}">
                                                ● {{ $product['low'] ? 'LOW STOCK' : 'IN STOCK' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @unless (auth()->user()->isCashier())
                                        <a href="{{ route('inventory.restock.form', $product['id']) }}"
                                            class="act-btn restock" title="Restock">📥</a>
                                        <a href="{{ route('inventory.history', $product['id']) }}" class="act-btn history"
                                            title="History">🕐</a>
                                        <a href="{{ route('inventory.edit', $product['id']) }}" class="act-btn edit"
                                            title="Edit">✎</a>
                                        @endunless
                                        <button class="act-btn toggle" data-id="{{ $product['id'] }}"
                                            title="{{ $product['is_active'] ? 'Deactivate' : 'Activate' }}">
                                            {{ $product['is_active'] ? '⏸' : '▶' }}
                                        </button>
                                        @unless (auth()->user()->isCashier())
                                        <button class="act-btn del" data-id="{{ $product['id'] }}"
                                            title="Delete">🗑</button>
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
                    <span class="showing">Total <b>{{ $total }}</b> products</span>
                </div>
            </div>

            {{-- Print-only report, grouped by category --}}
            <div class="print-only">
                <h1>Inventory Report</h1>
                <p class="print-meta">Generated: {{ now()->format('d/m/Y H:i') }} &middot; Total {{ $total }} products</p>

                @foreach ($productsByCategory as $categoryName => $items)
                    <h2 class="print-category-heading">{{ $categoryName }} ({{ $items->count() }})</h2>
                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Code</th>
                                <th>Unit</th>
                                <th>Stock Qty</th>
                                @unless (auth()->user()->isStockKeeper())
                                <th>Cost Price</th>
                                <th>Sell Price</th>
                                <th>Status</th>
                                @endunless
                                <th class="print-remark-col">Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->code }}</td>
                                    <td>{{ $p->unit }}</td>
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