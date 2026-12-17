export function registerAnalyticsTracking(eventTarget, trackEvent) {
    const started = new WeakSet();
    eventTarget.addEventListener('input', (event) => {
        const form = event.target.closest?.('form[name="project_inquiry"]');
        if (form && !started.has(form) && event.target.id !== 'website') {
            started.add(form);
            trackEvent('inquiry_start', { form_name: 'project_inquiry' });
        }
    });

    eventTarget.addEventListener('work-cost-adjusted', () => trackEvent('calculator_engaged', {}));

    const pricing = eventTarget.querySelector?.('#pricing');
    if (pricing && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                observer.disconnect();
                trackEvent('pricing_view', {});
            }
        }, { rootMargin: '0px 0px -20% 0px' });
        observer.observe(pricing);
    }

    eventTarget.addEventListener('project-inquiry-attempted', () => {
        trackEvent('inquiry_submit_attempt', { form_name: 'project_inquiry' });
    });

    eventTarget.addEventListener('project-inquiry-failed', (event) => {
        const reasons = new Set([
            'validation', 'rate_limited', 'server', 'session_expired', 'network', 'request',
        ]);

        if (reasons.has(event.detail?.reason)) {
            trackEvent('inquiry_submit_failed', {
                form_name: 'project_inquiry',
                failure_reason: event.detail.reason,
            });
        }
    });

    eventTarget.addEventListener('project-inquiry-submitted', (event) => {
        const services = new Set([
            'website', 'software', 'mobile', 'support', 'advisory',
            'employment', 'collaboration', 'question', 'not-sure',
        ]);

        if (! services.has(event.detail?.service)) {
            return;
        }

        trackEvent('generate_lead', {
            form_name: 'project_inquiry',
            service: event.detail.service,
        });
    });

    eventTarget.addEventListener('click', (event) => {
        const link = event.target.closest?.('a[href]');
        const destination = link?.getAttribute('href');
        const contactMethod = destination?.startsWith('tel:')
            ? 'phone'
            : destination?.startsWith('mailto:') ? 'email' : null;

        if (destination?.endsWith('#inquiry')) {
            trackEvent('inquiry_click', {});
        } else if (destination?.endsWith('#pricing')) {
            trackEvent('pricing_click', {});
        } else if (contactMethod) {
            trackEvent('contact_click', { contact_method: contactMethod });
        }
    });
}
