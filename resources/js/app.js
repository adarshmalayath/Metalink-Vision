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

// Auth pages: show/hide password, strength meter, and a busy state on submit.
document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    const input = document.getElementById(btn.dataset.passwordToggle);
    btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(show));
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.querySelector('.eye-open').classList.toggle('hidden', show);
        btn.querySelector('.eye-closed').classList.toggle('hidden', !show);
    });
});

const strengthInput = document.querySelector('[data-strength-input]');
const strengthMeter = document.querySelector('[data-strength-meter]');
if (strengthInput && strengthMeter) {
    const label = strengthMeter.querySelector('[data-strength-label]');
    const hint = label.textContent;
    const words = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    strengthInput.addEventListener('input', () => {
        const v = strengthInput.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 14) score++;
        if (!v) score = 0;
        strengthMeter.dataset.strength = String(score);
        label.textContent = score ? `${words[score]} password` : hint;
    });
}

document.querySelectorAll('.auth-card form').forEach((form) => {
    form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Please wait…'; }
    });
});
