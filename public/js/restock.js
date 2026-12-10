document.addEventListener('DOMContentLoaded', function () {

    const qtyInput = document.querySelector('input[name="qty"]');
    const stockNum = document.querySelector('.stock-num');

    // ===== Live preview: បង្ហាញស្តុកថ្មីពេលវាយចំនួន =====
    if (qtyInput && stockNum) {
        // អានស្តុកបច្ចុប្បន្នពី data attribute (ឬ text)
        const currentText = stockNum.textContent.trim();
        const currentStock = parseInt(currentText.replace(/[^0-9]/g, '')) || 0;
        const unit = currentText.replace(/[0-9,]/g, '').trim();

        // បង្កើត element preview
        const preview = document.createElement('div');
        preview.style.cssText = 'margin-top:8px;font-size:13px;color:#10b981;';
        qtyInput.parentElement.appendChild(preview);

        qtyInput.addEventListener('input', function () {
            const add = parseInt(this.value) || 0;
            if (add > 0) {
                const newStock = currentStock + add;
                preview.textContent = `ស្តុកថ្មីនឹងក្លាយជា៖ ${newStock.toLocaleString()} ${unit}`;
            } else {
                preview.textContent = '';
            }
        });
    }

    // ===== Confirm before submit =====
    const form = document.querySelector('form[action*="restock"]');
    if (form) {
        form.addEventListener('submit', function (e) {
            const qty = parseInt(qtyInput.value) || 0;
            if (qty < 1) {
                e.preventDefault();
                alert('សូមបញ្ចូលចំនួនត្រឹមត្រូវ (យ៉ាងតិច ១)');
                qtyInput.focus();
                return;
            }
            if (!confirm(`បន្ថែមស្តុក ${qty} មែនទេ?`)) {
                e.preventDefault();
            }
        });
    }
});