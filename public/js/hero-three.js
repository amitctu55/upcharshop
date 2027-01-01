/**
 * Method 5: Lightweight Interactive Three.js Hero Scene
 * - Caps pixel ratio at Math.min(window.devicePixelRatio, 2)
 * - Pauses rendering when off-screen (IntersectionObserver) or tab-hidden
 * - Disposes geometry/materials/renderer cleanly on pagehide
 * - Falls back to CSS radial mesh on prefers-reduced-motion or missing WebGL
 */
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

export function initHeroThree(canvasId = 'hero-three-canvas') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return () => {};

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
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
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
    camera.position.set(0, 0, 7);

    // Subtle wireframe icosahedron
    const icoGeo = new THREE.IcosahedronGeometry(2.1, 1);
    const wireMat = new THREE.MeshBasicMaterial({
        color: 0x0f766e,
        wireframe: true,
        transparent: true,
        opacity: 0.24,
    });
    const mesh = new THREE.Mesh(icoGeo, wireMat);
    mesh.position.set(2.1, 0.1, 0);
    scene.add(mesh);

    // Lightweight particle field
    const count = 90;
    const positions = new Float32Array(count * 3);
    for (let i = 0; i < count; i++) {
        positions[i * 3] = (Math.random() - 0.5) * 12;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 7;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 4;
    }
    const ptsGeo = new THREE.BufferGeometry();
    ptsGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const ptsMat = new THREE.PointsMaterial({ color: 0x14b8a6, size: 0.055, transparent: true, opacity: 0.55 });
    const particles = new THREE.Points(ptsGeo, ptsMat);
    scene.add(particles);

    // Gentle pointer parallax
    let targetX = 0;
    let targetY = 0;
    const onPointerMove = (e) => {
        const rect = canvas.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.45;
        targetY = ((e.clientY - rect.top) / rect.height - 0.5) * -0.35;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    const resize = () => {
        const parent = canvas.parentElement;
        if (!parent) return;
        const w = parent.clientWidth;
        const h = parent.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / Math.max(h, 1);
        camera.updateProjectionMatrix();
        mesh.position.x = w >= 900 ? 2.1 : 0;
    };
    resize();
    window.addEventListener('resize', resize, { passive: true });

    let rafId = null;
    let isVisible = true;

    const animate = () => {
        if (!isVisible || document.hidden) {
            rafId = null;
            return;
        }
        mesh.rotation.y += 0.0025;
        mesh.rotation.x += 0.0012;
        particles.rotation.y -= 0.0008;

        camera.position.x += (targetX - camera.position.x) * 0.04;
        camera.position.y += (targetY - camera.position.y) * 0.04;
        camera.lookAt(0, 0, 0);

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(animate);
    };

    const startLoop = () => {
        if (rafId === null && isVisible && !document.hidden) {
            rafId = requestAnimationFrame(animate);
        }
    };

    const observer = new IntersectionObserver(
        (entries) => {
            isVisible = entries[0]?.isIntersecting ?? true;
            if (isVisible) startLoop();
        },
        { threshold: 0.05 }
    );
    observer.observe(canvas);

    const onVisChange = () => {
        if (!document.hidden) startLoop();
    };
    document.addEventListener('visibilitychange', onVisChange);

    startLoop();

    const dispose = () => {
        if (rafId !== null) cancelAnimationFrame(rafId);
        observer.disconnect();
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('resize', resize);
        document.removeEventListener('visibilitychange', onVisChange);
        icoGeo.dispose();
        wireMat.dispose();
        ptsGeo.dispose();
        ptsMat.dispose();
        renderer.dispose();
    };

    window.addEventListener('pagehide', dispose, { once: true });
    return dispose;
}
