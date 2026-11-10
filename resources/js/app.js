const hosts = document.querySelectorAll('[data-milk-wave]');

if (hosts.length) {
    const start = () => {
        import('./milk-wave.js')
            .then(({ initMilkWave }) => {
                window.__nigMilkWaveDestroy = Array.from(hosts, (host) => initMilkWave(host));
            })
            .catch(() => hosts.forEach((host) => host.classList.add('milk-wave--fallback')));
    };
    const idle = () => ('requestIdleCallback' in window ? requestIdleCallback(start, { timeout: 1500 }) : setTimeout(start, 200));

    if (document.readyState === 'complete') idle();
    else window.addEventListener('load', idle, { once: true });
}