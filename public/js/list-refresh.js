// Shared behaviour for list pages (inventory, customers, purchases, suppliers, dashboard):
// 1) after a search reloads the page, put the cursor back at the end of the search box;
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
})();
