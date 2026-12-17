/* =============================================================
   GeoMap — perilaku halaman publik (vanilla JS, tanpa build)
   1. Garis kontur topografi (value noise + marching squares)
   2. Parallax background hero
   3. Menu HP
   4. Modal Tools "segera hadir"
   5. /blog: peta indeks, pratinjau gambar, filter judul
   6. Galeri foto lapangan (carousel + lightbox)
   7. /layanan: chip tipe aktif saat scroll
   8. Tombol "salin link" (detail layanan) — revisi 2026-12
   ============================================================= */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- 1. Kontur ----------
    function rng(seed) {
        return function () { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
    }

    function noiseField(seed, w, h, cell) {
        var r = rng(seed), gw = Math.ceil(w / cell) + 2, gh = Math.ceil(h / cell) + 2, g = [];
        for (var i = 0; i < gw * gh; i++) g.push(r());
        var s = function (t) { return t * t * (3 - 2 * t); };
        return function (x, y) {
            x /= cell; y /= cell;
            var xi = Math.floor(x), yi = Math.floor(y), xf = s(x - xi), yf = s(y - yi);
            var a = g[yi * gw + xi], b = g[yi * gw + xi + 1], c = g[(yi + 1) * gw + xi], d = g[(yi + 1) * gw + xi + 1];
            return a + (b - a) * xf + (c - a) * yf + (a - b - c + d) * xf * yf;
        };
    }

    var CASES = { 1: [3, 2], 2: [2, 1], 3: [3, 1], 4: [0, 1], 5: [3, 0, 2, 1], 6: [0, 2], 7: [3, 0], 8: [3, 0], 9: [0, 2], 10: [0, 1, 3, 2], 11: [0, 1], 12: [3, 1], 13: [2, 1], 14: [3, 2] };

    function drawContours(svg) {
        var W = Math.max(svg.clientWidth, 320), H = Math.max(svg.clientHeight, 240);
        svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
        svg.setAttribute('preserveAspectRatio', 'none');
        var seed = parseInt(svg.getAttribute('data-seed'), 10) || 1;
        var n1 = noiseField(seed, W, H, 420), n2 = noiseField(seed * 7, W, H, 160);
        var step = W < 700 ? 10 : 8, cols = Math.ceil(W / step) + 1, rows = Math.ceil(H / step) + 1;
        var v = new Float32Array(cols * rows), i, j;
        for (j = 0; j < rows; j++) for (i = 0; i < cols; i++) v[j * cols + i] = n1(i * step, j * step) * 0.8 + n2(i * step, j * step) * 0.2;

        var thin = '', thick = '', levels = 26;
        for (var L = 1; L < levels; L++) {
            var t = L / levels, path = '';
            for (j = 0; j < rows - 1; j++) for (i = 0; i < cols - 1; i++) {
                var a = v[j * cols + i], b = v[j * cols + i + 1], c = v[(j + 1) * cols + i + 1], e = v[(j + 1) * cols + i];
                var idx = (a > t ? 8 : 0) | (b > t ? 4 : 0) | (c > t ? 2 : 0) | (e > t ? 1 : 0);
                if (idx === 0 || idx === 15) continue;
                var x = i * step, y = j * step;
                var P = [
                    [x + step * (t - a) / (b - a), y],          // 0 atas
                    [x + step, y + step * (t - b) / (c - b)],   // 1 kanan
                    [x + step * (t - e) / (c - e), y + step],   // 2 bawah
                    [x, y + step * (t - a) / (e - a)]           // 3 kiri
                ];
                var seg = CASES[idx];
                for (var k = 0; k < seg.length; k += 2) {
                    var p = P[seg[k]], q = P[seg[k + 1]];
                    path += 'M' + p[0].toFixed(1) + ' ' + p[1].toFixed(1) + 'L' + q[0].toFixed(1) + ' ' + q[1].toFixed(1);
                }
            }
            if (L % 5 === 0) thick += path; else thin += path;
        }
        var st = svg.getAttribute('data-stroke') || '#B9AE97';
        svg.innerHTML = '<path d="' + thin + '" fill="none" stroke="' + st + '" stroke-width=".8" vector-effect="non-scaling-stroke"/>' +
            '<path d="' + thick + '" fill="none" stroke="' + st + '" stroke-width="1.6" vector-effect="non-scaling-stroke"/>';
        svg.setAttribute('data-drawn', W + 'x' + H);
    }

    function drawAll(force) {
        document.querySelectorAll('svg[data-contour]').forEach(function (svg) {
            if (svg.offsetParent === null && !svg.closest('.modal')) return;
            var size = Math.max(svg.clientWidth, 320) + 'x' + Math.max(svg.clientHeight, 240);
            if (force || svg.getAttribute('data-drawn') !== size) drawContours(svg);
        });
    }
    window.gmDrawContours = drawAll;

    var resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () { drawAll(false); }, 250);
    });

    // ---------- 2. Parallax hero ----------
    function initParallax() {
        var hero = document.querySelector('[data-parallax-hero]');
        if (!hero || reduceMotion) return;
        var bg = hero.querySelector('.hero-bg'), ct = hero.querySelector('.contour');
        var ticking = false;
        function update() {
            var y = window.scrollY, h = hero.offsetHeight;
            if (y <= h * 1.2) {
                if (bg) bg.style.transform = 'translate3d(0,' + (y * 0.35).toFixed(1) + 'px,0)';
                if (ct) ct.style.transform = 'translate3d(0,' + (y * 0.12).toFixed(1) + 'px,0)';
            }
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
        }, { passive: true });
        update();
    }

    // ---------- 3 & 4. Menu HP + modal ----------
    function openLayer(el) {
        el.classList.add('on');
        document.body.classList.add('lock');
        var svg = el.querySelector('svg[data-contour]');
        if (svg) drawContours(svg);
        var focusable = el.querySelector('.x, button, a');
        if (focusable) focusable.focus();
    }
    function closeLayer(el) {
        el.classList.remove('on');
        if (!document.querySelector('.modal.on, .mnav.on')) document.body.classList.remove('lock');
    }

    function initUi() {
        var mnav = document.getElementById('gm-mnav');
        document.querySelectorAll('[data-open-menu]').forEach(function (b) {
            b.addEventListener('click', function () { if (mnav) openLayer(mnav); });
        });
        if (mnav) {
            mnav.addEventListener('click', function (e) {
                if (e.target.closest('[data-close-menu]') || e.target.closest('a')) closeLayer(mnav);
            });
        }

        var modal = document.getElementById('gm-tools-modal');
        document.querySelectorAll('[data-open-tools]').forEach(function (b) {
            b.addEventListener('click', function (e) {
                e.preventDefault();
                if (mnav) closeLayer(mnav);
                if (modal) openLayer(modal);
            });
        });
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal || e.target.closest('.x')) closeLayer(modal);
            });
            if (location.hash === '#tools') openLayer(modal);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            document.querySelectorAll('.modal.on, .mnav.on').forEach(closeLayer);
        });
    }


    // ---------- 5. /blog: peta indeks ↔ register, pratinjau gambar, filter ----------
    function initBlogIndex() {
        var register = document.querySelector('[data-register]');
        var cells = document.querySelectorAll('[data-sheet]');
        if (!register && !cells.length) return;

        function mark(id, on) {
            document.querySelectorAll('[data-sheet="' + id + '"]').forEach(function (c) { c.classList.toggle('on', on); });
            document.querySelectorAll('[data-row="' + id + '"]').forEach(function (r) { r.classList.toggle('on', on); });
        }
        document.querySelectorAll('[data-sheet], [data-row]').forEach(function (el) {
            var id = el.getAttribute('data-sheet') || el.getAttribute('data-row');
            el.addEventListener('mouseenter', function () { mark(id, true); });
            el.addEventListener('mouseleave', function () { mark(id, false); });
            el.addEventListener('focusin', function () { mark(id, true); });
            el.addEventListener('focusout', function () { mark(id, false); });
        });

        // Pratinjau gambar mengikuti kursor — hanya untuk mouse (bukan layar sentuh).
        var preview = document.querySelector('[data-reg-preview]');
        var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (register && preview && fine) {
            var img = preview.querySelector('img'), x = 0, y = 0, raf = 0;
            var move = function () {
                raf = 0;
                var w = preview.offsetWidth, h = preview.offsetHeight;
                var px = Math.min(x + 28, window.innerWidth - w - 16);
                var py = Math.min(Math.max(y - h / 2, 16), window.innerHeight - h - 16);
                preview.style.transform = 'translate3d(' + px + 'px,' + py + 'px,0)' + (reduceMotion ? '' : ' rotate(-1.5deg)');
            };
            register.querySelectorAll('a[data-preview]').forEach(function (a) {
                a.addEventListener('mouseenter', function () {
                    if (img.getAttribute('src') !== a.getAttribute('data-preview')) img.src = a.getAttribute('data-preview');
                    preview.classList.add('on');
                });
                a.addEventListener('mouseleave', function () { preview.classList.remove('on'); });
                a.addEventListener('mousemove', function (e) {
                    x = e.clientX; y = e.clientY;
                    if (!raf) raf = window.requestAnimationFrame(move);
                });
            });
        }

        // Filter cepat judul di halaman ini.
        var input = document.querySelector('[data-reg-filter]');
        var empty = document.querySelector('[data-reg-empty]');
        if (register && input) {
            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase(), shown = 0;
                register.querySelectorAll('li').forEach(function (li) {
                    var hit = !q || (li.getAttribute('data-title') || '').indexOf(q) !== -1;
                    li.hidden = !hit;
                    if (hit) shown++;
                });
                if (empty) empty.hidden = shown !== 0;
            });
        }
    }

    // ---------- 6. Galeri foto lapangan (carousel + lightbox) ----------
    function initGallery() {
        var root = document.querySelector('[data-gallery]');
        if (!root) return;
        var track = root.querySelector('[data-g-track]');
        var slides = track.querySelectorAll('.g-slide');
        var items = [];
        try { items = JSON.parse(root.querySelector('[data-g-items]').textContent || '[]'); } catch (e) { items = []; }
        var cur = 0, total = slides.length;
        var curEl = root.querySelector('[data-g-cur]');
        var cap = root.querySelector('[data-g-cap]');
        var thumbs = root.querySelectorAll('[data-g-go]');
        var pad = function (n) { return (n < 9 ? '0' : '') + (n + 1); };

        function render(i) {
            cur = i;
            if (curEl) curEl.textContent = pad(i);
            var it = items[i] || {};
            if (cap) cap.innerHTML = '';
            if (cap) {
                var t = document.createElement('span'); t.className = 't'; t.textContent = it.caption || '';
                var p = document.createElement('span'); p.className = 'mono'; p.textContent = it.place || '';
                cap.appendChild(t); cap.appendChild(p);
            }
            thumbs.forEach(function (b, k) {
                b.setAttribute('aria-selected', k === i ? 'true' : 'false');
                if (k === i && b.scrollIntoView && b.parentNode.scrollWidth > b.parentNode.clientWidth) {
                    b.parentNode.scrollTo({ left: b.offsetLeft - b.parentNode.clientWidth / 2 + b.offsetWidth / 2, behavior: reduceMotion ? 'auto' : 'smooth' });
                }
            });
        }
        function go(i) {
            i = (i + total) % total;
            track.scrollTo({ left: slides[i].offsetLeft - track.offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
            render(i);
        }
        // Geser manual (swipe/scroll) → sinkronkan indikator.
        var st;
        track.addEventListener('scroll', function () {
            clearTimeout(st);
            st = setTimeout(function () {
                var i = Math.round(track.scrollLeft / track.clientWidth);
                if (i !== cur && i >= 0 && i < total) render(i);
            }, 80);
        }, { passive: true });
        var prev = root.querySelector('[data-g-prev]'), next = root.querySelector('[data-g-next]');
        if (prev) prev.addEventListener('click', function () { go(cur - 1); });
        if (next) next.addEventListener('click', function () { go(cur + 1); });
        thumbs.forEach(function (b) { b.addEventListener('click', function () { go(+b.getAttribute('data-g-go')); }); });
        track.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); go(cur - 1); }
            if (e.key === 'ArrowRight') { e.preventDefault(); go(cur + 1); }
        });

        // Lightbox
        var lb = document.querySelector('[data-lightbox]');
        if (!lb || typeof lb.showModal !== 'function') return;
        var lbImg = lb.querySelector('[data-lb-img]'), lbCap = lb.querySelector('[data-lb-cap]'), lbCount = lb.querySelector('[data-lb-count]');
        var lbi = 0;
        function show(i) {
            lbi = (i + total) % total;
            var it = items[lbi] || {};
            lbImg.src = it.src || '';
            lbImg.alt = it.caption || '';
            lbCap.textContent = [it.caption, it.place].filter(Boolean).join(' — ');
            lbCount.textContent = pad(lbi) + ' / ' + pad(total - 1);
        }
        root.querySelectorAll('[data-g-open]').forEach(function (b) {
            b.addEventListener('click', function () { show(+b.getAttribute('data-g-open')); lb.showModal(); document.body.classList.add('lock'); });
        });
        lb.addEventListener('close', function () { document.body.classList.remove('lock'); go(lbi); });
        lb.querySelector('[data-lb-close]').addEventListener('click', function () { lb.close(); });
        lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(lbi - 1); });
        lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(lbi + 1); });
        lb.addEventListener('click', function (e) { if (e.target === lb) lb.close(); });
        lb.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') show(lbi - 1);
            if (e.key === 'ArrowRight') show(lbi + 1);
        });
        if (total < 2) { lb.querySelector('[data-lb-prev]').hidden = true; lb.querySelector('[data-lb-next]').hidden = true; }
    }

    // ---------- 7. /layanan: tandai tipe yang sedang dibaca di bilah chip ----------
    function initServiceNav() {
        var bar = document.querySelector('[data-svc-chips]');
        if (!bar || !('IntersectionObserver' in window)) return;
        var chips = bar.querySelectorAll('[data-chip]');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                var id = e.target.getAttribute('data-svc-group');
                chips.forEach(function (c) {
                    var on = c.getAttribute('data-chip') === id;
                    c.classList.toggle('on', on);
                    if (on) c.parentNode.scrollTo({ left: c.offsetLeft - 16, behavior: reduceMotion ? 'auto' : 'smooth' });
                });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        document.querySelectorAll('[data-svc-group]').forEach(function (s) { io.observe(s); });
    }

    // ---------- 8. Salin link halaman ----------
    function initCopyLink() {
        document.querySelectorAll('[data-copy-link]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(window.location.href).then(function () {
                    var tip = btn.querySelector('[data-copied]');
                    if (!tip) return;
                    tip.hidden = false;
                    setTimeout(function () { tip.hidden = true; }, 1800);
                });
            });
        });
    }

    function init() {
        drawAll(true);
        initParallax();
        initUi();
        initBlogIndex();
        initGallery();
        initServiceNav();
        initCopyLink();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
    // Font web bisa mengubah tinggi section setelah load → gambar ulang kontur.
    window.addEventListener('load', function () { drawAll(false); });
})();
