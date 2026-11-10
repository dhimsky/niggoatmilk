/**
 * Soft Milk Wave — WebGL background untuk Hero (Three.js + GLSL).
 * - Hanya mengimpor modul Three.js yang dipakai (tree-shaking).
 * - Dimuat dinamis oleh app.js, hanya di halaman yang punya [data-milk-wave].
 * - Tidak menyentuh GSAP / ScrollTrigger.
 */
import {
    WebGLRenderer,
    Scene,
    OrthographicCamera,
    PlaneGeometry,
    Mesh,
    ShaderMaterial,
    Vector2,
    Color,
} from 'three';

const VERTEX = /* glsl */ `
    varying vec2 vUv;
    void main() {
        vUv = uv;
        gl_Position = vec4(position.xy, 0.0, 1.0);
    }
`;

const FRAGMENT = /* glsl */ `
    precision highp float;
    varying vec2 vUv;

    uniform float uTime;
    uniform vec2  uRes;
    uniform vec3  uWhite;
    uniform vec3  uIce;
    uniform vec3  uSky;

    // Value-noise 3D yang halus & murah (tanpa tekstur)
    float hash(vec3 p) {
        p = fract(p * 0.3183099 + 0.1);
        p *= 17.0;
        return fract(p.x * p.y * p.z * (p.x + p.y + p.z));
    }
    float noise(vec3 x) {
        vec3 i = floor(x);
        vec3 f = fract(x);
        f = f * f * (3.0 - 2.0 * f);
        return mix(
            mix(mix(hash(i + vec3(0,0,0)), hash(i + vec3(1,0,0)), f.x),
                mix(hash(i + vec3(0,1,0)), hash(i + vec3(1,1,0)), f.x), f.y),
            mix(mix(hash(i + vec3(0,0,1)), hash(i + vec3(1,0,1)), f.x),
                mix(hash(i + vec3(0,1,1)), hash(i + vec3(1,1,1)), f.x), f.y),
            f.z);
    }
    float fbm(vec3 p) {
        float v = 0.0, a = 0.5;
        for (int i = 0; i < OCTAVES; i++) {
            v += a * noise(p);
            p = p * 2.02 + vec3(11.7, 3.1, 7.3);
            a *= 0.45;
        }
        return v;
    }

    // Tinggi permukaan susu: domain-warp lembut -> gelombang organik
    float height(vec2 p, float t) {
        vec2 q = vec2(fbm(vec3(p * 0.8, t)), fbm(vec3(p * 0.8 + 5.2, t + 1.7)));
        float h = fbm(vec3(p + 1.3 * q, t * 0.8));
        h += 0.22 * sin(p.x * 0.9 + q.y * 2.2 + t * 1.4);
        return h;
    }

    void main() {
        float aspect = uRes.x / uRes.y;
        vec2 p = (vUv - 0.5) * vec2(aspect, 1.0) * 1.5;
        float t = uTime;

        float h = height(p, t);
        // Normal dari turunan layar (WebGL2) -> pencahayaan lembut
        float dx = dFdx(h) * uRes.x * 0.5;
        float dy = dFdy(h) * uRes.y * 0.5;
        vec3 n = normalize(vec3(-dx * 6.0, -dy * 6.0, 4.0));

        vec3 L = normalize(vec3(-0.45, 0.65, 0.62));
        float diff = clamp(dot(n, L) * 0.5 + 0.5, 0.0, 1.0);
        float spec = pow(max(dot(reflect(-L, n), vec3(0.0, 0.0, 1.0)), 0.0), 14.0);

        // Warna: dasar putih -> ice, lembah sedikit sky blue
        float shade = smoothstep(0.35, 0.8, diff);
        vec3 col = mix(uIce, uWhite, shade);
        float trough = smoothstep(0.62, 0.30, h);
        col = mix(col, uSky, trough * 0.20);
        col += spec * 0.40;

        // Vinyet sangat halus agar tepi tetap tenang & teks terbaca
        float vig = smoothstep(1.35, 0.25, length((vUv - 0.5) * vec2(aspect * 0.8, 1.0)));
        col = mix(uIce, col, 0.55 + 0.45 * vig);

        gl_FragColor = vec4(col, 1.0);
    }
`;

function hasWebGL2() {
    try {
        const c = document.createElement('canvas');
        return !!c.getContext('webgl2', { failIfMajorPerformanceCaveat: true });
    } catch {
        return false;
    }
}

export function initMilkWave(host) {
    const canvas = host.querySelector('canvas');
    const reduceMQ = window.matchMedia('(prefers-reduced-motion: reduce)');
    const coarse = window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 768;

    const fallback = () => host.classList.add('milk-wave--fallback');

    if (!canvas || !hasWebGL2()) {
        fallback();
        return () => {};
    }

    let renderer;
    try {
        renderer = new WebGLRenderer({
            canvas,
            antialias: false,          // gelombang halus, tidak perlu MSAA
            alpha: false,
            powerPreference: 'low-power',
            depth: false,
            stencil: false,
        });
    } catch {
        fallback();
        return () => {};
    }

    // Resolusi render dibatasi: konten halus -> cukup 50-65% dari piksel layar
    let quality = coarse ? 0.5 : 0.8;
    const maxDpr = coarse ? 1 : 1.5;
    const octaves = coarse ? 3 : 4;

    const scene = new Scene();
    const camera = new OrthographicCamera(-1, 1, 1, -1, 0, 1);
    const geometry = new PlaneGeometry(2, 2);
    const material = new ShaderMaterial({
        vertexShader: VERTEX,
        fragmentShader: FRAGMENT,
        defines: { OCTAVES: octaves },
        uniforms: {
            uTime: { value: 0 },
            uRes: { value: new Vector2(1, 1) },
            uWhite: { value: new Color('#FFFFFF') },
            uIce: { value: new Color('#F2F8FC') },
            uSky: { value: new Color('#64C5E8') },
        },
        depthTest: false,
        depthWrite: false,
    });
    scene.add(new Mesh(geometry, material));

    let raf = 0;
    let running = false;
    let visible = true;
    let destroyed = false;
    let readyMarked = false;
    let simTime = 0;
    let last = 0;
    let slowFrames = 0;
    const SPEED = 0.07; // lambat & tenang

    function resize() {
        const w = Math.max(1, host.clientWidth);
        const h = Math.max(1, host.clientHeight);
        const dpr = Math.min(window.devicePixelRatio || 1, maxDpr) * quality;
        renderer.setPixelRatio(dpr);
        renderer.setSize(w, h, false);
        material.uniforms.uRes.value.set(w * dpr, h * dpr);
        renderOnce();
    }

    function draw() {
        material.uniforms.uTime.value = simTime;
        renderer.render(scene, camera);
        if (!readyMarked) {
            readyMarked = true;
            host.classList.add('milk-wave--ready');
        }
    }

    function renderOnce() {
        if (!destroyed && !running) draw();
    }

    function frame(now) {
        if (!running) return;
        raf = requestAnimationFrame(frame);
        const dt = Math.min((now - last) / 1000, 0.1);
        last = now;
        simTime += dt * SPEED;
        draw();

        // Adaptif: jika perangkat lambat, turunkan resolusi satu kali
        if (dt > 0.034) {
            if (++slowFrames > 20 && quality > 0.4) {
                quality = 0.4;
                slowFrames = 0;
                resize();
            }
        } else if (slowFrames > 0) {
            slowFrames--;
        }
    }

    function shouldRun() {
        return visible && !document.hidden && !reduceMQ.matches && !destroyed;
    }

    function sync() {
        if (shouldRun()) {
            if (!running) {
                running = true;
                last = performance.now();
                raf = requestAnimationFrame(frame);
            }
        } else {
            running = false;
            cancelAnimationFrame(raf);
            renderOnce(); // reduced-motion: satu frame statis
        }
    }

    // Pause saat hero keluar viewport
    const io = new IntersectionObserver(
        (entries) => {
            visible = entries[0].isIntersecting;
            sync();
        },
        { threshold: 0 }
    );
    io.observe(host);

    // Resize (debounce ringan)
    let rt = 0;
    const ro = new ResizeObserver(() => {
        clearTimeout(rt);
        rt = setTimeout(resize, 120);
    });
    ro.observe(host);

    const onVis = () => sync();
    const onMotion = () => sync();
    document.addEventListener('visibilitychange', onVis);
    reduceMQ.addEventListener('change', onMotion);

    const onLost = (e) => {
        e.preventDefault();
        running = false;
        cancelAnimationFrame(raf);
        fallback();
    };
    const onRestored = () => {
        host.classList.remove('milk-wave--fallback');
        resize();
        sync();
    };
    canvas.addEventListener('webglcontextlost', onLost);
    canvas.addEventListener('webglcontextrestored', onRestored);

    resize();
    sync();

    function destroy() {
        if (destroyed) return;
        destroyed = true;
        running = false;
        cancelAnimationFrame(raf);
        clearTimeout(rt);
        io.disconnect();
        ro.disconnect();
        document.removeEventListener('visibilitychange', onVis);
        reduceMQ.removeEventListener('change', onMotion);
        canvas.removeEventListener('webglcontextlost', onLost);
        canvas.removeEventListener('webglcontextrestored', onRestored);
        window.removeEventListener('pagehide', onPageHide);
        window.removeEventListener('pageshow', onPageShow);
        geometry.dispose();
        material.dispose();
        renderer.dispose();
        renderer.forceContextLoss();
    }

    // Bangun ulang dengan canvas baru (canvas yang context-nya hilang tidak bisa dipakai lagi)
    function rebuild() {
        destroy();
        const fresh = canvas.cloneNode(false);
        canvas.replaceWith(fresh);
        host.classList.remove('milk-wave--ready', 'milk-wave--fallback');
        window.__nigMilkWaveDestroy = initMilkWave(host);
    }

    // Back/forward cache: halaman dibekukan lalu dipulihkan TANPA menjalankan ulang script.
    // Saat masuk bfcache cukup pause (jangan destroy); saat dipulihkan lanjutkan / bangun ulang.
    function onPageHide(e) {
        if (e.persisted) {
            running = false;
            cancelAnimationFrame(raf);
        } else {
            destroy(); // halaman benar-benar ditutup
        }
    }
    function onPageShow(e) {
        if (!e.persisted || destroyed) return;
        if (renderer.getContext().isContextLost()) {
            rebuild();
        } else {
            resize();
            sync();
        }
    }
    window.addEventListener('pagehide', onPageHide);
    window.addEventListener('pageshow', onPageShow);
    return destroy;
}