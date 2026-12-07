import { flushPromises, mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import type { TrialDetail, TrialTranslation } from '@/api/types';
import { setLocale } from '@/i18n';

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
const StudyPage = (await import('@/pages/StudyPage.vue')).default;

function study(overrides: Partial<TrialDetail> = {}): TrialDetail {
    return {
        source: 'drks',
        source_id: 'DRKS00012345',
        registry: 'DRKS',
        nct_id: null,
        brief_title: 'Aspirin nach Operation',
        official_title: null,
        brief_summary: 'Verhindert Aspirin Gerinnsel?',
        overall_status: 'RECRUITING',
        phases: [],
        conditions: ['Thrombose'],
        enrollment: { count: null, type: null },
        eligibility: { criteria: 'Erwachsene', min_age: null, max_age: null, sex: null },
        locations: [],
        interventions: [],
        outcomes: [],
        references: [],
        status_history: [],
        translatable: true,
        ...overrides,
    } as unknown as TrialDetail;
}

function translation(overrides: Partial<TrialTranslation> = {}): TrialTranslation {
    return {
        locale: 'pt_BR',
        source_language: 'de',
        same_language: false,
        fields: { brief_title: 'Aspirina após cirurgia', brief_summary: 'A aspirina evita coágulos?', eligibility_criteria: 'Adultos', conditions: ['Trombose'] },
        translator: 'libretranslate',
        translated_at: '2026-12-07T10:00:00+00:00',
        ...overrides,
    };
}

async function render(trial: TrialDetail, stored: TrialTranslation | null) {
    get.mockImplementation((path: string) => {
        if (path.includes('/translations/')) return stored ? Promise.resolve({ data: stored }) : Promise.reject(new ApiError(404, 'Not translated yet.'));
        return Promise.resolve({ data: trial });
    });
    const wrapper = mount(StudyPage, {
        props: { source: trial.source, sourceId: trial.source_id },
        global: { stubs: { RouterLink: { props: ['to'], template: '<a :href="to"><slot /></a>' }, StatusTrack: true, RegistryBadge: true } },
    });
    await flushPromises();

    return wrapper;
}

describe('StudyPage translation', () => {
    beforeEach(async () => {
        get.mockReset();
        post.mockReset();
        await setLocale('pt_BR');
    });

    it('shows a stored translation and lets the reader switch to the original', async () => {
        const wrapper = await render(study(), translation());

        expect(get).toHaveBeenCalledWith('/trials/drks/DRKS00012345/translations/pt_BR');
        expect(wrapper.find('h1').text()).toBe('Aspirina após cirurgia');
        expect(wrapper.text()).toContain('A aspirina evita coágulos?');
        expect(wrapper.text()).toContain('Trombose');

        await wrapper.find('[data-test="translation"] button').trigger('click');
        expect(wrapper.find('h1').text()).toBe('Aspirin nach Operation');
        expect(wrapper.text()).toContain('Verhindert Aspirin Gerinnsel?');
        expect(post).not.toHaveBeenCalled();
    });

    it('asks for a translation only when the reader clicks', async () => {
        const wrapper = await render(study(), null);
        expect(wrapper.find('h1').text()).toBe('Aspirin nach Operation');

        post.mockResolvedValueOnce({ data: translation() });
        await wrapper.find('[data-test="translation"] button').trigger('click');
        await flushPromises();

        expect(post).toHaveBeenCalledWith('/trials/drks/DRKS00012345/translations/pt_BR');
        expect(wrapper.find('h1').text()).toBe('Aspirina após cirurgia');
    });

    it('shows the server message when translation fails and hides itself for text already in the language', async () => {
        const wrapper = await render(study(), null);
        post.mockRejectedValueOnce(new ApiError(503, 'O serviço de tradução não respondeu.'));
        await wrapper.find('[data-test="translation"] button').trigger('click');
        await flushPromises();
        expect(wrapper.find('[role="alert"]').text()).toBe('O serviço de tradução não respondeu.');

        const same = await render(study(), translation({ same_language: true, fields: null }));
        expect(same.find('[data-test="translation"]').exists()).toBe(false);
        expect(same.find('h1').text()).toBe('Aspirin nach Operation');
    });

    it('offers nothing when the server cannot translate', async () => {
        const wrapper = await render(study({ translatable: false }), null);

        expect(wrapper.find('[data-test="translation"]').exists()).toBe(false);
        expect(get).toHaveBeenCalledTimes(1);
    });
});
