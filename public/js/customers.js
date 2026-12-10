document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.querySelector('.search input[name="search"]');
    if (searchInput) {
        let timer;
        searchInput.addEventListener("input", function () {
            clearTimeout(timer);
            timer = setTimeout(() => searchInput.closest("form").submit(), 500);
        });
    }
});

async function loadHistory(customerId) {
    const body = document.getElementById("historyBody");
    body.innerHTML = '<div class="history-empty">កំពុងផ្ទុក...</div>';

    try {
        const res = await fetch(
            `${window.CUSTOMER_CONFIG.historyUrl}/${customerId}/history-json`,
            {
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": window.CUSTOMER_CONFIG.csrf,
                },
            },
        );
        const data = await res.json();

        let html = `
            <div class="history-customer">
                <div class="cust-avatar">${data.customer.initials}</div>
                <div>
                    <div class="cust-name">${data.customer.name}</div>
                    <div class="cust-type">Since ${data.customer.since}</div>
                </div>
            </div>`;

        if (data.customer.total_debt > 0) {
            html += `
                <div class="debt-summary">
                    <span>បំណុលសរុប (Total Debt)</span>
                    <span class="debt-amount">$${parseFloat(data.customer.total_debt).toFixed(2)}</span>
                </div>`;
        }

        if (data.invoices.length === 0) {
            html += '<div class="history-empty">មិនទាន់មានការទិញ</div>';
        } else {
            data.invoices.forEach((inv) => {
                const isPending = inv.status === "pending";
                html += `
                    <div class="invoice-card ${inv.is_urgent ? "urgent" : ""}">
                        <div class="invoice-top">
                            <div>
                                <div class="invoice-no">Invoice ${inv.invoice_no}</div>
                                <div class="invoice-date">${inv.date}</div>
                            </div>
                            <span class="invoice-badge ${isPending ? "badge-pending" : "badge-paid"}">
                                ${inv.status.toUpperCase()}
                            </span>
                        </div>
                        <div class="invoice-item">
                            <div class="invoice-item-name">${inv.summary}</div>
                            <div class="invoice-amounts">
                                <span class="amt-total">Total: $${parseFloat(inv.total).toFixed(2)}</span>
                                <span class="amt-paid">Paid: $${parseFloat(inv.paid).toFixed(2)}</span>
                            </div>`;

                if (isPending && inv.credit > 0) {
                    // ថ្ងៃសង + ជិតដល់
                    let dueHtml = "";
                    if (inv.due_date) {
                        const urgentClass = inv.is_urgent ? "due-urgent" : "";
                        let daysText = "";
                        if (inv.days_until !== null) {
                            if (inv.days_until < 0)
                                daysText = `ហួស ${Math.abs(inv.days_until)} ថ្ងៃ`;
                            else if (inv.days_until === 0)
                                daysText = "ថ្ងៃនេះ!";
                            else daysText = `នៅ ${inv.days_until} ថ្ងៃ`;
                        }
                        dueHtml = `<div class="due-date ${urgentClass}">📅 ថ្ងៃសង: ${inv.due_date} (${daysText})</div>`;
                    }
                    html += `
                            ${dueHtml}
                            <div class="invoice-debt">
                                <span>នៅជំពាក់: <b>$${parseFloat(inv.credit).toFixed(2)}</b></span>
                                <button class="btn-repay" onclick="openRepay(${inv.id}, ${inv.credit}, '${inv.invoice_no}')">សង</button>
                            </div>`;
                }

                html += `
                        </div>
                    </div>`;
            });
        }

        html += `<button class="history-footer-btn" onclick="window.location.href='/customers/${customerId}/history'">VIEW FULL REPORT</button>`;
        body.innerHTML = html;
    } catch (err) {
        body.innerHTML = '<div class="history-empty">មិនអាចផ្ទុកបាន</div>';
    }
}

function closeHistory() {
    document.getElementById("historyBody").innerHTML =
        '<div class="history-empty">ជ្រើសអតិថិជនដើម្បីមើលប្រវត្តិ</div>';
}

// ===== Repay modal =====
let currentSaleId = null;
let currentCredit = 0;

function openRepay(saleId, credit, invoiceNo) {
    currentSaleId = saleId;
    currentCredit = credit;
    document.getElementById("repayInvoice").textContent = invoiceNo;
    document.getElementById("repayCredit").textContent =
        "$" + parseFloat(credit).toFixed(2);
    document.getElementById("repayInput").value = "";
    document.getElementById("repayInput").max = credit;
    document.getElementById("repayModal").style.display = "flex";
    document.getElementById("repayInput").focus();
}

function closeRepay() {
    document.getElementById("repayModal").style.display = "none";
}

function setRepayFull() {
    document.getElementById("repayInput").value = currentCredit.toFixed(2);
}

async function confirmRepay() {
    const amount = parseFloat(document.getElementById("repayInput").value) || 0;
    if (amount <= 0) {
        alert("សូមបញ្ចូលចំនួនប្រាក់!");
        return;
    }
    if (amount > currentCredit) {
        alert("ចំនួនលើសបំណុល!");
        return;
    }

    try {
        const res = await fetch(
            `${window.CUSTOMER_CONFIG.historyUrl}/repay/${currentSaleId}`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": window.CUSTOMER_CONFIG.csrf,
                    Accept: "application/json",
                },
                body: JSON.stringify({ amount }),
            },
        );
        const data = await res.json();
        if (res.ok) {
            alert(data.message);
            closeRepay();
            location.reload();
        } else {
            alert("បញ្ហា: " + (data.message || "មិនអាចសងបាន"));
        }
    } catch (err) {
        alert("Connection error: " + err.message);
    }
}
