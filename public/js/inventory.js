document.addEventListener('DOMContentLoaded', function () {

    // ===== Delete with confirmation =====
    document.querySelectorAll('.act-btn.del').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.dataset.id;
            if (!id) return;
            if (confirm('តើអ្នកប្រាកដជាចង់លុបផលិតផលនេះមែនទេ?')) {
                const form = document.getElementById('deleteForm');
                form.action = '/inventory/' + id;
                form.submit();
            }
        });
    });

    // ===== Toggle active/inactive =====
    document.querySelectorAll('.act-btn.toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.dataset.id;
            if (!id) return;
            const form = document.getElementById('toggleForm');
            form.action = '/inventory/' + id + '/toggle';
            form.submit();
        });
    });

    // ===== Auto-submit search (debounce 0.5s) =====
    const searchInput = document.querySelector('.search input[name="search"]');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(() => searchInput.closest('form').submit(), 500);
        });
    }

    // ===== Manage Categories modal =====
    const modal = document.getElementById('addCategoryModal');
    const openBtn = document.getElementById('openAddCategory');
    const closeBtn = document.getElementById('closeAddCategory');
    const cancelBtn = document.getElementById('cancelAddCategory');
    const cancelEditBtn = document.getElementById('cancelCategoryEdit');
    const form = document.getElementById('addCategoryForm');
    const alertBox = document.getElementById('addCategoryAlert');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const idField = document.getElementById('categoryFormId');
    const nameField = document.getElementById('categoryFormName');
    const descField = document.getElementById('categoryFormDescription');
    const formLabel = document.getElementById('categoryFormLabel');
    const saveBtn = document.getElementById('categorySaveBtn');

    function resetFormToCreateMode() {
        form.reset();
        idField.value = '';
        formLabel.textContent = 'ឈ្មោះប្រភេទ *';
        saveBtn.textContent = 'រក្សាទុកប្រភេទ';
        cancelEditBtn.style.display = 'none';
        alertBox.innerHTML = '';
    }

    function closeModal() {
        modal.style.display = 'none';
        resetFormToCreateMode();
    }

    openBtn?.addEventListener('click', () => (modal.style.display = 'flex'));
    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);
    cancelEditBtn?.addEventListener('click', resetFormToCreateMode);

    document.querySelectorAll('.cat-edit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = btn.closest('.category-manage-row');
            idField.value = row.dataset.id;
            nameField.value = row.dataset.name;
            descField.value = row.dataset.description === 'null' ? '' : row.dataset.description;
            formLabel.textContent = 'កែឈ្មោះប្រភេទ *';
            saveBtn.textContent = 'ធ្វើបច្ចុប្បន្នភាពប្រភេទ';
            cancelEditBtn.style.display = 'inline-block';
            alertBox.innerHTML = '';
            nameField.focus();
        });
    });

    document.querySelectorAll('.cat-delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = btn.closest('.category-manage-row');
            const id = row.dataset.id;
            if (!confirm('តើអ្នកប្រាកដជាចង់លុបប្រភេទ "' + row.dataset.name + '" មែនទេ?')) return;

            fetch('/categories/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            })
                .then((res) => res.json().then((data) => ({ status: res.status, data })))
                .then(({ status, data }) => {
                    if (status === 200 && data.success) {
                        window.location.reload();
                    } else {
                        alertBox.innerHTML = '<div class="alert-error">' + (data.message || 'មានបញ្ហា') + '</div>';
                    }
                })
                .catch(() => {
                    alertBox.innerHTML = '<div class="alert-error">មិនអាចភ្ជាប់ទៅ server បានទេ</div>';
                });
        });
    });

    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        saveBtn.disabled = true;

        const editingId = idField.value;
        const url = editingId ? '/categories/' + editingId : '/categories';
        const method = editingId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                name: nameField.value,
                description: descField.value,
            }),
        })
            .then((res) => res.json().then((data) => ({ status: res.status, data })))
            .then(({ status, data }) => {
                if (status === 200 && data.success) {
                    window.location.reload();
                } else if (status === 422) {
                    const messages = Object.values(data.errors || {}).flat().join('<br>');
                    alertBox.innerHTML = '<div class="alert-error">' + (messages || 'Validation error') + '</div>';
                } else {
                    alertBox.innerHTML = '<div class="alert-error">' + (data.message || 'មានបញ្ហា') + '</div>';
                }
            })
            .catch(() => {
                alertBox.innerHTML = '<div class="alert-error">មិនអាចភ្ជាប់ទៅ server បានទេ</div>';
            })
            .finally(() => (saveBtn.disabled = false));
    });
});