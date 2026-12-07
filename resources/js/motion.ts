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

/**
 * Moves each element with a `data-parallax` attribute by a share of the scroll distance (the
 * attribute's value, such as 0.3), so a picture drifts slower than the page. Does nothing when
 * the visitor prefers reduced motion. Returns a function that stops listening.
 */
export function startParallax(root: HTMLElement): () => void {
    if (prefersReducedMotion()) return () => undefined;

    const layers = Array.from(root.querySelectorAll<HTMLElement>('[data-parallax]'));
    let frame = 0;

    const update = (): void => {
        frame = 0;
        const scrolled = Math.max(0, -root.getBoundingClientRect().top);
        // Past the element there is nothing to see move.
        if (scrolled > root.offsetHeight) return;
        for (const layer of layers) {
            const speed = Number(layer.dataset.parallax) || 0;
            layer.style.transform = `translate3d(0, ${(scrolled * speed).toFixed(1)}px, 0)`;
        }
    };
    const onScroll = (): void => {
        frame ||= requestAnimationFrame(update);
    };

    update();
    globalThis.addEventListener('scroll', onScroll, { passive: true });
    return () => {
        globalThis.removeEventListener('scroll', onScroll);
        if (frame) cancelAnimationFrame(frame);
    };
}
