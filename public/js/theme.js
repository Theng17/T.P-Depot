(function () {
    var KEY = 'theme';
    var root = document.documentElement;
    var saved = null;
    try { saved = localStorage.getItem(KEY); } catch (e) {}
    var theme = saved || 'light';
    root.setAttribute('data-theme', theme);

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '/css/theme.css';
    document.head.appendChild(link);

    var font = document.createElement('link');
    font.rel = 'stylesheet';
    font.href = 'https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap';
    document.head.appendChild(font);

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
