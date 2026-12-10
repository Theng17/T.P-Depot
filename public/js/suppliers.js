const cfg = window.SUPPLIER_CONFIG;
const modal = document.getElementById('supplierModal');
const form = document.getElementById('supplierForm');

function openModal() {
    document.getElementById('modalTitle').textContent = 'បន្ថែមអ្នកផ្គត់ផ្គង់';
    form.action = cfg.storeUrl;
    document.getElementById('formMethod').value = 'POST';
    ['name', 'phone', 'email', 'address', 'note'].forEach(f => document.getElementById('f_' + f).value = '');
    modal.style.display = 'flex';
    document.getElementById('f_name').focus();
}

function editSupplier(btn) {
    document.getElementById('modalTitle').textContent = 'កែអ្នកផ្គត់ផ្គង់';
    form.action = cfg.baseUrl + '/' + btn.dataset.id;
    document.getElementById('formMethod').value = 'PUT';
    ['name', 'phone', 'email', 'address', 'note'].forEach(f => {
        document.getElementById('f_' + f).value = btn.dataset[f] || '';
    });
    modal.style.display = 'flex';
}

function closeModal() { modal.style.display = 'none'; }

modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// Search (debounce)
const searchInput = document.querySelector('.search input');
if (searchInput) {
    let timer;
    searchInput.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => searchInput.closest('form').submit(), 500);
    });
}

// បើ validation error → បើក modal ម្តងទៀត
if (cfg.reopen) modal.style.display = 'flex';