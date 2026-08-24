function applyInitialTheme() {
    try {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (stored === 'dark' || (!stored && prefersDark)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    } catch (e) {
        // ignore
    }
}

function toggleTheme() {
    try {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        try { window.dispatchEvent(new CustomEvent('theme:changed', { detail: { isDark } })); } catch (e) {}
        return isDark;
    } catch (e) {
        return null;
    }
}

function setTheme(theme) {
    try {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
            try { window.dispatchEvent(new CustomEvent('theme:changed', { detail: { isDark: true } })); } catch (e) {}
        } else if (theme === 'light') {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
            try { window.dispatchEvent(new CustomEvent('theme:changed', { detail: { isDark: false } })); } catch (e) {}
        }
    } catch (e) {}
}

applyInitialTheme();

window.theme = {
    toggle: toggleTheme,
    set: setTheme,
    applyInitial: applyInitialTheme,
};

export { toggleTheme, setTheme, applyInitialTheme };
