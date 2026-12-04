import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('countUp', (target = 0) => ({
    display: Number(target) || 0,
    init() {
        const end = Number(target) || 0;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reduced || end <= 0) {
            this.display = end;
            return;
        }

        const duration = 650;
        const startTime = performance.now();

        const step = (now) => {
            const elapsed = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - elapsed, 3);
            this.display = Math.round(eased * end);

            if (elapsed < 1) {
                requestAnimationFrame(step);
            } else {
                this.display = end;
            }
        };

        this.display = 0;
        requestAnimationFrame(step);
    },
}));

Alpine.start();
