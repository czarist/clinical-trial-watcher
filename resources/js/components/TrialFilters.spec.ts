import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import type { SearchCriteria } from '@/api/types';

const registries = [
    { key: 'umin', name: 'UMIN-CTR', terms_url: 'https://example.test', licence: 'x', attribution: null, commercial_use: false },
    { key: 'isrctn', name: 'ISRCTN', terms_url: 'https://example.test', licence: 'x', attribution: null, commercial_use: true },
];
vi.mock('@/registries', () => ({ loadRegistries: () => Promise.resolve(registries) }));

const { default: TrialFilters } = await import('@/components/TrialFilters.vue');

describe('search filters', () => {
    it('filters by the registries studies come from, with their flags', async () => {
        const wrapper = mount(TrialFilters, { props: { modelValue: { source: ['isrctn'] } as SearchCriteria } });
        await flushPromises();

        const chips = wrapper.findAll('fieldset label').filter((chip) => ['UMIN-CTR', 'ISRCTN'].includes(chip.text()));
        expect(chips).toHaveLength(2);
        expect(chips[0]!.find('img').exists()).toBe(true);
        expect(chips[1]!.find('.fa-earth-americas').exists()).toBe(true);
        expect(chips[1]!.get('input').element.checked).toBe(true);

        await chips[0]!.get('input').trigger('change');
        await chips[1]!.get('input').trigger('change');
        await wrapper.get('form').trigger('submit');

        expect(wrapper.emitted('update:modelValue')!.at(-1)).toEqual([{ source: ['umin'] }]);
    });
});
