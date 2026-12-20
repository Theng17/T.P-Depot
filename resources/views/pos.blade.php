<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sales (POS) — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/pos.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
{{-- Payment Modal --}}
<div class="modal-overlay" id="paymentModal" style="display:none">
    <div class="modal">
        <div class="modal-head">
            <h3>💳 ការទូទាត់</h3>
            <button class="modal-close" onclick="closePaymentModal()">✕</button>
        </div>

        <div class="modal-body">
            <div class="pay-field">
                <label>បញ្ចុះតម្លៃ (Discount %)</label>
                <input type="text" inputmode="decimal" data-numeric id="modalDiscountInput" value="0" oninput="recalcModalTotal()">
            </div>

            <div class="pay-summary">
                <div class="pay-row">
                    <span>ចំនួនសរុប (Total)</span>
                    <span id="payTotal" class="pay-total">$0.00</span>
                </div>
            </div>

            <div class="pay-field">
                <label>ប្រាក់ដែលអតិថិជនបង់ (Paid Amount) *</label>
                <input type="text" inputmode="decimal" data-numeric id="paidInput" placeholder="0.00" oninput="calcPayment()">
            </div>

            <div class="pay-field">
                <label>វិធីបង់ប្រាក់ (Payment Method)</label>
                <select id="paymentMethodInput">
                    <option value="cash">Cash</option>
                    <option value="bank">Bank (ABA / ACLEDA / Wing)</option>
                </select>
            </div>

            {{-- Quick buttons --}}
            <div class="quick-pay">
                <button onclick="setExact()">បង់ពេញ (Exact)</button>
                <button onclick="setHalf()">បង់ពាក់កណ្ដាល (50%)</button>
            </div>

            <div class="pay-result">
                <div class="pay-row" id="changeRow" style="display:none">
                    <span>ប្រាក់អាប់ (Change)</span>
                    <span id="changeAmount" class="change">$0.00</span>
                </div>
                <div class="pay-row" id="creditRow" style="display:none">
                    <span>នៅជំពាក់ (Credit/Debt)</span>
                    <span id="creditAmount" class="credit">$0.00</span>
                </div>
            </div>

            {{-- Due date (បើជំពាក់) --}}
            <div class="pay-field" id="dueDateField" style="display:none">
                <label>ថ្ងៃកំណត់សង (Due Date)</label>
                <input type="date" id="dueDateInput">
            </div>
        </div>

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closePaymentModal()">បោះបង់</button>
            <button class="btn-confirm" onclick="confirmPayment()">បញ្ជាក់ការទូទាត់</button>
        </div>
    </div>
</div>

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
                <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> Purchases</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('pos') }}" class="nav-item active"><span class="nav-ic">🛒</span> Sales</a>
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

        {{-- Product area --}}
        <main class="pos-main">
            <div class="pos-search">
                <input type="text" id="productSearch" placeholder="Scan barcode or search materials...">
                <a href="{{ route('profile.edit') }}" class="avatar">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar">
                    @endif
                </a>
            </div>

            <div class="category-filter" id="categoryFilter">
                <button type="button" class="category-pill active" data-category="all">All</button>
                @foreach ($categories as $cat)
                    <button type="button" class="category-pill" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                @endforeach
            </div>

            <div class="product-grid" id="productGrid">
                @foreach ($products as $product)
    <div class="product-card {{ $product['stock'] <= 0 ? 'out-of-stock' : '' }}"
         data-id="{{ $product['id'] }}"
         data-name="{{ $product['name'] }}"
         data-price="{{ $product['price'] }}"
         data-stock="{{ $product['stock'] }}"
         data-category="{{ $product['category_id'] }}">
        <div class="product-img">
            @if ($product['image'])
                <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}">
            @else
                <div class="img-placeholder">🖼</div>
            @endif
            @if ($product['stock'] <= 0)
                <span class="stock-badge out">OUT OF STOCK</span>
            @else
                <span class="stock-badge {{ $product['stock'] <= $product['alert'] ? 'low' : '' }}">
                    {{ $product['stock_label'] }}
                </span>
            @endif
        </div>
        <div class="product-info">
            <div class="product-name">{{ $product['name'] }}</div>
            <div class="product-desc">{{ $product['desc'] }}</div>
            <div class="product-footer">
                <span class="product-price">${{ number_format($product['price'], 2) }}</span>
                <button class="add-btn" onclick="addToCart({{ $product['id'] }})"
                        {{ $product['stock'] <= 0 ? 'disabled' : '' }}>+</button>
            </div>
        </div>
    </div>
@endforeach
            </div>
        </main>

        {{-- Order panel --}}
        <aside class="order-panel">
            <div class="order-head">
                <h2>🧾 Current Order</h2>
                <span class="invoice-no" id="invoiceNo">#INV-{{ $nextInvoice }}</span>
            </div>

            {{-- Customer --}}
            <div class="customer-section">
                <div class="section-row">
                    <span class="section-label">CUSTOMER</span>
                    <a href="#" class="add-link" onclick="openNewCustomer()">+ NEW CUSTOMER</a>
                </div>
                <select id="customerSelect" class="customer-select" onchange="selectCustomer()" required>
                    <option value="" disabled selected>-- Select Customer --</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c['id'] }}" data-discount="{{ $c['discount'] }}" data-type="{{ $c['type'] }}" data-frozen="{{ $c['frozen'] ? 1 : 0 }}">
                            {{ $c['name'] }}{{ $c['frozen'] ? ' 🔒 (ហួសកំណត់សង)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Cart items --}}
            <div class="cart-items" id="cartItems">
                <div class="cart-empty" id="cartEmpty"> មិនទាន់មានទំនិញ — ចុច + ដើម្បីបន្ថែម</div>
            </div>

            {{-- Totals --}}
            <div class="order-footer">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="total-row" id="discountRow" style="display:none">
                    <span>Discount <small id="discountLabel"></small></span>
                    <span id="discountAmount" class="discount">-$0.00</span>
                </div>
                <div class="total-row">
                    <span>Tax (VAT {{ $taxRate }}%)</span>
                    <span id="taxAmount">$0.00</span>
                </div>
                <div class="total-row grand">
                    <span>Total</span>
                    <span id="grandTotal">$0.00</span>
                </div>

                <div class="order-actions">
                    <!-- <button class="btn-invoice" onclick="saveSale('invoice')">🧾 INVOICE</button> -->
                    <button class="btn-pay" onclick="saveSale('pay')">💳 PAY NOW</button>
                </div>
            </div>
        </aside>
    </div>

    {{-- Pass data to JS --}}
    <script>
        window.POS_CONFIG = {
            taxRate: {{ $taxRate }},
            storeSaleUrl: "{{ route('sales.store') }}",
            csrf: "{{ csrf_token() }}",
        };
    </script>
    <script src="{{ asset('js/numeric-input.js') }}"></script>
    <script src="{{ asset('js/pos.js') }}"></script>
</body>

</html>