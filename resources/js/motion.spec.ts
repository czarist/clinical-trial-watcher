import { afterEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';

const aos = vi.hoisted(() => ({ init: vi.fn(), refreshHard: vi.fn() }));
vi.mock('aos', () => ({ default: aos }));

import { startMotion } from '@/motion';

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
});
