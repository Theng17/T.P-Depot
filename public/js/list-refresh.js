// Shared behaviour for list pages (inventory, customers, purchases, suppliers, dashboard):
// 1) after a search reloads the page, put the cursor back at the end of the search box;
// 2) auto-refresh the page so new sales / purchases / stock changes appear without F5.
(function () {
    const REFRESH_MS = 15000;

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

    // 2) Auto refresh only when it is safe (never interrupt the user)
    function busy() {
        const el = document.activeElement;
        if (el && el !== search && /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName)) return true;
        return Array.from(document.querySelectorAll('.modal-overlay')).some(
            (m) => getComputedStyle(m).display !== 'none'
        );
    }

    function maybeRefresh() {
        if (document.visibilityState === 'visible' && !busy()) location.reload();
    }

    let lastHidden = 0;
    setInterval(maybeRefresh, REFRESH_MS);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') lastHidden = Date.now();
        else if (Date.now() - lastHidden > 3000) maybeRefresh();
    });
})();
