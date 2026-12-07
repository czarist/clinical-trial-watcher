import { mount } from '@vue/test-utils';
import { afterEach, describe, expect, it } from 'vitest';
import RegistryBadge from '@/components/RegistryBadge.vue';
import { setLocale } from '@/i18n';
import { registryPlace, studyPath } from '@/registry';

describe('registry places', () => {
    afterEach(async () => {
        await setLocale('en');
    });

    it('names the country of each registry in the reader language, with its flag', async () => {
        const umin = registryPlace('umin');
        expect(umin.label).toBe('Japan');
        expect(umin.flag).toContain('flag-icons-jp');
        expect(registryPlace('ctis').label).toBe('European Union');

        await setLocale('pt_BR');
        expect(registryPlace('rebec').label).toBe('Brasil');
    });

    it('shows a registry without a country as international', () => {
        expect(registryPlace('isrctn')).toEqual({ flag: null, label: 'International' });
    });

    it('addresses a study by NCT number only when it comes from ClinicalTrials.gov', () => {
        expect(studyPath({ source: 'clinicaltrials_gov', source_id: 'NCT01234567', nct_id: 'NCT01234567' })).toBe('/studies/NCT01234567');
        expect(studyPath({ source: 'umin', source_id: 'UMIN000012345', nct_id: null })).toBe('/studies/umin/UMIN000012345');
        expect(studyPath({ source: 'euctr', source_id: '2019-001234-12/DE', nct_id: 'NCT01234567' })).toBe('/studies/euctr/2019-001234-12%2FDE');
    });

    it('renders the flag and name, or a globe for international registries', () => {
        const named = mount(RegistryBadge, { props: { source: 'drks', name: 'DRKS', size: 'md' } });
        expect(named.get('img').attributes('alt')).toBe('Germany');
        expect(named.text()).toContain('DRKS');

        const bare = mount(RegistryBadge, { props: { source: 'isrctn' } });
        expect(bare.find('img').exists()).toBe(false);
        expect(bare.find('.fa-earth-americas').exists()).toBe(true);
        expect(bare.text()).toBe('International');
    });
});
