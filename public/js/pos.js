let cart = []; // [{id, name, price, qty}]
let customerDiscount = 0; // %
let customerFrozen = false;

// ===== Add product to cart =====
function addToCart(productId) {
    const card = document.querySelector(
        `.product-card[data-id="${productId}"]`,
    );
    if (!card) return;

    const id = parseInt(card.dataset.id);
    const name = card.dataset.name;
    const price = parseFloat(card.dataset.price);
    const stock = parseInt(card.dataset.stock);

    // ===== ⭐ ហាមបន្ថែម បើស្តុក ០ =====
    if (stock <= 0) {
        alert(`ផលិតផល "${name}" អស់ស្តុក (Out of stock) — មិនអាចលក់បាន!`);
        return;
    }

    const existing = cart.find((i) => i.id === id);
    if (existing) {
        if (existing.qty < stock) {
            existing.qty = Math.round((existing.qty + 1) * 100) / 100;
        } else {
            alert(`ស្តុក "${name}" មានត្រឹម ${stock} ប៉ុណ្ណោះ!`);
        }
    } else {
        cart.push({ id, name, price, qty: 1, stock });
    }
    renderCart();
}

// ===== Change qty (+/- buttons) =====
function changeQty(id, delta) {
    const item = cart.find((i) => i.id === id);
    if (!item) return;
    item.qty = Math.round((item.qty + delta) * 100) / 100;
    if (item.qty <= 0) {
        cart = cart.filter((i) => i.id !== id);
    } else if (item.qty > item.stock) {
        item.qty = item.stock;
        alert("ស្តុកមិនគ្រប់គ្រាន់!");
    }
    renderCart();
}

// ===== Set qty directly (typed, supports fractional like 0.5) =====
function setQty(id, value) {
    const item = cart.find((i) => i.id === id);
    if (!item) return;
    let qty = parseFloat(value);
    if (isNaN(qty) || qty <= 0) {
        cart = cart.filter((i) => i.id !== id);
        renderCart();
        return;
    }
    if (qty > item.stock) {
        qty = item.stock;
        alert("ស្តុកមិនគ្រប់គ្រាន់!");
    }
    item.qty = Math.round(qty * 100) / 100;
    renderCart();
}

// ===== Select customer (apply discount) =====
function selectCustomer() {
    const select = document.getElementById("customerSelect");
    const opt = select.options[select.selectedIndex];
    customerDiscount = parseFloat(opt.dataset.discount || 0);
    customerFrozen = opt.dataset.frozen === "1";
    if (customerFrozen) {
        alert(
            `អតិថិជន "${opt.textContent.trim()}" ត្រូវបានទប់ស្កាត់ — មានបំណុលហួសកំណត់សង!\n\nសូមទូទាត់បំណុលចាស់សិន មុននឹងទិញបន្ថែម។`,
        );
    }
    renderCart();
}

// ===== Render cart + totals =====
function renderCart() {
    const container = document.getElementById("cartItems");
    const empty = document.getElementById("cartEmpty");

    if (cart.length === 0) {
        container.innerHTML =
            '<div class="cart-empty">មិនទាន់មានទំនិញ — ចុច + ដើម្បីបន្ថែម</div>';
    } else {
        let html = "";
        cart.forEach((item) => {
            html += `
                <div class="cart-item">
                    <div class="cart-item-ic">📦</div>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-unit">$${item.price.toFixed(2)} per unit</div>
                    </div>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="changeQty(${item.id}, -1)">-</button>
                        <input type="text" inputmode="decimal" data-numeric autocomplete="off" class="qty-num-input"
                            value="${item.qty}" onchange="setQty(${item.id}, this.value)">
                        <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                    <div class="cart-item-price">$${(item.price * item.qty).toFixed(2)}</div>
                </div>`;
        });
        container.innerHTML = html;
    }
    updateTotals();
}

// ===== Calculate totals =====
function updateTotals() {
    const taxRate = window.POS_CONFIG.taxRate;
    let subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);

    const discountAmount = subtotal * (customerDiscount / 100);
    const afterDiscount = subtotal - discountAmount;
    const taxAmount = afterDiscount * (taxRate / 100);
    const grandTotal = afterDiscount + taxAmount;

    document.getElementById("subtotal").textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById("taxAmount").textContent =
        `$${taxAmount.toFixed(2)}`;
    document.getElementById("grandTotal").textContent =
        `$${grandTotal.toFixed(2)}`;

    // Discount row
    const discountRow = document.getElementById("discountRow");
    if (customerDiscount > 0 && subtotal > 0) {
        discountRow.style.display = "flex";
        document.getElementById("discountLabel").textContent =
            `(${customerDiscount}%)`;
        document.getElementById("discountAmount").textContent =
            `-$${discountAmount.toFixed(2)}`;
    } else {
        discountRow.style.display = "none";
    }
}

// ===== Save sale =====
let pendingAction = null;

// ===== ចុច PAY NOW → បើក modal =====
function saveSale(action) {
    if (cart.length === 0) {
        alert("សូមបន្ថែមទំនិញជាមុនសិន!");
        return;
    }
    if (!document.getElementById("customerSelect").value) {
        alert("ការលក់ត្រូវភ្ជាប់ជាមួយអតិថិជនពិតប្រាកដ! សូមជ្រើសរើស ឬបង្កើតអតិថិជនថ្មី។");
        return;
    }
    if (customerFrozen) {
        alert("អតិថិជននេះត្រូវបានទប់ស្កាត់ — មានបំណុលហួសកំណត់សង! សូមទូទាត់បំណុលចាស់សិន មុននឹងទិញបន្ថែម។");
        return;
    }
    pendingAction = action;

    const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);

    // រក្សាទុក subtotal ដើម្បីគណនាឡើងវិញពេលកែ discount ក្នុង modal
    document.getElementById("paymentModal").dataset.subtotal = subtotal.toFixed(2);

    const discountInput = document.getElementById("modalDiscountInput");
    discountInput.value = customerDiscount;
    discountInput.disabled = false;

    document.getElementById("paidInput").value = "";
    document.getElementById("paymentMethodInput").value = "cash";
    document.getElementById("changeRow").style.display = "none";
    document.getElementById("creditRow").style.display = "none";
    document.getElementById("dueDateField").style.display = "none";

    recalcModalTotal();

    document.getElementById("paymentModal").style.display = "flex";
    document.getElementById("paidInput").focus();
}

// ===== គណនា Total ក្នុង modal ពេល discount ត្រូវបានកែ =====
function recalcModalTotal() {
    const taxRate = window.POS_CONFIG.taxRate;
    const subtotal = parseFloat(document.getElementById("paymentModal").dataset.subtotal) || 0;
    let discountPct = parseFloat(document.getElementById("modalDiscountInput").value) || 0;
    discountPct = Math.min(100, Math.max(0, discountPct));

    const discountAmount = subtotal * (discountPct / 100);
    const afterDiscount = subtotal - discountAmount;
    const taxAmount = afterDiscount * (taxRate / 100);
    const grandTotal = afterDiscount + taxAmount;

    document.getElementById("payTotal").textContent = `$${grandTotal.toFixed(2)}`;
    document.getElementById("paymentModal").dataset.total = grandTotal.toFixed(2);

    calcPayment();
}

function closePaymentModal() {
    document.getElementById("paymentModal").style.display = "none";
}

// ===== គណនា change / credit ពេលវាយប្រាក់ =====
function calcPayment() {
    const total = parseFloat(
        document.getElementById("paymentModal").dataset.total,
    );
    const paid = parseFloat(document.getElementById("paidInput").value) || 0;

    const change = Math.max(0, paid - total);
    const credit = Math.max(0, total - paid);

    const changeRow = document.getElementById("changeRow");
    const creditRow = document.getElementById("creditRow");
    const dueDateField = document.getElementById("dueDateField");

    if (change > 0) {
        changeRow.style.display = "flex";
        document.getElementById("changeAmount").textContent =
            `$${change.toFixed(2)}`;
    } else {
        changeRow.style.display = "none";
    }

    if (credit > 0) {
        creditRow.style.display = "flex";
        document.getElementById("creditAmount").textContent =
            `$${credit.toFixed(2)}`;
        dueDateField.style.display = "block";
        // default due date = 30 ថ្ងៃក្រោយ
        if (!document.getElementById("dueDateInput").value) {
            const d = new Date();
            d.setDate(d.getDate() + 30);
            document.getElementById("dueDateInput").value = d
                .toISOString()
                .split("T")[0];
        }
    } else {
        creditRow.style.display = "none";
        dueDateField.style.display = "none";
    }
}

// ===== Quick buttons =====
function setExact() {
    const total = document.getElementById("paymentModal").dataset.total;
    document.getElementById("paidInput").value = total;
    calcPayment();
}
function setHalf() {
    const total = parseFloat(
        document.getElementById("paymentModal").dataset.total,
    );
    document.getElementById("paidInput").value = (total / 2).toFixed(2);
    calcPayment();
}

// ===== បញ្ជាក់ → save ទៅ backend =====
async function confirmPayment() {
    const total = parseFloat(
        document.getElementById("paymentModal").dataset.total,
    );
    const paid = parseFloat(document.getElementById("paidInput").value) || 0;

    if (paid <= 0) {
        alert("សូមបញ្ចូលចំនួនប្រាក់!");
        return;
    }

    const customerId = document.getElementById("customerSelect").value;
    const credit = Math.max(0, total - paid);

    if (!customerId) {
        alert("ការលក់ត្រូវភ្ជាប់ជាមួយអតិថិជនពិតប្រាកដ! សូមជ្រើសរើស ឬបង្កើតអតិថិជនថ្មី។");
        return;
    }

    const modalDiscount = parseFloat(document.getElementById("modalDiscountInput").value) || 0;

    const payload = {
        customer_id: customerId,
        items: cart.map((i) => ({
            product_id: i.id,
            qty: i.qty,
            price: i.price,
        })),
        discount_pct: modalDiscount,
        paid_amount: paid,
        payment_method: document.getElementById("paymentMethodInput").value,
        due_date: document.getElementById("dueDateInput").value || null,
    };

    try {
        const res = await fetch(window.POS_CONFIG.storeSaleUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.POS_CONFIG.csrf,
                Accept: "application/json",
            },
            body: JSON.stringify(payload),
        });

        const data = await res.json();
        if (res.ok) {
            // Reset cart
            cart = [];
            customerDiscount = 0;
            customerFrozen = false;
            document.getElementById("customerSelect").value = "";
            closePaymentModal();
            renderCart();

            // ===== បើក invoice =====
            // បើ printer ភ្ជាប់ → auto print (បន្ថែម ?auto=1)
            // បើ test ជាមួយ professor → បង្ហាញ invoice (ចុច Print ដោយដៃ)
            const AUTO_PRINT = false; // ← ប្ដូរ true ពេលភ្ជាប់ printer ពិត
            const url = data.print_url + (AUTO_PRINT ? "?auto=1" : "");
            window.location.href = url; // បើក invoice ក្នុង window ដដែល (មាន Back)
        } else {
            alert("បញ្ហា: " + (data.message || "មិនអាចរក្សាទុកបាន"));
        }
    } catch (err) {
        alert("Connection error: " + err.message);
    }
}

// ===== Product search + category filter =====
let activeCategory = "all";

function applyProductFilters() {
    const term = document.getElementById("productSearch").value.toLowerCase();
    document.querySelectorAll(".product-card").forEach((card) => {
        const name = card.dataset.name.toLowerCase();
        const matchesSearch = name.includes(term);
        const matchesCategory = activeCategory === "all" || card.dataset.category === activeCategory;
        card.style.display = matchesSearch && matchesCategory ? "" : "none";
    });
}

document.getElementById("productSearch").addEventListener("input", applyProductFilters);

document.querySelectorAll(".category-pill").forEach((pill) => {
    pill.addEventListener("click", function () {
        document.querySelectorAll(".category-pill").forEach((p) => p.classList.remove("active"));
        this.classList.add("active");
        activeCategory = this.dataset.category;
        applyProductFilters();
    });
});

function openNewCustomer() {
    window.location.href = "/customers/create";
}

// Init
renderCart();

// Coming back (Back button) from the invoice shows a cached copy of this page
// with the old stock numbers — reload so the stock reflects the sale just made.
window.addEventListener("pageshow", (e) => {
    const nav = performance.getEntriesByType("navigation")[0];
    if (e.persisted || (nav && nav.type === "back_forward")) {
        window.location.reload();
    }
});
