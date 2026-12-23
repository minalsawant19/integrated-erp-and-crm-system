(() => {
    const root = document.querySelector('.hr-dashboard');
    if (!root) return;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const formatter = new Intl.NumberFormat('en-US');
    if (!reducedMotion.matches) {
        root.querySelectorAll('[data-hr-count]').forEach(element => {
            const target = Number(element.dataset.hrCount);
            if (!Number.isFinite(target) || target <= 0) return;
            const start = performance.now();
            const animate = time => {
                const progress = Math.min(1, (time - start) / 650);
                element.textContent = formatter.format(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                if (progress < 1) requestAnimationFrame(animate);
            };
            requestAnimationFrame(animate);
        });
    }

    const picker = root.querySelector('.hr-month-picker');
    const trigger = root.querySelector('#hr-month-trigger');
    const panel = root.querySelector('#hr-month-panel');
    const grid = root.querySelector('#hr-month-grid');
    const yearLabel = root.querySelector('#hr-year-label');
    const previous = root.querySelector('#hr-year-prev');
    const next = root.querySelector('#hr-year-next');
    let year = Number(picker.dataset.year);
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    function renderMonths() {
        yearLabel.textContent = year;
        previous.disabled = year <= 1900;
        next.disabled = year >= 2100;
        grid.replaceChildren();
        months.forEach((name, index) => {
            const value = year + '-' + String(index + 1).padStart(2, '0');
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = name;
            button.setAttribute('aria-label', name + ' ' + year);
            if (value === picker.dataset.month) {
                button.classList.add('selected');
                button.setAttribute('aria-current', 'date');
            }
            button.addEventListener('click', () => {
                const url = new URL('homepage.php', window.location.href);
                url.searchParams.set('month', value);
                window.location.href = url.toString();
            });
            grid.appendChild(button);
        });
    }
    function closePicker() {
        panel.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
    }
    trigger.addEventListener('click', () => {
        if (!panel.hidden) { closePicker(); return; }
        renderMonths();
        panel.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
    });
    previous.addEventListener('click', () => { if (year > 1900) { year--; renderMonths(); } });
    next.addEventListener('click', () => { if (year < 2100) { year++; renderMonths(); } });
    document.addEventListener('click', event => { if (!picker.contains(event.target)) closePicker(); });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden) { closePicker(); trigger.focus(); }
    });
})();