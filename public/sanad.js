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
// Assistant: send the question with Ajax and render the JSON answer as text (never as HTML).
const ask = document.querySelector('#ask');
if (ask) {
    const answers = document.querySelector('#answers');
    const input = ask.querySelector('#question');
    const send = ask.querySelector('.ask-row button');
    const add = (tag, text, parent, className) => {
        const element = document.createElement(tag);
        element.textContent = text;
        if (className) element.className = className;
        parent.append(element);
        return element;
    };
    const suggest = (questions, parent) => {
        const group = add('div', '', parent, 'suggestions');
        questions.forEach(question => {
            const button = add('button', question, group, 'secondary');
            button.type = 'button';
            button.dataset.ask = question;
        });
    };
    const submit = async question => {
        if (!question || send.disabled) return;
        send.disabled = true;
        const body = new FormData(ask);
        body.set('question', question);
        input.value = '';
        add('p', question, answers, 'question');
        const reply = add('div', '', answers, 'reply');
        const text = add('p', 'جارٍ البحث…', reply);
        try {
            const response = await fetch(ask.action, {method: 'POST', body, headers: {Accept: 'application/json'}});
            if (response.ok) {
                const data = await response.json();
                text.textContent = data.text;
                if (data.items.length) {
                    const list = add('ul', '', reply);
                    data.items.forEach(item => { add('a', item.label, add('li', '', list)).href = item.url; });
                }
                if (data.suggestions.length) suggest(data.suggestions, reply);
            } else {
                text.textContent = {
                    401: 'انتهت الجلسة. سجّل الدخول من جديد.',
                    419: 'انتهت الجلسة. حدّث الصفحة ثم أعد السؤال.',
                    422: 'اكتب سؤالًا لا يتجاوز 200 حرف.',
                    429: 'أسئلة كثيرة خلال دقيقة. انتظر قليلًا ثم أعد المحاولة.',
                }[response.status] || 'تعذّرت الإجابة الآن. أعد المحاولة.';
            }
        } catch {
            text.textContent = 'تعذّر الاتصال بالخادم. تحقق من الاتصال ثم أعد المحاولة.';
        }
        send.disabled = false;
        answers.scrollTop = reply.offsetTop - answers.offsetTop - 60;
        input.focus({preventScroll: true});
    };
    ask.addEventListener('submit', event => {
        event.preventDefault();
        submit(input.value.trim());
    });
    document.querySelector('.assistant').addEventListener('click', event => {
        if (event.target.dataset.ask) submit(event.target.dataset.ask);
    });
}

document.querySelector('#print')?.addEventListener('click', () => window.print());
