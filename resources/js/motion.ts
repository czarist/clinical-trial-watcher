import AOS from 'aos';
import 'aos/dist/aos.css';
import { nextTick } from 'vue';
import type { Router } from 'vue-router';

/** True when the visitor asked the system for less motion; then nothing animates. */
export function prefersReducedMotion(): boolean {
    return globalThis.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
}

/**
 * Starts AOS (Animate On Scroll) for elements with a `data-aos` attribute, on the public website
 * and inside the app. Each element animates once, when it first scrolls into view. AOS also watches the page
 * for elements added later (lists loaded from the API); after a page change it measures again.
 */
export function startMotion(router: Router): void {
    // With reduced motion AOS never starts; app.css keeps [data-aos] elements visible.
    if (prefersReducedMotion()) return;

    AOS.init({
        once: true,
        duration: 600,
        easing: 'ease-out-cubic',
        offset: 40,
    });

    router.afterEach(() => {
        void nextTick(() => AOS.refreshHard());
    });
}
