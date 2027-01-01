/**
 * Method 6 & 7: GSAP ScrollTrigger Motion + Theme Toggle + Form Micro-Interactions
 * - Triggers reveals around "top 80%" with crisp 0.65s transform/opacity animations
 * - Scroll-linked top progress bar
 * - Honors prefers-reduced-motion cleanly
 */
export function initScrollAndInteractions() {
    // 1. Light/Dark Theme Switcher
    const root = document.documentElement;
    const savedTheme = localStorage.getItem('upchar-theme');
    if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        root.setAttribute('data-theme', 'dark');
    }

    const themeBtn = document.getElementById('theme-toggle-btn');
    if (themeBtn) {
        const syncLabel = () => {
            const isDark = root.getAttribute('data-theme') === 'dark';
            themeBtn.setAttribute('aria-pressed', String(isDark));
            themeBtn.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        };
        syncLabel();
        themeBtn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            localStorage.setItem('upchar-theme', next);
            syncLabel();
        });
    }

    // 2. GSAP ScrollTrigger Reveals
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const progressBar = document.querySelector('.scroll-progress-bar');

    if (!reduced && window.gsap && window.ScrollTrigger) {
        window.gsap.registerPlugin(window.ScrollTrigger);

        if (progressBar) {
            window.gsap.to(progressBar, {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: document.body,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.2,
                },
            });
        }

        document.querySelectorAll('[data-reveal-group]').forEach((group) => {
            const items = group.querySelectorAll('[data-reveal]');
            if (!items.length) return;
            window.gsap.fromTo(
                items,
                { opacity: 0, y: 24 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.65,
                    stagger: 0.08,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 80%',
                        once: true,
                    },
                }
            );
        });
    }

    // 3. Onboarding Form Micro-Interaction (Loading State + Validation Feedback)
    const form = document.getElementById('suite-intake-form');
    const statusBox = document.getElementById('suite-intake-status');
    const submitBtn = document.getElementById('suite-intake-submit');

    if (form && submitBtn && statusBox) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            const origText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Reserving Launch Slot...';
            statusBox.hidden = true;

            try {
                const fd = new FormData(form);
                const payload = Object.fromEntries(fd.entries());
                const res = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();
                statusBox.hidden = false;
                if (res.ok && json.success) {
                    statusBox.style.background = 'var(--status-success-bg)';
                    statusBox.style.color = 'var(--status-success)';
                    statusBox.textContent = `Slot reserved (${json.reference}). ${json.message}`;
                    form.reset();
                } else {
                    statusBox.style.background = 'var(--status-error-bg)';
                    statusBox.style.color = 'var(--status-error)';
                    statusBox.textContent = json.message || 'Please check your inputs and try again.';
                }
            } catch {
                statusBox.hidden = false;
                statusBox.style.background = 'var(--status-error-bg)';
                statusBox.style.color = 'var(--status-error)';
                statusBox.textContent = 'Network error. Please call +91 7607777883.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = origText;
            }
        });
    }
}
