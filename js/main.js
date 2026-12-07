document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();

    // ---------- Preloader (once per session) ----------
    const pre = document.getElementById('preloader');
    if (pre) {
        if (sessionStorage.getItem('gofeitLoaded')) pre.remove();
        else {
            sessionStorage.setItem('gofeitLoaded', '1');
            setTimeout(() => { pre.classList.add('done'); setTimeout(() => pre.remove(), 600); }, 900);
        }
    }

    // ---------- Custom cursor ----------
    if (matchMedia('(hover:hover) and (pointer:fine)').matches) {
        const dot = document.createElement('div'), ring = document.createElement('div');
        dot.className = 'cursor-dot'; ring.className = 'cursor-ring';
        document.body.append(dot, ring);
        let rx = 0, ry = 0, tx = 0, ty = 0;
        addEventListener('pointermove', e => {
            tx = e.clientX; ty = e.clientY;
            dot.style.left = tx + 'px'; dot.style.top = ty + 'px';
        }, { passive: true });
        (function follow() { rx += (tx - rx) * .16; ry += (ty - ry) * .16; ring.style.left = rx + 'px'; ring.style.top = ry + 'px'; requestAnimationFrame(follow); })();
        document.querySelectorAll('a, button, summary, [data-campaign], input, select, textarea').forEach(el => {
            el.addEventListener('pointerenter', () => ring.classList.add('hover'));
            el.addEventListener('pointerleave', () => ring.classList.remove('hover'));
        });
    }

    // ---------- Magnetic buttons ----------
    document.querySelectorAll('.btn-primary, .btn-ghost').forEach(el => {
        el.classList.add('magnetic');
        el.addEventListener('pointermove', e => {
            const r = el.getBoundingClientRect();
            el.style.transform = `translate(${(e.clientX - r.left - r.width/2) * .18}px, ${(e.clientY - r.top - r.height/2) * .3 - 3}px)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });

    // ---------- Split-word headline animation ----------
    document.querySelectorAll('.split').forEach(el => {
        el.innerHTML = el.textContent.trim().split(' ').map((w,i) =>
            `<span class="split-word"><span style="transition-delay:${i*70}ms">${w}</span></span>`
        ).join(' ');
        requestAnimationFrame(() => setTimeout(() => el.classList.add('split-in'), 120));
    });

    // ---------- Hide nav on scroll down ----------
    const header = document.getElementById('siteHeader');
    let lastY = 0;
    if (header) addEventListener('scroll', () => {
        const y = scrollY;
        header.classList.toggle('hide', y > 140 && y > lastY);
        lastY = y;
    }, { passive: true });

    // Mobile menu
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    if (btn && menu) btn.addEventListener('click', () => menu.classList.toggle('hidden'));

    // Scroll reveals
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // Animated counters
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseFloat(el.dataset.count);
        const suffix = el.dataset.suffix || '';
        const obs = new IntersectionObserver(([e]) => {
            if (!e.isIntersecting) return;
            obs.unobserve(el);
            const t0 = performance.now();
            const tick = now => {
                const p = Math.min((now - t0) / 1500, 1);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = (target % 1 ? (target * ease).toFixed(1) : Math.round(target * ease).toLocaleString()) + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.5 });
        obs.observe(el);
    });

    // Mouse spotlight on cards
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('pointermove', e => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
    });

    // Gentle 3D tilt on elements marked .tilt
    document.querySelectorAll('.tilt').forEach(el => {
        el.addEventListener('pointermove', e => {
            const r = el.getBoundingClientRect();
            const rx = ((e.clientY - r.top) / r.height - .5) * -7;
            const ry = ((e.clientX - r.left) / r.width - .5) * 7;
            el.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = 'perspective(900px) rotateX(0) rotateY(0)'; });
    });

    // Suite tabs
    document.querySelectorAll('.suite-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const group = tab.closest('[data-tabs]');
            group.querySelectorAll('.suite-tab').forEach(t => t.classList.remove('active'));
            group.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const panel = group.querySelector('#' + tab.dataset.target);
            if (panel) {
                panel.classList.add('active');
                panel.querySelectorAll('.bar').forEach(b => { b.style.animation = 'none'; void b.offsetWidth; b.style.animation = ''; });
                lucide.createIcons();
            }
        });
    });

    // Cookie consent
    const banner = document.getElementById('cookieBanner');
    if (banner && !localStorage.getItem('gofeitConsent')) {
        setTimeout(() => { banner.classList.remove('hidden'); lucide.createIcons(); }, 1800);
    }
    const setConsent = v => { localStorage.setItem('gofeitConsent', v); banner.classList.add('hidden'); };
    document.getElementById('cookieAccept')?.addEventListener('click', () => setConsent('all'));
    document.getElementById('cookieEssential')?.addEventListener('click', () => setConsent('essential'));

    // Scroll progress bar
    const progress = document.createElement('div');
    progress.id = 'scrollProgress';
    document.body.appendChild(progress);
    addEventListener('scroll', () => {
        const h = document.documentElement;
        progress.style.width = (h.scrollTop / (h.scrollHeight - h.clientHeight) * 100) + '%';
    }, { passive: true });

    // Parallax layers: elements with .parallax[data-depth] move with the mouse
    const layers = document.querySelectorAll('.parallax[data-depth]');
    if (layers.length) {
        addEventListener('pointermove', e => {
            const cx = e.clientX / innerWidth - .5, cy = e.clientY / innerHeight - .5;
            layers.forEach(l => {
                const d = parseFloat(l.dataset.depth);
                l.style.transform = `translate(${cx * d * 30}px, ${cy * d * 30}px)`;
            });
        }, { passive: true });
    }

    // Toast system — window.gofeitToast(icon, text, color)
    const stack = document.createElement('div');
    stack.id = 'toastStack';
    document.body.appendChild(stack);
    window.gofeitToast = (icon, text, color = 'emerald') => {
        const t = document.createElement('div');
        t.className = 'toast';
        t.innerHTML = `<span class="w-7 h-7 rounded-full bg-${color}-100 text-${color}-600 grid place-items-center shrink-0"><i data-lucide="${icon}" class="w-4 h-4"></i></span><span>${text}</span>`;
        stack.appendChild(t);
        lucide.createIcons();
        setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 350); }, 3400);
    };

    // ---------- FormSubmit AJAX forms (class="js-formsubmit") ----------
    // ?role=... prefill (job application links) — static-host safe
    const urlRole = new URLSearchParams(location.search).get('role');
    if (urlRole) {
        document.querySelectorAll('form.js-formsubmit').forEach(form => {
            if (!form.querySelector('input[name="role"]')) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'role'; input.value = urlRole;
                form.appendChild(input);
            }
        });
    }
    document.querySelectorAll('form.js-formsubmit').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const fd = new FormData(form);
            const data = {};
            let honey = '';
            fd.forEach((v, k) => { if (k === '_honey') honey = v; else data[k] = v; });
            const done = () => {
                form.reset();
                gofeitToast('check-circle', form.dataset.thanks || 'Sent. We will be in touch.', 'emerald');
            };
            if (honey) return done();
            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn) btn.disabled = true;
            try {
                const res = await fetch('/send-mail.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(data)
                });
                const json = await res.json().catch(() => ({}));
                if (res.ok && (json.success === 'true' || json.success === true)) done();
                else throw new Error(json.message || 'submit failed');
            } catch (err) {
                gofeitToast('alert-circle', 'Could not send. Email support@gofeit.com instead.', 'rose');
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    });

    // Three.js hero scene — floating data constellation (only when #hero3d exists)
    const canvas = document.getElementById('hero3d');
    if (canvas && window.THREE) {
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(50, 1, .1, 100);
        camera.position.z = 8;
        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
        const fit = () => {
            const w = canvas.clientWidth || innerWidth, h = canvas.clientHeight || 600;
            renderer.setSize(w, h, false);
            camera.aspect = w / h; camera.updateProjectionMatrix();
        };
        fit(); addEventListener('resize', fit);

        const group = new THREE.Group();
        scene.add(group);

        // Core: soft icosahedron shell
        const core = new THREE.Mesh(
            new THREE.IcosahedronGeometry(2.1, 1),
            new THREE.MeshBasicMaterial({ color: 0x38bdf8, wireframe: true, transparent: true, opacity: .28 })
        );
        group.add(core);
        const inner = new THREE.Mesh(
            new THREE.IcosahedronGeometry(1.4, 0),
            new THREE.MeshBasicMaterial({ color: 0x8b5cf6, wireframe: true, transparent: true, opacity: .2 })
        );
        group.add(inner);

        // Orbiting data nodes
        const nodeGeo = new THREE.SphereGeometry(.09, 12, 12);
        const colors = [0x0ea5e9, 0x8b5cf6, 0xf59e0b, 0x10b981, 0xf43f5e];
        const nodes = [];
        for (let i = 0; i < 26; i++) {
            const n = new THREE.Mesh(nodeGeo, new THREE.MeshBasicMaterial({ color: colors[i % colors.length] }));
            const r = 2.6 + Math.random() * 1.6;
            const a = Math.random() * Math.PI * 2, b = Math.acos(2 * Math.random() - 1);
            n.userData = { r, a, b, s: .2 + Math.random() * .6 };
            nodes.push(n); group.add(n);
        }
        // Particle dust
        const pGeo = new THREE.BufferGeometry();
        const pts = new Float32Array(300 * 3);
        for (let i = 0; i < 300 * 3; i++) pts[i] = (Math.random() - .5) * 16;
        pGeo.setAttribute('position', new THREE.BufferAttribute(pts, 3));
        group.add(new THREE.Points(pGeo, new THREE.PointsMaterial({ color: 0x7dd3fc, size: .045, transparent: true, opacity: .6 })));

        let mx = 0, my = 0;
        addEventListener('pointermove', e => { mx = e.clientX / innerWidth - .5; my = e.clientY / innerHeight - .5; }, { passive: true });

        const clock = new THREE.Clock();
        (function anim() {
            requestAnimationFrame(anim);
            const t = clock.getElapsedTime();
            core.rotation.y = t * .12; core.rotation.x = t * .07;
            inner.rotation.y = -t * .2; inner.rotation.z = t * .1;
            nodes.forEach(n => {
                const { r, a, b, s } = n.userData;
                n.position.set(r * Math.sin(b + t * .1) * Math.cos(a + t * s * .3), r * Math.cos(b + t * .08), r * Math.sin(b + t * .1) * Math.sin(a + t * s * .3));
            });
            group.rotation.y += (mx * .5 - group.rotation.y) * .04;
            group.rotation.x += (my * .3 - group.rotation.x) * .04;
            renderer.render(scene, camera);
        })();
    }
});
