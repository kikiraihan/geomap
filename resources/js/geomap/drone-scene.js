/* =============================================================
   GeoMap — animasi 3D halaman /pemetaan-drone (three.js)
   Sumber ini di-bundle (tree-shaking) ke public/js/geomap/drone-scene.js:
       npm run build:drone
   File hasil build ikut di-commit karena image Docker PHP tidak memuat Node.

   Adegan: quadcopter terbang jalur survei "zig-zag" (lawnmower) di atas
   terrain berkontur. Setiap beberapa meter drone "memotret": jejak foto
   (footprint) tertinggal di tanah dan saling tumpang tindih seperti
   akuisisi fotogrametri. Panel HUD di HTML ikut diperbarui.
   ============================================================= */
import {
    Scene, PerspectiveCamera, WebGLRenderer, Color, Fog, Group, Mesh, LineSegments, LineLoop,
    PlaneGeometry, BoxGeometry, CylinderGeometry, SphereGeometry, ConeGeometry, BufferGeometry,
    Float32BufferAttribute, EdgesGeometry, MeshLambertMaterial, MeshBasicMaterial, LineBasicMaterial,
    HemisphereLight, DirectionalLight, Vector3, MathUtils, DoubleSide, Clock,
} from 'three';

const INK = 0x17191b;
const PAPER = 0xf2eee4;
const ORANGE = 0xe5601a;
const LINE = 0xc9bea6;
const WATER = 0x2f6b85;

// ---------- noise sederhana (value noise, deterministik) ----------
function makeNoise(seed) {
    const perm = new Float32Array(512);
    let s = seed;
    for (let i = 0; i < 512; i++) { s = (s * 16807) % 2147483647; perm[i] = (s - 1) / 2147483646; }
    const smooth = (t) => t * t * (3 - 2 * t);
    const at = (x, y) => perm[((x & 255) + ((y & 255) * 31)) & 511];
    return (x, y) => {
        const xi = Math.floor(x), yi = Math.floor(y), xf = smooth(x - xi), yf = smooth(y - yi);
        const a = at(xi, yi), b = at(xi + 1, yi), c = at(xi, yi + 1), d = at(xi + 1, yi + 1);
        return a + (b - a) * xf + (c - a) * yf + (a - b - c + d) * xf * yf;
    };
}

const SIZE = 120;      // ukuran terrain (unit)
const SEG = 96;        // resolusi grid
const n1 = makeNoise(7), n2 = makeNoise(31);
function heightAt(x, z) {
    const h = n1(x / 26 + 50, z / 26 + 50) * 14 + n2(x / 9 + 10, z / 9 + 10) * 3;
    // lembah sungai landai di tengah
    const valley = Math.exp(-Math.pow((x + Math.sin(z / 14) * 8) / 10, 2)) * 6;
    return h - valley - 6;
}

// ---------- terrain: permukaan kertas + garis kontur (marching squares) ----------
function buildTerrain() {
    const g = new Group();

    const geo = new PlaneGeometry(SIZE, SIZE, SEG, SEG);
    geo.rotateX(-Math.PI / 2);
    const pos = geo.attributes.position;
    for (let i = 0; i < pos.count; i++) pos.setY(i, heightAt(pos.getX(i), pos.getZ(i)));
    geo.computeVertexNormals();
    const surface = new Mesh(geo, new MeshLambertMaterial({ color: PAPER, side: DoubleSide }));
    g.add(surface);

    // garis kontur tiap 1,5 unit, kontur indeks (tebal/gelap) tiap 5 garis
    const step = SIZE / SEG, cols = SEG + 1;
    const H = [];
    for (let j = 0; j <= SEG; j++) for (let i = 0; i <= SEG; i++) H.push(heightAt(-SIZE / 2 + i * step, -SIZE / 2 + j * step));
    const thin = [], thick = [];
    const interval = 1.5;
    let minH = Infinity, maxH = -Infinity;
    H.forEach((h) => { minH = Math.min(minH, h); maxH = Math.max(maxH, h); });
    for (let L = Math.ceil(minH / interval); L * interval < maxH; L++) {
        const t = L * interval, out = (L % 5 === 0) ? thick : thin;
        for (let j = 0; j < SEG; j++) for (let i = 0; i < SEG; i++) {
            const x0 = -SIZE / 2 + i * step, z0 = -SIZE / 2 + j * step;
            const c = [[x0, z0, H[j * cols + i]], [x0 + step, z0, H[j * cols + i + 1]], [x0 + step, z0 + step, H[(j + 1) * cols + i + 1]], [x0, z0 + step, H[(j + 1) * cols + i]]];
            const pts = [];
            for (let k = 0; k < 4; k++) {
                const a = c[k], b = c[(k + 1) % 4];
                if ((a[2] > t) !== (b[2] > t)) {
                    const f = (t - a[2]) / (b[2] - a[2]);
                    pts.push(a[0] + (b[0] - a[0]) * f, t + 0.05, a[1] + (b[1] - a[1]) * f);
                }
            }
            if (pts.length >= 6) out.push(...pts.slice(0, 6));
            if (pts.length === 12) out.push(...pts.slice(6, 12));
        }
    }
    const mk = (arr, color, opacity) => {
        const bg = new BufferGeometry();
        bg.setAttribute('position', new Float32BufferAttribute(arr, 3));
        return new LineSegments(bg, new LineBasicMaterial({ color, transparent: true, opacity }));
    };
    g.add(mk(thin, 0xa89b80, 0.55));
    g.add(mk(thick, 0x6f6450, 0.9));

    // sungai tipis mengikuti lembah
    const river = [];
    for (let z = -SIZE / 2; z <= SIZE / 2; z += 1.5) {
        const x = -Math.sin(z / 14) * 8;
        river.push(new Vector3(x, heightAt(x, z) + 0.12, z));
    }
    const rg = new BufferGeometry().setFromPoints(river);
    const rl = new LineSegments(rg, new LineBasicMaterial({ color: WATER }));
    // LineSegments butuh pasangan titik → duplikasi indeks
    const idx = [];
    for (let i = 0; i < river.length - 1; i++) idx.push(i, i + 1);
    rg.setIndex(idx);
    g.add(rl);

    return g;
}

// ---------- quadcopter dari primitif ----------
function buildDrone() {
    const d = new Group();
    const ink = new MeshLambertMaterial({ color: INK });
    const orange = new MeshLambertMaterial({ color: ORANGE });
    const grey = new MeshLambertMaterial({ color: 0x4a4c4e });

    const body = new Mesh(new BoxGeometry(2.2, 0.55, 1.4), ink);
    d.add(body);
    const top = new Mesh(new BoxGeometry(1.2, 0.3, 0.9), orange);
    top.position.y = 0.42;
    d.add(top);

    // gimbal + kamera
    const gimbal = new Mesh(new BoxGeometry(0.5, 0.35, 0.5), grey);
    gimbal.position.set(0.75, -0.45, 0);
    d.add(gimbal);
    const lens = new Mesh(new CylinderGeometry(0.16, 0.16, 0.2, 16), ink);
    lens.rotation.z = Math.PI / 2;
    lens.position.set(1.02, -0.45, 0);
    d.add(lens);

    const props = [];
    const armGeo = new BoxGeometry(2.6, 0.16, 0.22);
    const motorGeo = new CylinderGeometry(0.22, 0.22, 0.32, 14);
    const bladeGeo = new BoxGeometry(1.9, 0.03, 0.16);
    const discGeo = new CylinderGeometry(1.05, 1.05, 0.02, 32);
    const disc = new MeshBasicMaterial({ color: INK, transparent: true, opacity: 0.08 });
    [[1, 1], [1, -1], [-1, 1], [-1, -1]].forEach(([sx, sz], k) => {
        const arm = new Mesh(armGeo, ink);
        arm.position.set(sx * 0.9, 0.1, sz * 0.9);
        arm.rotation.y = Math.atan2(sz, -sx);
        d.add(arm);
        const motor = new Mesh(motorGeo, grey);
        motor.position.set(sx * 1.85, 0.3, sz * 1.85);
        d.add(motor);
        const prop = new Group();
        prop.position.set(sx * 1.85, 0.5, sz * 1.85);
        const b1 = new Mesh(bladeGeo, k % 2 ? orange : ink);
        const b2 = b1.clone(); b2.rotation.y = Math.PI / 2;
        prop.add(b1, b2, new Mesh(discGeo, disc));
        prop.userData.dir = k % 2 ? 1 : -1;
        props.push(prop);
        d.add(prop);
    });

    // kaki pendarat
    const legGeo = new BoxGeometry(0.08, 0.5, 1.4);
    [-0.5, 0.5].forEach((x) => { const leg = new Mesh(legGeo, grey); leg.position.set(x, -0.5, 0); d.add(leg); });

    // lampu status
    const led = new Mesh(new SphereGeometry(0.09, 8, 8), new MeshBasicMaterial({ color: 0x3ccf6e }));
    led.position.set(-1.12, 0.1, 0);
    d.add(led);

    d.userData.props = props;
    d.userData.led = led;
    d.scale.setScalar(1.7);
    return d;
}

// ---------- jalur survei zig-zag ----------
function buildPath() {
    const lanes = 7, half = 38, gap = (half * 2) / (lanes - 1), pts = [];
    for (let l = 0; l < lanes; l++) {
        const x = -half + l * gap;
        const a = l % 2 === 0 ? -half : half, b = -a;
        pts.push(new Vector3(x, 0, a), new Vector3(x, 0, b));
    }
    // panjang kumulatif untuk interpolasi kecepatan konstan
    const lens = [0];
    for (let i = 1; i < pts.length; i++) lens.push(lens[i - 1] + pts[i].distanceTo(pts[i - 1]));
    const total = lens[lens.length - 1];
    function at(dist, out) {
        dist = ((dist % total) + total) % total;
        let i = 1;
        while (i < lens.length - 1 && lens[i] < dist) i++;
        const f = (dist - lens[i - 1]) / (lens[i] - lens[i - 1] || 1);
        return out.copy(pts[i - 1]).lerp(pts[i], f);
    }
    return { pts, total, at };
}

export function mountDroneScene(host, opts = {}) {
    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hud = opts.hud || {};

    let renderer;
    try {
        renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch (e) {
        host.classList.add('no-webgl');
        return null;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);
    host.appendChild(renderer.domElement);

    const scene = new Scene();
    scene.fog = new Fog(new Color(PAPER), 70, 170);
    const camera = new PerspectiveCamera(38, 1, 0.5, 400);

    scene.add(new HemisphereLight(0xffffff, 0xd8ccb4, 1.6));
    const sun = new DirectionalLight(0xffffff, 1.4);
    sun.position.set(40, 80, 30);
    scene.add(sun);

    const world = new Group();
    scene.add(world);
    world.add(buildTerrain());

    // jalur terbang (garis putus2 oranye tipis di ketinggian terbang)
    const path = buildPath();
    const ALT = 16;
    const lineGeo = new BufferGeometry().setFromPoints(path.pts.map((p) => new Vector3(p.x, ALT, p.z)));
    const flightLine = new LineSegments(lineGeo, new LineBasicMaterial({ color: ORANGE, transparent: true, opacity: 0.35 }));
    const li = [];
    for (let i = 0; i < path.pts.length - 1; i++) li.push(i, i + 1);
    lineGeo.setIndex(li);
    world.add(flightLine);

    const drone = buildDrone();
    world.add(drone);

    // kerucut pandangan kamera (frustum) ke bawah
    const cone = new Mesh(new ConeGeometry(5.5, ALT, 4, 1, true), new MeshBasicMaterial({ color: ORANGE, transparent: true, opacity: 0.1, side: DoubleSide, depthWrite: false }));
    cone.rotation.y = Math.PI / 4;
    world.add(cone);
    const coneEdges = new LineSegments(new EdgesGeometry(cone.geometry), new LineBasicMaterial({ color: ORANGE, transparent: true, opacity: 0.45 }));
    cone.add(coneEdges);

    // jejak foto (pool footprint)
    const FOOT = 7.6, POOL = 90;
    const footGeo = new BufferGeometry().setFromPoints([
        new Vector3(-FOOT / 2, 0, -FOOT / 2), new Vector3(FOOT / 2, 0, -FOOT / 2),
        new Vector3(FOOT / 2, 0, FOOT / 2), new Vector3(-FOOT / 2, 0, FOOT / 2),
    ]);
    const footFill = new PlaneGeometry(FOOT, FOOT); footFill.rotateX(-Math.PI / 2);
    const foots = [];
    for (let i = 0; i < POOL; i++) {
        const g = new Group();
        const outline = new LineLoop(footGeo, new LineBasicMaterial({ color: ORANGE, transparent: true, opacity: 0 }));
        const fill = new Mesh(footFill, new MeshBasicMaterial({ color: ORANGE, transparent: true, opacity: 0, depthWrite: false }));
        g.add(outline, fill);
        g.visible = false;
        g.userData = { outline, fill, born: -1 };
        world.add(g);
        foots.push(g);
    }
    let footIdx = 0;

    // ---------- ukuran & kamera ----------
    let w = 1, h = 1;
    function resize() {
        w = host.clientWidth || 1; h = host.clientHeight || 1;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.fov = w < 640 ? 48 : 38;
        camera.updateProjectionMatrix();
    }
    resize();
    if ('ResizeObserver' in window) new ResizeObserver(resize).observe(host);
    else window.addEventListener('resize', resize);

    // parallax kursor
    let mx = 0, my = 0, tx = 0, ty = 0;
    host.addEventListener('pointermove', (e) => {
        const r = host.getBoundingClientRect();
        tx = ((e.clientX - r.left) / r.width - 0.5) * 2;
        ty = ((e.clientY - r.top) / r.height - 0.5) * 2;
    });
    host.addEventListener('pointerleave', () => { tx = 0; ty = 0; });

    // ---------- loop ----------
    const clock = new Clock();
    const SPEED = 7;           // unit/detik
    const SHOT_EVERY = 4.2;    // jarak antar foto (overlap ± 45% pada footprint 7,6)
    let dist = 0, lastShot = -999, shots = 0, running = false, raf = 0, elapsed = 0;
    const p = new Vector3(), ahead = new Vector3();

    function fmt(n) { return n.toLocaleString('id-ID'); }

    function update(dt) {
        elapsed += dt;
        dist += SPEED * dt;

        path.at(dist, p);
        path.at(dist + 2.5, ahead);
        const ground = heightAt(p.x, p.z);
        const bob = Math.sin(elapsed * 2.2) * 0.25;
        drone.position.set(p.x, ALT + bob, p.z);
        const yaw = Math.atan2(-(ahead.z - p.z), ahead.x - p.x);
        drone.rotation.y = MathUtils.lerp(drone.rotation.y, yaw, 0.08);
        drone.rotation.z = -0.08; // sedikit menunduk ke depan

        drone.userData.props.forEach((pr) => { pr.rotation.y += pr.userData.dir * dt * 38; });
        drone.userData.led.visible = Math.floor(elapsed * 2) % 2 === 0;

        const coneH = ALT - ground;
        cone.scale.set(1, coneH / ALT, 1);
        cone.position.set(p.x, ground + coneH / 2, p.z);

        // potret!
        if (dist - lastShot >= SHOT_EVERY) {
            lastShot = dist; shots++;
            const f = foots[footIdx]; footIdx = (footIdx + 1) % POOL;
            f.position.set(p.x, ground + 0.15, p.z);
            f.rotation.y = 0;
            f.visible = true;
            f.userData.born = elapsed;
            cone.material.opacity = 0.32;
            if (hud.photos) hud.photos.textContent = fmt(shots);
            if (hud.area) hud.area.textContent = (shots * 0.012).toFixed(2).replace('.', ',');
        }
        cone.material.opacity += (0.1 - cone.material.opacity) * 0.12;

        foots.forEach((f) => {
            if (!f.visible) return;
            const age = elapsed - f.userData.born;
            const life = Math.max(0, 1 - age / 22);
            f.userData.outline.material.opacity = 0.85 * life;
            f.userData.fill.material.opacity = (age < 0.25 ? 0.35 : 0.07) * life;
            if (life <= 0) f.visible = false;
        });

        if (hud.alt) hud.alt.textContent = (ALT - ground + bob).toFixed(1).replace('.', ',');

        // kamera: orbit pelan + parallax
        mx += (tx - mx) * 0.04; my += (ty - my) * 0.04;
        const ang = elapsed * 0.04 + 0.6 + mx * 0.25;
        const rad = w < 640 ? 112 : 96;
        camera.position.set(Math.cos(ang) * rad, 58 - my * 10, Math.sin(ang) * rad);
        camera.lookAt(drone.position.x * 0.35, 4, drone.position.z * 0.35);
    }

    function frame() {
        update(Math.min(clock.getDelta(), 0.05));
        renderer.render(scene, camera);
        if (running) raf = requestAnimationFrame(frame);
    }

    function start() { if (running || reduce) return; running = true; clock.getDelta(); raf = requestAnimationFrame(frame); }
    function stop() { running = false; cancelAnimationFrame(raf); }

    if (reduce) {
        // tanpa animasi: simulasikan ± 25 detik survei lalu gambar satu frame diam
        for (let i = 0; i < 750; i++) update(1 / 30);
        renderer.render(scene, camera);
        if ('ResizeObserver' in window) new ResizeObserver(() => renderer.render(scene, camera)).observe(host);
    } else if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => entries.forEach((e) => (e.isIntersecting ? start() : stop())), { threshold: 0.05 }).observe(host);
        document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    } else {
        start();
    }
    host.classList.add('is-ready');
    return { start, stop };
}

// auto-mount
function boot() {
    const host = document.querySelector('[data-drone-scene]');
    if (!host) return;
    const q = (k) => document.querySelector('[data-hud="' + k + '"]');
    mountDroneScene(host, { hud: { alt: q('alt'), photos: q('photos'), area: q('area') } });
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
