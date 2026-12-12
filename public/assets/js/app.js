(() => {
    const body = document.body;
    const toggle = document.querySelector('[data-theme-toggle]');
    const icon = document.querySelector('[data-theme-icon]');
    const storedTheme = localStorage.getItem('akahalu-theme');
    const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches;
    const initialTheme = storedTheme || (prefersDark ? 'dark' : 'light');

    function applyTheme(theme) {
        body.dataset.theme = theme;
        document.documentElement.setAttribute('data-bs-theme', theme);
        if (icon) icon.textContent = theme === 'dark' ? '☀' : '☾';
        if (toggle) toggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    }

    applyTheme(initialTheme);
    toggle?.addEventListener('click', () => {
        const nextTheme = body.dataset.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('akahalu-theme', nextTheme);
        applyTheme(nextTheme);
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', () => {
            const nav = document.querySelector('#mainNav');
            if (nav?.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(nav).hide();
            }
        });
    });
})();
