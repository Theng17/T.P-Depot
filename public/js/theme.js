(function () {
    var KEY = 'theme';
    var root = document.documentElement;
    var saved = null;
    try { saved = localStorage.getItem(KEY); } catch (e) {}
    var theme = saved || (window.matchMedia && matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
    root.setAttribute('data-theme', theme);

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '/css/theme.css';
    document.head.appendChild(link);

    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'theme-toggle';
        function paint() {
            var light = root.getAttribute('data-theme') === 'light';
            btn.textContent = light ? '🌙' : '☀️';
            btn.title = btn.ariaLabel = light ? 'Switch to dark mode' : 'Switch to light mode';
        }
        btn.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem(KEY, next); } catch (e) {}
            paint();
        });
        paint();
        document.body.appendChild(btn);
    });
})();
