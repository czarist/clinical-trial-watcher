import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import type { Alert, Digest, Paginated } from '@/api/types';

const get = vi.fn();
const post = vi.fn();

vi.mock('@/api/client', () => {
    class ApiError extends Error {
        constructor(
            public readonly status: number,
            message: string,
        ) {
            super(message);
        }
    }

    return { api: { get: (...args: unknown[]) => get(...args), post: (...args: unknown[]) => post(...args) }, ApiError };
});

const { ApiError } = await import('@/api/client');
const AlertsPage = (await import('@/pages/AlertsPage.vue')).default;

function alert(overrides: Partial<Alert> = {}): Alert {
    return {
        id: 7,
        name: 'Asthma in Brazil',
        criteria: { condition: 'asthma' },
        frequency: 'daily',
        is_active: true,
        last_notified_at: null,
        pending_matches_count: 0,
        ai_digest: { enabled: true, frequency: 'weekly', language: 'en' },
        ...overrides,
    } as Alert;
}

function page(alerts: Alert[], aiAvailable = true): Paginated<Alert> {
    return { data: alerts, meta: { total: alerts.length, alerts_limit: 100, ai_digests_available: aiAvailable } } as unknown as Paginated<Alert>;
}

function digest(status: Digest['status']): Digest {
    return { id: 42, alert_id: 7, status } as Digest;
}

async function render(alerts: Paginated<Alert>) {
    get.mockResolvedValueOnce(alerts);
    const wrapper = mount(AlertsPage, { global: { stubs: { RouterLink: { props: ['to'], template: '<a :href="to"><slot /></a>' } } } });
    await flushPromises();

    return wrapper;
}

describe('AlertsPage AI digest on request', () => {
    beforeEach(() => {
        get.mockReset();
        post.mockReset();
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('offers the button only for active alerts with AI digests on a paid plan', async () => {
        const wrapper = await render(page([alert(), alert({ id: 8, is_active: false }), alert({ id: 9, ai_digest: { enabled: false, frequency: 'weekly', language: 'en' } })]));
        expect(wrapper.findAll('[data-test="digest-request"]')).toHaveLength(1);

        const free = await render(page([alert()], false));
        expect(free.find('[data-test="digest-request"]').exists()).toBe(false);
    });

    it('asks once, polls the pending edition and links to it when ready', async () => {
        const wrapper = await render(page([alert()]));
        post.mockResolvedValueOnce({ data: digest('pending') });
        get.mockResolvedValueOnce({ data: digest('pending') }).mockResolvedValueOnce({ data: digest('generated') });

        await wrapper.get('[data-test="digest-request"] button').trigger('click');
        await flushPromises();

        expect(post).toHaveBeenCalledWith('/alerts/7/digests');
        expect(wrapper.get('[role="status"]').text()).toContain('Generating the AI digest of the last week');
        expect(wrapper.get('[data-test="digest-request"] button').attributes('disabled')).toBeDefined();

        await vi.advanceTimersByTimeAsync(3000);
        await vi.advanceTimersByTimeAsync(3000);
        await flushPromises();

        expect(get).toHaveBeenCalledWith('/digests/42');
        expect(wrapper.get('[role="status"] a').attributes('href')).toBe('/digests/42');
        expect(post).toHaveBeenCalledTimes(1);
    });

    it('says when there is nothing to summarize', async () => {
        const wrapper = await render(page([alert()]));
        post.mockResolvedValueOnce({ data: digest('empty') });

        await wrapper.get('[data-test="digest-request"] button').trigger('click');
        await flushPromises();

        expect(wrapper.get('[role="status"]').text()).toContain('No changes to summarize in the last week');
    });

    it('stops polling after two minutes and says where the digest will be', async () => {
        const wrapper = await render(page([alert()]));
        post.mockResolvedValueOnce({ data: digest('pending') });
        get.mockResolvedValue({ data: digest('pending') });

        await wrapper.get('[data-test="digest-request"] button').trigger('click');
        await flushPromises();
        await vi.advanceTimersByTimeAsync(3000 * 41);
        await flushPromises();

        expect(wrapper.get('[role="status"]').text()).toContain('Still generating');
        expect(get).toHaveBeenCalledTimes(1 + 40);
    });

    it('shows the server message when the request is refused', async () => {
        const wrapper = await render(page([alert()]));
        post.mockRejectedValueOnce(new ApiError(402, 'AI digests are part of the Pro AI and Team AI plans.'));

        await wrapper.get('[data-test="digest-request"] button').trigger('click');
        await flushPromises();

        expect(wrapper.get('[role="status"]').text()).toBe('AI digests are part of the Pro AI and Team AI plans.');
        expect(wrapper.get('[data-test="digest-request"] button').attributes('disabled')).toBeUndefined();
    });

    it('stops polling when the page closes', async () => {
        const wrapper = await render(page([alert()]));
        post.mockResolvedValueOnce({ data: digest('pending') });

        await wrapper.get('[data-test="digest-request"] button').trigger('click');
        await flushPromises();
        wrapper.unmount();
        await vi.advanceTimersByTimeAsync(30000);

        expect(get).toHaveBeenCalledTimes(1);
    });
});
