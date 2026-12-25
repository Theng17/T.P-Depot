<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>ការទិញចូលថ្មី — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/purchases.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    @include('partials.purchase_sidebar')

    <main class="main">
        <header class="page-head">
            <div>
                <h1 class="page-title">ការទិញចូលថ្មី</h1>
                <p class="page-sub">ទិញទំនិញចូលពីអ្នកផ្គត់ផ្គង់ ស្តុកនឹងបញ្ចូលជា New ដោយស្វ័យប្រវត្តិ</p>
            </div>
            <a href="{{ route('purchases.index') }}" class="back-link">← ត្រឡប់ក្រោយ</a>
        </header>

        @if ($errors->any())
            <div class="alert-error"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        @if ($suppliers->isEmpty())
            <div class="flash flash-error">
                មិនទាន់មានអ្នកផ្គត់ផ្គង់ទេ។ សូម <a href="{{ route('suppliers.index') }}" class="ref-link">បន្ថែមអ្នកផ្គត់ផ្គង់</a> មុនសិន។
            </div>
        @endif

        @php $isStockKeeper = auth()->user()->isStockKeeper(); @endphp

        <form method="POST" action="{{ route('purchases.store') }}" id="purchaseForm">
            @csrf
            <div class="form-layout">

                <div class="form-col">
                    {{-- ព័ត៌មានទូទៅ --}}
                    <div class="panel form-panel">
                        <h2 class="panel-title">ព័ត៌មានទូទៅ</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>លេខយោង</label>
                                <input type="text" value="{{ $nextRef }}" readonly>
                            </div>
                            <div class="form-group">
                                <label>ថ្ងៃទិញ</label>
                                <input type="date" name="purchase_date" value="{{ old('purchase_date', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="form-group full">
                                <label>អ្នកផ្គត់ផ្គង់ *</label>
                                <select name="supplier_id" required>
                                    <option value="">-- ជ្រើសរើសអ្នកផ្គត់ផ្គង់ --</option>
                                    @foreach ($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group full">
                                <label>កំណត់ចំណាំ</label>
                                <textarea name="note" rows="2">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- ទំនិញ --}}
                    <div class="panel form-panel">
                        <h2 class="panel-title">ទំនិញដែលទិញ</h2>
                        <table class="items-table{{ $isStockKeeper ? ' sk-mode' : '' }}">
                            <thead>
                                <tr>
                                    <th class="it-product">ផលិតផល</th>
                                    <th class="it-qty">ចំនួន</th>
                                    @unless ($isStockKeeper)
                                    <th class="it-cost">តម្លៃដើម ($)</th>
                                    <th class="it-sub text-right">សរុបរង</th>
                                    @endunless
                                    <th class="it-x"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody"></tbody>
                        </table>
                        <button type="button" class="btn-add-row" id="addRowBtn">+ បន្ថែមទំនិញ</button>
                    </div>
                </div>

                {{-- សរុប + បង់ប្រាក់ --}}
                <div class="form-col">
                    <div class="panel form-panel totals-panel">
                        @if ($isStockKeeper)
                            <h2 class="panel-title">កម្មង់ទំនិញ</h2>
                            <p class="sub">ការកម្មង់នេះនឹងបញ្ចូលស្តុកភ្លាមៗ។ តម្លៃ និងការបង់ប្រាក់ ត្រូវបានគ្រប់គ្រងដោយអ្នកគ្រប់គ្រង។</p>

                            <button type="submit" class="btn-save" id="submitBtn">កម្មង់ទំនិញ</button>
                            <a href="{{ route('purchases.index') }}" class="btn-cancel">បោះបង់</a>
                        @else
                            <h2 class="panel-title">ការទូទាត់</h2>

                            <div class="total-row grand">
                                <span>សរុប</span>
                                <span id="totalAmount">$0.00</span>
                            </div>

                            <div class="form-group">
                                <label>ចំនួនបានបង់ *</label>
                                <input type="text" inputmode="decimal" data-numeric name="paid_amount" id="paidInput" value="{{ old('paid_amount', 0) }}" required>
                            </div>
                            <div class="quick-row">
                                <button type="button" class="quick-btn" id="payFullBtn">បង់ពេញ</button>
                                <button type="button" class="quick-btn" id="payNoneBtn">មិនទាន់បង់</button>
                            </div>

                            <div class="form-group">
                                <label>វិធីបង់ប្រាក់</label>
                                <select name="payment_method">
                                    <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>សាច់ប្រាក់</option>
                                    <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>ធនាគារ (ABA / ACLEDA / Wing / ធនាគារផ្សេង)</option>
                                </select>
                            </div>

                            <div class="total-row debt-row" id="debtRow">
                                <span>នៅជំពាក់</span>
                                <span id="debtAmount">$0.00</span>
                            </div>

                            <div class="form-group" id="dueField" style="display:none">
                                <label>ថ្ងៃកំណត់សង</label>
                                <input type="date" name="due_date" id="dueDate" value="{{ old('due_date') }}">
                            </div>

                            <button type="submit" class="btn-save" id="submitBtn">រក្សាទុកការទិញ</button>
                            <a href="{{ route('purchases.index') }}" class="btn-cancel">បោះបង់</a>
                        @endif
                    </div>
                </div>

            </div>
        </form>
    </main>
</div>

<script>
    window.PURCHASE_PRODUCTS = @json($products);
    window.PURCHASE_OLD = @json(old('items', []));
    window.IS_STOCK_KEEPER = @json($isStockKeeper);
</script>
<script src="{{ asset('js/numeric-input.js') }}"></script>
<script src="{{ asset('js/purchases.js') }}"></script>
</body>
</html> 