/* Northbridge Alumni — small progressive enhancements shared by every page. */
(() => {
    // Spinner + double-submit guard on form buttons
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented || form.dataset.noLoading !== undefined) return;
        const btn = e.submitter || form.querySelector('button[type=submit], button:not([type])');
        if (btn && btn.classList.contains('btn')) {
            setTimeout(() => btn.classList.add('is-loading'), 0);
        }
    });

    // Confirm dialogs: <button data-confirm="Delete this?"> (also on a <form> or <a>).
    // Uses an in-page dialog instead of window.confirm(), which some browsers and embedded
    // previews block — that made approve/delete/send buttons silently do nothing.
    const askBox = (message) => new Promise((resolve) => {
        const d = document.createElement('dialog');
        d.className = 'confirm-dialog';
        d.setAttribute('aria-labelledby', 'confirm-msg');
        d.innerHTML = '<p id="confirm-msg" class="confirm-msg"></p><div class="confirm-actions">'
            + '<button type="button" class="btn-secondary" value="no">Cancel</button>'
            + '<button type="button" class="btn-primary" value="yes">Yes, continue</button></div>';
        d.querySelector('#confirm-msg').textContent = message;
        let done = false;
        const finish = (ok) => {
            if (done) return;
            done = true;
            if (d.open) d.close();
            d.remove();
            resolve(ok);
        };
        d.addEventListener('click', (ev) => {
            const b = ev.target.closest('button');
            if (b) finish(b.value === 'yes');
            else if (ev.target === d) finish(false); // click on the backdrop
        });
        d.addEventListener('cancel', (ev) => { ev.preventDefault(); finish(false); }); // Esc
        d.addEventListener('close', () => finish(false));
        document.body.appendChild(d);
        d.showModal();
        d.querySelector('[value="yes"]').focus();
    });

    document.addEventListener('click', (e) => {
        const el = e.target.closest('[data-confirm]');
        if (!el) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        const btn = e.target.closest('button, input[type=submit]');
        askBox(el.dataset.confirm).then((ok) => {
            if (!ok) return;
            if (el.tagName === 'A') { window.location.href = el.href; return; }
            const form = (btn && btn.form) || el.closest('form') || (el.tagName === 'FORM' ? el : null);
            if (form) form.requestSubmit(btn && btn.form === form ? btn : undefined);
        });
    }, true);

    // Flash messages fade out after a while (errors stay)
    document.querySelectorAll('[data-flash="success"]').forEach((el) => {
        setTimeout(() => { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 5000);
    });

    // Mobile sidebar (staff)
    const sb = document.getElementById('sidebar');
    const bd = document.getElementById('sidebar-backdrop');
    const toggle = (open) => { if (!sb) return; sb.classList.toggle('-translate-x-full', !open); bd.classList.toggle('hidden', !open); };
    document.getElementById('sidebar-toggle')?.addEventListener('click', () => toggle(true));
    bd?.addEventListener('click', () => toggle(false));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') toggle(false); });

    // Close <details> menus when clicking elsewhere
    document.addEventListener('click', (e) => {
        document.querySelectorAll('details[data-menu][open]').forEach((d) => { if (!d.contains(e.target)) d.removeAttribute('open'); });
    });
})();

/* Phones: label each table cell with its column name so rows can stack as cards (see app.css). */
(() => {
    document.querySelectorAll('table.data-table').forEach((table) => {
        const heads = [...table.querySelectorAll('thead th')].map((th) => th.textContent.trim());
        table.querySelectorAll('tbody tr').forEach((tr) => {
            [...tr.children].forEach((td, i) => { if (heads[i] && !td.hasAttribute('data-label')) td.setAttribute('data-label', heads[i]); });
        });
    });
})();
