import { flushPromises, mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import type { PublicRegistry } from '@/api/types';
import { setLocale } from '@/i18n';

const registries: PublicRegistry[] = [
    { key: 'rebec', name: 'ReBEC', terms_url: 'https://ensaiosclinicos.gov.br/', licence: 'Recorded review text', attribution: 'Source: ReBEC', commercial_use: true },
    { key: 'new_registry', name: 'New registry', terms_url: 'https://example.test/terms', licence: 'CC BY 4.0', attribution: null, commercial_use: true },
];

vi.mock('@/registries', () => ({ loadRegistries: () => Promise.resolve(registries) }));

const SourcesPage = (await import('@/pages/SourcesPage.vue')).default;

describe('SourcesPage', () => {
    beforeEach(async () => {
        await setLocale('pt_BR');
    });

    it("shows each registry's licence and attribution in the reader's language, or the recorded text when none is written", async () => {
        const wrapper = mount(SourcesPage, { global: { stubs: { SiteIllustration: true } } });
        await flushPromises();

        const text = wrapper.text();
        expect(text).toContain('Registro público do Ministério da Saúde e da Fiocruz');
        expect(text).toContain('Fonte: ReBEC – Registro Brasileiro de Ensaios Clínicos');
        expect(text).not.toContain('Recorded review text');
        expect(text).toContain('CC BY 4.0');
    });
});
