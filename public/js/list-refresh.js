// Shared behaviour for list pages (inventory, customers, purchases, suppliers, dashboard):
// 1) after a search reloads the page, put the cursor back at the end of the search box;
// 2) reload only when the data changed (sale, restock, purchase...), never on a fixed timer.
(function () {
    const CHECK_MS = 3000; // how often to ask "did anything change?" (no reload)

    // 1) Restore focus + cursor in the search box
    const search = document.querySelector('.search input[type="text"]');
    const KEY = 'listSearchFocus:' + location.pathname;
    if (search) {
        search.addEventListener('input', () => sessionStorage.setItem(KEY, '1'));
        if (sessionStorage.getItem(KEY)) {
            sessionStorage.removeItem(KEY);
            search.focus();
            const end = search.value.length;
            search.setSelectionRange(end, end);
        }
    }

    // 2) Reload when the data changes, but never while the user is typing or in a dialog
    function busy() {
        const el = document.activeElement;
        if (el && /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName) && !(el === search && el.value === el.defaultValue)) return true;
        return Array.from(document.querySelectorAll('.modal-overlay')).some(
            (m) => getComputedStyle(m).display !== 'none'
        );
    }

    let version = null;
    let checking = false;

    async function check() {
        if (checking || document.visibilityState !== 'visible') return;
        checking = true;
        try {
            const res = await fetch('/live/version', { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const latest = (await res.json()).version;
            if (version === null) version = latest;
            else if (latest !== version && !busy()) location.reload();
        } catch (e) {
            // offline: try again on the next check
        } finally {
            checking = false;
        }
    }

    check();
    setInterval(check, CHECK_MS);
    document.addEventListener('visibilitychange', check);
})();
