{{--
AUDIENCE CTA — compact two-panel call to action (learners / organizations)
with an interactive dot field. Hovering (or focusing / tapping) a panel pulls
the nearby dots into a shape around its content; the cursor gently pushes
dots away. Every class is prefixed "acta-" so it can't clash with theme styles.
--}}
<section class="acta-wrap" aria-label="Get started with Digicrome">
    <div class="acta-heading">
        <p class="acta-heading__eyebrow">How Digicrome Accelerates Your Career</p>
        <h2>Achieve More with Us</h2>
    </div>
    <div class="acta-card" data-acta>
        <canvas class="acta-canvas" aria-hidden="true"></canvas>

        <div class="acta-panel" data-acta-panel="learners">
            <div class="acta-metric">
                <span class="acta-metric-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span>
                <span class="acta-metric-copy"><span class="acta-metric-label">Get</span><strong>100%</strong><span
                        class="acta-metric-caption">Placement Support</span></span>
            </div>
            <h3 class="acta-title">Aspiring Students</h3>
            <ul class="acta-points">
                <li>Build your career with industry-focused expert guidance</li>
                <li>Achieve your goals through personalized career counselling</li>
                <li>Prepare for opportunities with practical industry insights</li>
                <li>Discover your strengths and define your career pathway</li>
                <li>Accelerate your success with proven career strategies</li>
            </ul>
            <button type="button" class="acta-btn" data-acta-open-lead data-lead-source="Website Audience CTA">Talk to a Counsellor</button>
        </div>

        <div class="acta-panel" data-acta-panel="teams">
            <div class="acta-metric">
                <span class="acta-metric-icon" aria-hidden="true"><i class="fa-solid fa-arrow-trend-up"></i></span>
                <span class="acta-metric-copy"><span class="acta-metric-label">Upto</span><strong>120%</strong><span
                        class="acta-metric-caption">Salary Hike</span></span>
            </div>
            <h3 class="acta-title">Working Professionals</h3>
            <ul class="acta-points">
                <li>Advance your career with specialized industry expertise</li>
                <li>Achieve professional goals through tailored learning paths</li>
                <li>Explore new opportunities with expert career insights</li>
                <li>Strengthen your profile with in-demand technical skills</li>
                <li>Unlock better opportunities with strategic career planning</li>
            </ul>
            <button type="button" class="acta-btn" data-acta-open-lead data-lead-source="Website Audience CTA">Talk to a Counsellor</button>
        </div>
    </div>
</section>

<style>
    /* Selectors are scoped with .acta-wrap so they outrank the theme's
       global heading / list / link rules. */
    .acta-wrap {
        padding: 44px 20px 52px;
        background: #fbfdff;
    }

    .acta-wrap .acta-heading {
        margin: 0 auto 28px;
        text-align: center;
    }

    .acta-wrap .acta-heading__eyebrow {
        display: table;
        margin: 0 auto 14px;
        padding: 8px 18px;
        border-radius: 999px;
        color: #102c43;
        background: #fff4bf;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 600;
    }

    .acta-wrap .acta-heading h2 {
        display: block;
        margin: 0;
        padding: 0;
        color: #102c43;
        font-size: 32px;
        line-height: 1.2;
        font-weight: 600;
        letter-spacing: -.01em;
        text-transform: none;
    }

    .acta-wrap .acta-card {
        position: relative;
        isolation: isolate;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Dots sit above the card surface and below the content. */
    .acta-wrap .acta-canvas {
        position: absolute;
        z-index: 2;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .acta-wrap .acta-panel {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        padding: 26px 28px;
        border-radius: 22px;
        text-align: left;
    }

    .acta-wrap .acta-panel::before {
        content: "";
        position: absolute;
        z-index: 0;
        inset: 0;
        border: 1px solid #edf1f4;
        border-radius: inherit;
        background: #fff;
        box-shadow: 0 10px 32px rgba(16, 43, 64, .09);
        transition: box-shadow .25s ease, border-color .25s ease;
        pointer-events: none;
    }

    .acta-wrap .acta-panel:hover::before,
    .acta-wrap .acta-panel:focus-within::before {
        border-color: rgba(13, 173, 220, .28);
        box-shadow: 0 14px 38px rgba(16, 43, 64, .13);
    }

    .acta-wrap .acta-panel>* {
        position: relative;
        z-index: 3;
    }

    .acta-wrap .acta-metric {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .acta-wrap .acta-metric-icon {
        position: relative;
        display: grid;
        place-items: center;
        flex: 0 0 62px;
        width: 62px;
        height: 62px;
        border-radius: 15px;
        color: #0b3b6b;
        background: #fff4e8;
        font-size: 27px;
    }

    .acta-wrap .acta-metric-copy {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.15;
    }

    .acta-wrap .acta-metric-label {
        color: #71869a;
        font-size: 12px;
    }

    .acta-wrap .acta-metric-copy strong {
        color: #d87a08;
        font-size: 31px;
        line-height: 1.05;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .acta-wrap .acta-metric-caption {
        color: #102c43;
        font-size: 12.5px;
        font-weight: 600;
    }

    .acta-wrap .acta-title {
        display: block;
        width: 100%;
        margin: 0 0 12px;
        padding: 0;
        color: #102c43;
        font-size: 21px;
        line-height: 1.25;
        font-weight: 600;
        letter-spacing: -.01em;
        text-transform: none;
    }

    .acta-wrap .acta-points {
        display: grid;
        gap: 9px;
        width: 100%;
        margin: 0 0 22px;
        padding: 0;
        list-style: none;
    }

    .acta-wrap .acta-points li {
        position: relative;
        margin: 0;
        padding: 0 0 0 25px;
        color: #50677c;
        font-size: 14px;
        line-height: 1.5;
    }

    .acta-wrap .acta-points li::before {
        content: "\f061";
        position: absolute;
        left: 0;
        top: 0;
        color: #13d4ad;
        font-family: "Font Awesome 6 Free";
        font-size: 13px;
        line-height: 21px;
        font-weight: 900;
    }

    .acta-wrap .acta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        margin-top: auto;
        padding: 10px 24px;
        border: 0;
        border-radius: 10px;
        color: #fff;
        background: #0c2a42;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.3;
        font-weight: 600;
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, background-color .25s ease;
    }

    .acta-wrap .acta-btn:hover {
        color: #fff;
        background: #123e5e;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -10px rgba(10, 48, 78, .55);
    }

    .acta-wrap .acta-btn:focus-visible {
        outline: 2px solid #08a9d8;
        outline-offset: 3px;
    }

    @media (max-width: 767px) {
        .acta-wrap {
            padding: 30px 14px 36px;
        }

        .acta-wrap .acta-heading {
            margin-bottom: 20px;
        }

        .acta-wrap .acta-heading__eyebrow {
            margin-bottom: 10px;
            padding: 7px 13px;
            font-size: 11.5px;
        }

        .acta-wrap .acta-heading h2 {
            font-size: 25px;
        }

        .acta-wrap .acta-card {
            grid-template-columns: 1fr;
            gap: 16px;
            max-width: 480px;
        }

        .acta-wrap .acta-panel {
            padding: 20px;
            border-radius: 18px;
        }

        .acta-wrap .acta-metric {
            gap: 14px;
            margin-bottom: 16px;
        }

        .acta-wrap .acta-metric-icon {
            flex-basis: 56px;
            width: 56px;
            height: 56px;
            font-size: 24px;
        }

        .acta-wrap .acta-title {
            font-size: 19px;
        }

        .acta-wrap .acta-points {
            margin-bottom: 18px;
        }

        .acta-wrap .acta-points li {
            font-size: 14px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .acta-wrap .acta-panel::before,
        .acta-wrap .acta-btn {
            transition: none;
        }
    }
</style>

<script>
    (function () {
        document.querySelectorAll('[data-acta-open-lead]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (typeof window.openModal === 'function') {
                    window.openModal(button.getAttribute('data-lead-source') || 'Website Audience CTA');
                }
            });
        });

        const card = document.querySelector('[data-acta]');
        if (!card) return;

        const canvas = card.querySelector('.acta-canvas');
        const ctx = canvas.getContext('2d');
        const panels = Array.from(card.querySelectorAll('[data-acta-panel]'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Shape colour per panel (brand orange for learners, blue for teams).
        const COLORS = {
            learners: [19, 212, 173],
            teams: [8, 169, 216]
        };
        const IDLE = [107, 114, 128];

        let W = 0,
            H = 0,
            dpr = 1;
        let particles = [];
        let shapes = {}; // panel name -> array of {x, y} targets
        let active = null; // panel name currently hovered
        const mouse = {
            x: -9999,
            y: -9999
        };
        let running = false,
            visible = false,
            rafId = 0;

        // Sample points along the outline of something drawn on an offscreen canvas.
        function samplePoints(w, h, draw, count) {
            const off = document.createElement('canvas');
            off.width = Math.max(1, Math.round(w));
            off.height = Math.max(1, Math.round(h));
            const o = off.getContext('2d');
            o.strokeStyle = '#000';
            o.fillStyle = '#000';
            draw(o, off.width, off.height);
            const data = o.getImageData(0, 0, off.width, off.height).data;
            const pts = [];
            const step = 3;
            for (let y = 0; y < off.height; y += step) {
                for (let x = 0; x < off.width; x += step) {
                    if (data[(y * off.width + x) * 4 + 3] > 128) pts.push({
                        x,
                        y
                    });
                }
            }
            for (let i = pts.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [pts[i], pts[j]] = [pts[j], pts[i]];
            }
            return pts.slice(0, count);
        }

        // Learners: a pair of curly braces — "code / data" framing the content.
        function drawBraces(o, w, h) {
            const top = h * 0.10;
            const bottom = h * 0.90;
            const mid = h * 0.50;
            const inset = Math.min(w * 0.075, 40);
            const left = inset;
            const right = w - inset;
            const pinch = Math.min(w * 0.065, 34);

            o.strokeStyle = '#000';
            o.lineWidth = Math.max(4, Math.min(6, w * 0.012));
            o.lineCap = 'round';
            o.lineJoin = 'round';

            o.beginPath();
            o.moveTo(left + pinch, top);
            o.bezierCurveTo(left, top, left, top + 8, left, top + h * 0.20);
            o.bezierCurveTo(left, mid - h * 0.09, left + pinch, mid - h * 0.08, left + pinch, mid);
            o.bezierCurveTo(left + pinch, mid + h * 0.08, left, mid + h * 0.09, left, bottom - h * 0.20);
            o.bezierCurveTo(left, bottom - 8, left, bottom, left + pinch, bottom);
            o.stroke();

            o.beginPath();
            o.moveTo(right - pinch, top);
            o.bezierCurveTo(right, top, right, top + 8, right, top + h * 0.20);
            o.bezierCurveTo(right, mid - h * 0.09, right - pinch, mid - h * 0.08, right - pinch, mid);
            o.bezierCurveTo(right - pinch, mid + h * 0.08, right, mid + h * 0.09, right, bottom - h * 0.20);
            o.bezierCurveTo(right, bottom - 8, right, bottom, right - pinch, bottom);
            o.stroke();
        }

        // Organizations: six small rings of varied size floating around the content,
        // each slowly spinning — a team of connected groups. Values are panel-relative
        // (x, y in half-width / half-height units, r as a fraction of panel height).
        const RINGS = [
            [-0.82, -0.55, 0.10, 0.18],
            [-0.42, -0.80, 0.06, -0.26],
            [-0.80, 0.62, 0.08, 0.22],
            [0.80, -0.60, 0.08, -0.2],
            [0.45, 0.80, 0.06, 0.24],
            [0.84, 0.55, 0.10, -0.16]
        ];

        function ringPoints(w, h, count) {
            const totalR = RINGS.reduce(function (s, c) {
                return s + c[2];
            }, 0);
            const pts = [];
            RINGS.forEach(function (c, ci) {
                const r = Math.max(14, c[2] * h);
                const cx = Math.min(Math.max(w / 2 + c[0] * w / 2, r + 8), w - r - 8);
                const cy = Math.min(Math.max(h / 2 + c[1] * h / 2, r + 8), h - r - 8);
                const n = Math.round(count * c[2] / totalR);
                for (let i = 0; i < n; i++) {
                    pts.push({
                        cx: cx,
                        cy: cy,
                        r: r,
                        a: i * (Math.PI * 2 / n),
                        spin: c[3],
                        seed: ci
                    });
                }
            });
            return pts;
        }

        function build() {
            const rect = card.getBoundingClientRect();
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            W = rect.width;
            H = rect.height;
            canvas.width = Math.round(W * dpr);
            canvas.height = Math.round(H * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            particles = [];
            shapes = {};
            const shapeCount = W < 768 ? 150 : 210;

            panels.forEach(function (panel) {
                const r = panel.getBoundingClientRect();
                const ox = r.left - rect.left,
                    oy = r.top - rect.top;
                const name = panel.dataset.actaPanel;
                const pts = name === 'learners' ?
                    samplePoints(r.width, r.height, drawBraces, shapeCount) :
                    ringPoints(r.width, r.height, shapeCount);

                shapes[name] = pts.map(function (p) {
                    return p.r ?
                        {
                            cx: p.cx + ox,
                            cy: p.cy + oy,
                            r: p.r,
                            a: p.a,
                            spin: p.spin,
                            seed: p.seed
                        } :
                        {
                            x: p.x + ox,
                            y: p.y + oy
                        };
                });

                // Particles that will form this panel's shape live inside the panel.
                pts.forEach(function (p, i) {
                    const hx = ox + Math.random() * r.width;
                    const hy = oy + Math.random() * r.height;
                    particles.push(makeParticle(hx, hy, name, i));
                });
            });

            // Background dust that never forms a shape.
            const dust = Math.round((W * H) / 9000);
            for (let i = 0; i < dust; i++) {
                particles.push(makeParticle(Math.random() * W, Math.random() * H, null, -1));
            }
        }

        function makeParticle(hx, hy, group, slot) {
            return {
                hx: hx,
                hy: hy, // home (idle) position
                x: hx,
                y: hy,
                vx: 0,
                vy: 0,
                group: group,
                slot: slot,
                phase: Math.random() * Math.PI * 2,
                // Each dot gets its own pull strength so the shape flows in gradually.
                k: 0.010 + Math.random() * 0.012,
                size: group ? 1.25 : 0.8 + Math.random() * 0.5,
                mix: 0 // 0 = idle colour, 1 = shape colour
            };
        }

        function frame(t) {
            ctx.clearRect(0, 0, W, H);
            const time = t / 1000;

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                const forming = active && p.group === active;
                let tx, ty;

                if (forming) {
                    const s = shapes[active][p.slot];
                    let sx, sy;
                    if (s.r) {
                        // Ring dots orbit slowly; each ring bobs gently on its own rhythm.
                        const ang = s.a + time * s.spin;
                        sx = s.cx + Math.cos(ang) * s.r;
                        sy = s.cy + Math.sin(ang) * s.r + Math.sin(time * 0.7 + s.seed) * 3;
                    } else {
                        sx = s.x;
                        sy = s.y;
                    }
                    // Soft breathing plus a very slight lean toward the cursor.
                    tx = sx + Math.sin(time * 0.8 + p.phase) * 0.8 + (mouse.x - sx) * 0.012;
                    ty = sy + Math.cos(time * 0.7 + p.phase) * 0.8 + (mouse.y - sy) * 0.012;
                } else {
                    tx = p.hx + Math.sin(time * 0.25 + p.phase) * 5;
                    ty = p.hy + Math.cos(time * 0.2 + p.phase) * 5;
                }

                // Gentle spring toward target.
                const k = forming ? p.k : 0.006;
                p.vx += (tx - p.x) * k;
                p.vy += (ty - p.y) * k;

                // Cursor softly pushes idle dots aside.
                if (!forming) {
                    const dx = p.x - mouse.x,
                        dy = p.y - mouse.y;
                    const d2 = dx * dx + dy * dy;
                    if (d2 < 80 * 80 && d2 > 0.01) {
                        const d = Math.sqrt(d2);
                        const f = (1 - d / 80) * 0.35;
                        p.vx += (dx / d) * f;
                        p.vy += (dy / d) * f;
                    }
                }

                p.vx *= 0.88;
                p.vy *= 0.88;
                p.x += p.vx;
                p.y += p.vy;

                p.mix += ((forming ? 1 : 0) - p.mix) * 0.035;
                const c = p.group ? COLORS[p.group] : IDLE;
                const r = IDLE[0] + (c[0] - IDLE[0]) * p.mix;
                const g = IDLE[1] + (c[1] - IDLE[1]) * p.mix;
                const b = IDLE[2] + (c[2] - IDLE[2]) * p.mix;
                // Kept faint so the dots never compete with the text above them.
                const a = 0.12 + 0.33 * p.mix;

                ctx.fillStyle = 'rgba(' + (r | 0) + ',' + (g | 0) + ',' + (b | 0) + ',' + a + ')';
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size + p.mix * 0.4, 0, Math.PI * 2);
                ctx.fill();
            }

            if (running) rafId = requestAnimationFrame(frame);
        }

        function start() {
            if (running || reduceMotion) return;
            running = true;
            rafId = requestAnimationFrame(frame);
        }

        function stop() {
            running = false;
            cancelAnimationFrame(rafId);
        }

        function drawStatic() {
            // Reduced motion: show the idle dot field once, no animation.
            frame(0);
        }

        function setActive(name) {
            active = name;
        }

        panels.forEach(function (panel) {
            const name = panel.dataset.actaPanel;
            panel.addEventListener('mouseenter', function () {
                setActive(name);
            });
            panel.addEventListener('mouseleave', function () {
                if (active === name) setActive(null);
            });
            panel.addEventListener('focusin', function () {
                setActive(name);
            });
            panel.addEventListener('focusout', function () {
                if (active === name) setActive(null);
            });
            panel.addEventListener('touchstart', function () {
                setActive(name);
            }, {
                passive: true
            });
        });

        card.addEventListener('mousemove', function (e) {
            const r = card.getBoundingClientRect();
            mouse.x = e.clientX - r.left;
            mouse.y = e.clientY - r.top;
        });
        card.addEventListener('mouseleave', function () {
            mouse.x = mouse.y = -9999;
        });

        let resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                build();
                if (reduceMotion) drawStatic();
            }, 150);
        });

        // Only animate while the card is on screen.
        const io = new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (visible) start();
            else stop();
        }, {
            threshold: 0.05
        });

        build();
        if (reduceMotion) drawStatic();
        io.observe(card);
    })();
</script>
