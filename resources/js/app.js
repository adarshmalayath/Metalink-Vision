// Navbar dropdowns: open on hover, click or keyboard; close on Escape, outside click or focus leaving.
document.querySelectorAll('[data-dropdown]').forEach((root) => {
    const trigger = root.querySelector('[data-dropdown-trigger]');
    const panel = root.querySelector('[data-dropdown-panel]');
    let closeTimer;

    const setOpen = (open) => {
        clearTimeout(closeTimer);
        root.toggleAttribute('data-open', open);
        trigger.setAttribute('aria-expanded', String(open));
    };
    const isOpen = () => root.hasAttribute('data-open');
    const links = () => [...panel.querySelectorAll('a')];

    root.addEventListener('mouseenter', () => setOpen(true));
    root.addEventListener('mouseleave', () => { closeTimer = setTimeout(() => setOpen(false), 150); });
    trigger.addEventListener('click', () => setOpen(!isOpen()));

    trigger.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            e.stopPropagation();
            setOpen(true);
            links()[0]?.focus();
        }
    });
    root.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen()) {
            setOpen(false);
            trigger.focus();
        }
        const items = links();
        const i = items.indexOf(document.activeElement);
        if (i === -1) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            items[(i + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length].focus();
        }
    });
    root.addEventListener('focusout', (e) => {
        if (!root.contains(e.relatedTarget)) setOpen(false);
    });
    document.addEventListener('click', (e) => {
        if (!root.contains(e.target)) setOpen(false);
    });
});
