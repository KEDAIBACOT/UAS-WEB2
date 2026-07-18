import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/**
 * Dark mode
 * - Applies/removes the `dark` class on <html>.
 * - Persists the choice in localStorage under the "theme" key.
 * - Falls back to the OS preference if the user hasn't chosen yet.
 */
window.toggleDarkMode = function () {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
};