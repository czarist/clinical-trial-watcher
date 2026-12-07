import { afterEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';

const aos = vi.hoisted(() => ({ init: vi.fn(), refreshHard: vi.fn() }));
vi.mock('aos', () => ({ default: aos }));

import { startMotion, startParallax } from '@/motion';

function prefersReducedMotion(reduce: boolean): void {
    vi.stubGlobal('matchMedia', (query: string) => ({ matches: reduce && query.includes('reduce'), media: query }));
}

describe('motion', () => {
    afterEach(() => {
        vi.unstubAllGlobals();
        aos.init.mockClear();
        aos.refreshHard.mockClear();
    });

    it('starts AOS once per element and measures again after a page change', async () => {
        prefersReducedMotion(false);
        const router = createRouter({ history: createMemoryHistory(), routes: [{ path: '/', component: { template: '<p />' } }, { path: '/pricing', component: { template: '<p />' } }] });

        startMotion(router);
        await router.push('/pricing');
        await new Promise((resolve) => setTimeout(resolve));

        expect(aos.init).toHaveBeenCalledWith(expect.objectContaining({ once: true }));
        expect(aos.refreshHard).toHaveBeenCalled();
    });

    it('does not animate when the visitor prefers reduced motion', () => {
        prefersReducedMotion(true);

        startMotion(createRouter({ history: createMemoryHistory(), routes: [] }));

        expect(aos.init).not.toHaveBeenCalled();
    });

    it('moves parallax layers by their share of the scroll and stops when asked', () => {
        prefersReducedMotion(false);
        vi.stubGlobal('requestAnimationFrame', (callback: FrameRequestCallback) => {
            callback(0);
            return 1;
        });
        const root = document.createElement('section');
        root.innerHTML = '<img data-parallax="0.5"><p data-parallax="-0.1"></p>';
        Object.defineProperty(root, 'offsetHeight', { value: 600 });
        let top = 0;
        root.getBoundingClientRect = () => ({ top }) as DOMRect;
        const [picture, text] = Array.from(root.querySelectorAll<HTMLElement>('[data-parallax]')) as [HTMLElement, HTMLElement];

        const stop = startParallax(root);
        top = -200;
        globalThis.dispatchEvent(new Event('scroll'));
        expect(picture.style.transform).toBe('translate3d(0px, 100px, 0px)');
        expect(text.style.transform).toBe('translate3d(0px, -20px, 0px)');

        top = -900;
        globalThis.dispatchEvent(new Event('scroll'));
        expect(picture.style.transform).toBe('translate3d(0px, 100px, 0px)');

        stop();
        top = -100;
        globalThis.dispatchEvent(new Event('scroll'));
        expect(picture.style.transform).toBe('translate3d(0px, 100px, 0px)');
    });

    it('leaves parallax layers still when the visitor prefers reduced motion', () => {
        prefersReducedMotion(true);
        const root = document.createElement('section');
        root.innerHTML = '<img data-parallax="0.5">';

        startParallax(root)();

        expect(root.querySelector('img')!.style.transform).toBe('');
    });
});
