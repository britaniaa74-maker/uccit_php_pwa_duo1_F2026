document.documentElement.classList.add("js-navigation");
// Small progressive enhancements. Links, dropdowns and course search work without JS.
const dropdowns = [...document.querySelectorAll('.portal-dropdown')];
dropdowns.forEach(menu => {
    menu.addEventListener('toggle', () => {
        if (menu.open) dropdowns.forEach(other => { if (other !== menu) other.open = false; });
    });
});
document.addEventListener('click', event => {
    dropdowns.forEach(menu => { if (!menu.contains(event.target)) menu.open = false; });
});
function closeMenus() {
    dropdowns.forEach(menu => { menu.open = false; });
    document.body.classList.remove('public-menu-open', 'admin-menu-open');
    document.querySelectorAll('.public-menu-toggle, .admin-menu-toggle').forEach(button => button.setAttribute('aria-expanded', 'false'));
}
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        const open = dropdowns.find(menu => menu.open);
        if (open) open.querySelector('summary').focus();
        else if (document.body.classList.contains('admin-menu-open')) document.querySelector('.admin-menu-toggle')?.focus();
        else if (document.body.classList.contains('public-menu-open')) document.querySelector('.public-menu-toggle')?.focus();
        closeMenus();
    }
});
for (const [selector, className] of [['.public-menu-toggle','public-menu-open'],['.admin-menu-toggle','admin-menu-open']]) {
    document.querySelector(selector)?.addEventListener('click', event => {
        const open = document.body.classList.toggle(className);
        event.currentTarget.setAttribute('aria-expanded', String(open));
    });
}
document.querySelector('.menu-shade')?.addEventListener('click', closeMenus);
document.querySelector('.course-search-form')?.addEventListener('submit', () => {
    // Allow normal submission. Never disable the button: browser back stays usable.
    document.querySelector('.course-search-panel').setAttribute('aria-busy', 'true');
});
window.addEventListener('pageshow', () => document.querySelector('.course-search-panel')?.removeAttribute('aria-busy'));
