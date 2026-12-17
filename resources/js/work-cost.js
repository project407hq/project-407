const money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
const hours = new Intl.NumberFormat('en-US', { maximumFractionDigits: 1 });

export function annualCost({ people, minutes, days, rate }) {
    const time = people * minutes * days / 60;

    return { time, cost: time * rate };
}

export function setupWorkCost(section) {
    const controls = section.querySelector('[data-cost-controls]');
    const fields = [...controls.querySelectorAll('[data-cost]')];
    const total = section.querySelector('[data-cost-total]');
    const summary = section.querySelector('[data-cost-summary]');
    const duration = section.querySelector('[data-cost-hours]');
    const dial = section.querySelector('.cost-dial svg');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let frame;
    let displayed = 0;
    let interacted = false;

    function update(animate) {
        cancelAnimationFrame(frame);
        summary.setAttribute('aria-busy', 'true');
        const invalid = fields.find(field => !field.validity.valid);
        if (invalid) {
            total.textContent = '—';
            duration.textContent = 'Use whole numbers from ' + invalid.min + ' to ' + invalid.max;
            summary.setAttribute('aria-busy', 'false');
            return;
        }

        const values = Object.fromEntries(fields.map(field => [field.dataset.cost, field.valueAsNumber]));
        const { cost, time } = annualCost(values);
        const label = time < 0.1 ? 'Under 0.1' : hours.format(time);
        duration.textContent = label + (label === '1' ? ' hour' : ' hours') + ' a year';
        dial.style.rotate = (values.minutes - 30) * 0.75 + 'deg';
        const from = displayed;
        const start = performance.now();
        function draw(now) {
            const progress = !animate || motion.matches ? 1 : Math.min(1, (now - start) / 260);
            displayed = from + (cost - from) * (1 - (1 - progress) ** 3);
            total.textContent = displayed < 0.5 ? '<$1' : money.format(displayed);
            total.classList.toggle('long-total', total.textContent.length > 9);
            if (progress < 1) {
                frame = requestAnimationFrame(draw);
            } else {
                summary.setAttribute('aria-busy', 'false');
            }
        }
        draw(start);
    }

    for (const field of fields) {
        const range = controls.querySelector('[data-range="' + field.dataset.cost + '"]');
        const sync = (event) => {
            if (event?.target === range) {
                field.value = range.value;
            }
            if (field.validity.valid) {
                range.value = field.value;
            }
            range.style.setProperty('--position', (range.valueAsNumber - 1) / (Number(range.max) - 1) * 100 + '%');
        };
        field.addEventListener('input', sync);
        range.addEventListener('input', sync);
        sync();
    }

    controls.addEventListener('input', () => {
        update(true);
        if (!interacted) {
            interacted = true;
            section.dispatchEvent(new CustomEvent('work-cost-adjusted', { bubbles: true }));
        }
    });
    controls.querySelector('[data-cost-reset]').addEventListener('click', () => {
        for (const field of fields) {
            field.value = field.defaultValue;
            field.dispatchEvent(new Event('input'));
        }
        update(true);
    });
    controls.hidden = false;
    update(false);
}
