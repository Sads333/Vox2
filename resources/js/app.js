

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const sidebar = document.querySelector('#sidebar');
const menu = document.querySelector('.sidebar-toggle');

if (sidebar && menu) {
    const setMenu = open => {
        sidebar.classList.toggle('open', open);
        menu.setAttribute('aria-expanded', String(open));
    };

    menu.addEventListener('click', () => setMenu(!sidebar.classList.contains('open')));
    document.addEventListener('click', event => {
        if (!sidebar.contains(event.target) && !menu.contains(event.target)) setMenu(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && sidebar.classList.contains('open')) {
            setMenu(false);
            menu.focus();
        }
    });
}

document.querySelector('.auth-page .theme-toggle, .app-shell .theme-toggle')?.addEventListener('click', () => {
    const dark = document.body.classList.toggle('dark');
    document.documentElement.classList.toggle('dark', dark);
});
