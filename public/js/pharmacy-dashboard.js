/**
 * Upchar.shop Pharmacy Dashboard — Interactive Modules
 * - Method 5: Lightweight Three.js Ambient Wave/Particles in Welcome Strip
 * - Method 6: GSAP ScrollTrigger Staggered Reveals (0.45s, power3.out)
 * - Method 7: KPI Number Count-Up & Token-Matched Chart.js
 */
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

export function initDashboardThree(canvasId = 'rx-hero-three') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return () => {};
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        canvas.style.display = 'none';
        return () => {};
    }

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
    } catch {
        canvas.style.display = 'none';
        return () => {};
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 50);
    camera.position.set(0, 0, 5);

    const count = 65;
    const positions = new Float32Array(count * 3);
    for (let i = 0; i < count; i++) {
        positions[i * 3] = (Math.random() - 0.5) * 14;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 4;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 3;
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const mat = new THREE.PointsMaterial({ color: 0x5eead4, size: 0.06, transparent: true, opacity: 0.55 });
    const pts = new THREE.Points(geo, mat);
    scene.add(pts);

    let tx = 0;
    let ty = 0;
    const onMove = (e) => {
        const r = canvas.getBoundingClientRect();
        if (!r.width || !r.height) return;
        tx = ((e.clientX - r.left) / r.width - 0.5) * 0.35;
        ty = ((e.clientY - r.top) / r.height - 0.5) * -0.25;
    };
    window.addEventListener('pointermove', onMove, { passive: true });

    const resize = () => {
        const p = canvas.parentElement;
        if (!p) return;
        renderer.setSize(p.clientWidth, p.clientHeight, false);
        camera.aspect = p.clientWidth / Math.max(p.clientHeight, 1);
        camera.updateProjectionMatrix();
    };
    resize();
    window.addEventListener('resize', resize, { passive: true });

    let raf = null;
    let visible = true;
    const tick = () => {
        if (!visible || document.hidden) { raf = null; return; }
        pts.rotation.y += 0.0009;
        camera.position.x += (tx - camera.position.x) * 0.05;
        camera.position.y += (ty - camera.position.y) * 0.05;
        renderer.render(scene, camera);
        raf = requestAnimationFrame(tick);
    };
    const start = () => { if (raf === null && visible && !document.hidden) raf = requestAnimationFrame(tick); };

    const obs = new IntersectionObserver((entries) => {
        visible = entries[0]?.isIntersecting ?? true;
        if (visible) start();
    });
    obs.observe(canvas);
    const onVis = () => { if (!document.hidden) start(); };
    document.addEventListener('visibilitychange', onVis);
    start();

    const dispose = () => {
        if (raf !== null) cancelAnimationFrame(raf);
        obs.disconnect();
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('resize', resize);
        document.removeEventListener('visibilitychange', onVis);
        geo.dispose();
        mat.dispose();
        renderer.dispose();
    };
    window.addEventListener('pagehide', dispose, { once: true });
    return dispose;
}

export function initDashboardMotionAndCharts(chartData) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Animated KPI count-up
    if (!reduced) {
        document.querySelectorAll('[data-countup]').forEach((el) => {
            const target = parseFloat(el.dataset.countup || '0');
            const prefix = el.dataset.prefix || '';
            const decimals = parseInt(el.dataset.decimals || '0', 10);
            const dur = 520;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / dur);
                const eased = 1 - Math.pow(1 - p, 3);
                const val = target * eased;
                el.textContent = prefix + val.toLocaleString('en-IN', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    }

    // GSAP ScrollTrigger staggered reveals
    if (!reduced && window.gsap && window.ScrollTrigger) {
        window.gsap.registerPlugin(window.ScrollTrigger);
        document.querySelectorAll('[data-rx-reveal-group]').forEach((group) => {
            const items = group.querySelectorAll('[data-rx-reveal]');
            if (!items.length) return;
            window.gsap.fromTo(
                items,
                { opacity: 0, y: 16 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.45,
                    stagger: 0.06,
                    ease: 'power3.out',
                    scrollTrigger: { trigger: group, start: 'top 90%', once: true },
                }
            );
        });
    }

    // Chart.js Trend & Payment Mode
    if (window.Chart && chartData) {
        const trendCtx = document.getElementById('rxTrendChart');
        if (trendCtx) {
            new window.Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: chartData.trendLabels,
                    datasets: [
                        {
                            label: 'Net Sales (₹)',
                            data: chartData.trendSales,
                            borderColor: '#0d9488',
                            backgroundColor: 'rgba(13, 148, 136, 0.12)',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            tension: 0.35,
                            fill: true,
                        },
                        {
                            label: 'Purchase Spend (₹)',
                            data: chartData.trendPurchases,
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.08)',
                            borderWidth: 2,
                            pointRadius: 3,
                            tension: 0.35,
                            fill: true,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } } },
                    scales: {
                        y: { grid: { color: 'rgba(148, 163, 184, 0.15)' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        }

        const payCtx = document.getElementById('rxPaymentChart');
        if (payCtx) {
            new window.Chart(payCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(chartData.paymentCounts),
                    datasets: [{
                        data: Object.values(chartData.paymentCounts),
                        backgroundColor: ['#10b981', '#0d9488', '#4f46e5', '#f59e0b'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    cutout: '68%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } },
                },
            });
        }
    }
}
