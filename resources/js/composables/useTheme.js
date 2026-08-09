import { ref } from 'vue';

const isDark = ref(false);

const readStoredTheme = () => {
    try {
        return localStorage.getItem('theme');
    } catch {
        return null;
    }
};

const writeStoredTheme = (value) => {
    try {
        localStorage.setItem('theme', value);
    } catch {
        // Storage unavailable (private mode / disabled cookies) — fall back to in-memory state.
    }
};

const applyTheme = () => {
    document.documentElement.classList.toggle('dark', isDark.value);
    writeStoredTheme(isDark.value ? 'dark' : 'light');
};

const initTheme = () => {
    const stored = readStoredTheme();
    if (stored) {
        isDark.value = stored === 'dark';
    } else {
        isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    applyTheme();
};

const toggleTheme = () => {
    isDark.value = !isDark.value;
    applyTheme();
};

export { initTheme };

export function useTheme() {
    return {
        isDark,
        toggleTheme,
        initTheme,
    };
}
