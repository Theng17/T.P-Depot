document.addEventListener('DOMContentLoaded', function () {

    const money = n => '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const escapeHtml = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // ============ ទំព័របញ្ជី៖ search (debounce) ============
    const searchInput = document.querySelector('.search input');
    if (searchInput) {
        let t;
        searchInput.addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => searchInput.closest('form').submit(), 500);
        });
    }

    // ============ ទំព័រលម្អិត៖ សងអ្នកផ្គត់ផ្គង់ ============
    const repayFull = document.getElementById('repayFullBtn');
    if (repayFull) {
        repayFull.addEventListener('click', () => {
            document.getElementById('repayAmount').value = repayFull.dataset.amount;
        });
        document.querySelector('.repay-form').addEventListener('submit', e => {
            const amt = parseFloat(document.getElementById('repayAmount').value) || 0;
            if (!confirm('បញ្ជាក់ការសង ' + money(amt) + ' ?')) e.preventDefault();
        });
    }

    // ============ ទំព័រ Form ទិញចូល ============
    const body = document.getElementById('itemsBody');
    if (!body) return;

    const products = window.PURCHASE_PRODUCTS || [];
    const oldItems = Object.values(window.PURCHASE_OLD || {});
    const isStockKeeper = !!window.IS_STOCK_KEEPER;
    const paidInput = document.getElementById('paidInput');
    const dueDate = document.getElementById('dueDate');
    let rowIndex = 0;
    let payFullMode = false;   // true = Paid ដើរតាម Total ស្វ័យប្រវត្តិ

    const productLabel = p => p.name + (p.code ? ' (' + p.code + ')' : '');

    // ============ Datalist មួយសម្រាប់ស្វែងរក/ច្រោះទំនិញ ============
    let productDatalist = document.getElementById('productsDatalist');
    if (!productDatalist) {
        productDatalist = document.createElement('datalist');
        productDatalist.id = 'productsDatalist';
        products.forEach(p => {
            const opt = document.createElement('option');
            opt.value = productLabel(p);
            productDatalist.appendChild(opt);
        });
        document.body.appendChild(productDatalist);
    }

    function findProductByLabel(label) {
        return products.find(p => productLabel(p) === label);
    }

    function addRow(item) {
        item = item || {};
        const i = rowIndex++;
        const selectedProduct = item.product_id ? products.find(p => String(p.id) === String(item.product_id)) : null;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="it-product">
                <input type="text" class="row-product-search" list="productsDatalist" autocomplete="off" placeholder="-- ស្វែងរក / ជ្រើសទំនិញ --" value="${selectedProduct ? escapeHtml(productLabel(selectedProduct)) : ''}">
                <input type="hidden" name="items[${i}][product_id]" class="row-product" value="${item.product_id || ''}">
            </td>
            <td class="it-qty"><input type="text" inputmode="decimal" data-numeric autocomplete="off" name="items[${i}][qty]" class="row-qty" value="${item.qty || 1}"></td>
            ${isStockKeeper ? '' : `<td class="it-cost"><input type="text" inputmode="decimal" data-numeric autocomplete="off" name="items[${i}][cost_price]" class="row-cost" value="${item.cost_price !== undefined ? item.cost_price : ''}"></td>
            <td class="it-sub text-right row-sub">$0.00</td>`}
            <td class="it-x"><button type="button" class="row-remove" title="ដកចេញ">✕</button></td>`;
        body.appendChild(tr);

        const search = tr.querySelector('.row-product-search');
        const hidden = tr.querySelector('.row-product');
        const cost = tr.querySelector('.row-cost');
        if (cost && item.cost_price === undefined && selectedProduct) {
            cost.value = Number(selectedProduct.cost_price).toFixed(2);
        }

        search.addEventListener('input', () => {
            const p = findProductByLabel(search.value);
            if (!p) {
                hidden.value = '';
                recalc();
                return;
            }
            const dup = [...body.querySelectorAll('.row-product')].some(h => h !== hidden && h.value && h.value === String(p.id));
            if (dup) {
                alert('ទំនិញនេះមានក្នុងបញ្ជីរួចហើយ! សូមកែបរិមាណនៅជួរដែលមាន។');
                search.value = '';
                hidden.value = '';
                recalc();
                return;
            }
            hidden.value = p.id;
            if (cost) cost.value = Number(p.cost_price).toFixed(2);   // តម្លៃដើមចុងក្រោយ (កែបាន)
            recalc();
        });
        tr.querySelector('.row-qty').addEventListener('input', recalc);
        if (cost) cost.addEventListener('input', recalc);
        tr.querySelector('.row-remove').addEventListener('click', () => {
            tr.remove();
            if (!body.querySelector('tr')) addRow();
            recalc();
        });
    }

    function localDateString(d) {
        const pad = n => String(n).padStart(2, '0');
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function recalc() {
        let total = 0;
        body.querySelectorAll('tr').forEach(tr => {
            const q = parseFloat(tr.querySelector('.row-qty').value) || 0;
            const costEl = tr.querySelector('.row-cost');
            const c = costEl ? (parseFloat(costEl.value) || 0) : 0;
            const sub = q * c;
            const subEl = tr.querySelector('.row-sub');
            if (subEl) subEl.textContent = money(sub);
            total += sub;
        });
        total = Math.round(total * 100) / 100;

        if (!document.getElementById('totalAmount')) return; // stock keeper: no payment panel to update

        if (payFullMode) paidInput.value = total.toFixed(2);
        const paid = parseFloat(paidInput.value) || 0;
        const debt = Math.max(0, Math.round((total - paid) * 100) / 100);

        document.getElementById('totalAmount').textContent = money(total);
        document.getElementById('debtAmount').textContent = money(debt);
        document.getElementById('debtRow').classList.toggle('has-debt', debt > 0);

        // ថ្ងៃកំណត់សង៖ បង្ហាញតែពេលមានបំណុល (លំនាំដើម +៣០ ថ្ងៃ)
        document.getElementById('dueField').style.display = debt > 0 ? 'flex' : 'none';
        if (debt > 0 && !dueDate.value) {
            const d = new Date();
            d.setDate(d.getDate() + 30);
            dueDate.value = localDateString(d);
        }

        const over = paid > total + 0.001;
        paidInput.classList.toggle('invalid', over);
        document.getElementById('submitBtn').disabled = over || total <= 0;
    }

    document.getElementById('addRowBtn').addEventListener('click', () => { addRow(); recalc(); });

    const payFullBtn = document.getElementById('payFullBtn');
    const payNoneBtn = document.getElementById('payNoneBtn');
    if (payFullBtn) payFullBtn.addEventListener('click', () => { payFullMode = true; recalc(); });
    if (payNoneBtn) payNoneBtn.addEventListener('click', () => { payFullMode = false; paidInput.value = 0; recalc(); });
    if (paidInput) paidInput.addEventListener('input', () => { payFullMode = false; recalc(); });

    document.getElementById('purchaseForm').addEventListener('submit', e => {
        // ដកជួរដែលមិនទាន់ជ្រើសទំនិញ
        body.querySelectorAll('tr').forEach(tr => { if (!tr.querySelector('.row-product').value) tr.remove(); });

        if (!body.querySelector('tr')) {
            e.preventDefault();
            alert('សូមជ្រើសទំនិញយ៉ាងតិចមួយមុខ!');
            addRow(); recalc();
            return;
        }
        const costEls = [...body.querySelectorAll('.row-cost')];
        if (costEls.length) {
            const emptyCost = costEls.find(c => c.value === '');
            if (emptyCost) {
                e.preventDefault();
                alert('សូមបញ្ចូលតម្លៃដើមសម្រាប់ទំនិញគ្រប់មុខ!');
                emptyCost.focus();
            }
        }
    });

    // ចាប់ផ្តើម៖ យកទិន្នន័យចាស់ (បើ validation error) ឬជួរទទេ ១
    if (oldItems.length) oldItems.forEach(addRow); else addRow();
    recalc();
});