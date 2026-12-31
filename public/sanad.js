const sidebar = document.querySelector('#sidebar');
const menu = document.querySelector('.menu');
if (menu) {
    const toggle = open => {
        sidebar.classList.toggle('open', open);
        menu.setAttribute('aria-expanded', String(open));
    };
    menu.addEventListener('click', () => {
        toggle(!sidebar.classList.contains('open'));
        if (sidebar.classList.contains('open')) sidebar.querySelector('a').focus();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && sidebar.classList.contains('open')) {
            toggle(false);
            menu.focus();
        }
    });
    document.addEventListener('click', event => {
        if (!sidebar.contains(event.target) && !menu.contains(event.target)) toggle(false);
    });
    sidebar.addEventListener('focusout', event => {
        if (event.relatedTarget && !sidebar.contains(event.relatedTarget) && event.relatedTarget !== menu) toggle(false);
    });
}

const reveal = document.querySelector('.password button');
if (reveal) {
    reveal.hidden = false;
    reveal.addEventListener('click', () => {
        const password = document.querySelector('#password');
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        reveal.textContent = show ? 'إخفاء' : 'إظهار';
    });
}

// Keep the original column labels next to their values on small screens.
document.querySelectorAll('table').forEach(table => {
    const labels = Array.from(table.querySelectorAll('th'), th => th.textContent);
    table.querySelectorAll('tbody tr').forEach(row => {
        Array.from(row.cells).forEach((cell, index) => {
            if (cell.colSpan === 1) cell.dataset.label = labels[index];
        });
    });
    table.classList.add('responsive');
});

const child = document.querySelector('#orphan_id');
const links = document.querySelectorAll('#need_id, #sponsorship_id');
if (child && links.length) {
    const filterLinks = () => {
        links.forEach(select => {
            select.querySelectorAll('option[data-child]').forEach(option => {
                const mismatch = option.dataset.child !== child.value;
                if (mismatch && option.selected) select.value = '';
                option.hidden = mismatch;
                option.disabled = mismatch;
            });
            select.disabled = !child.value;
        });
    };
    child.addEventListener('change', filterLinks);
    filterLinks();
}

document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});