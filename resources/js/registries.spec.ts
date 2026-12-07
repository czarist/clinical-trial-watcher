import { beforeEach, describe, expect, it, vi } from 'vitest';

const get = vi.fn();
vi.mock('@/api/client', () => ({ api: { get: (...args: unknown[]) => get(...args) } }));

const { forgetRegistries, loadRegistries } = await import('@/registries');

const list = [{ key: 'umin', name: 'UMIN-CTR', terms_url: 'https://example.test', licence: 'x', attribution: null, commercial_use: false }];

describe('shared registry list', () => {
    beforeEach(() => {
        get.mockReset();
        forgetRegistries();
    });

    it('fetches the list once and shares it between pages', async () => {
        get.mockResolvedValue({ data: list });

        expect(await loadRegistries()).toEqual(list);
        expect(await loadRegistries()).toEqual(list);
        expect(get).toHaveBeenCalledTimes(1);
        expect(get).toHaveBeenCalledWith('/registries');
    });

    it('asks again after a failed request', async () => {
        get.mockRejectedValueOnce(new Error('offline')).mockResolvedValueOnce({ data: list });

        await expect(loadRegistries()).rejects.toThrow('offline');
        expect(await loadRegistries()).toEqual(list);
        expect(get).toHaveBeenCalledTimes(2);
    });
});
