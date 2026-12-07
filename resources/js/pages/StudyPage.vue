<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import RegistryBadge from '@/components/RegistryBadge.vue';
import StatusTrack from '@/components/StatusTrack.vue';
import { api, ApiError } from '@/api/client';
import type { TrialDetail, TrialTranslation } from '@/api/types';
import { formatDate, formatNumber, locale, LOCALES, t } from '@/i18n';
import { phaseLabel, statusLabel, studyPath, studyTypeLabel } from '@/registry';
import { useAuthStore } from '@/stores/auth';

/** A ClinicalTrials.gov study by its NCT number, or any study by its registry and identifier there. */
const props = defineProps<{ nctId?: string; source?: string; sourceId?: string }>();

const auth = useAuthStore();
const trial = ref<TrialDetail | null>(null);
const error = ref<string | null>(null);

// Machine translation of the study's text into the interface language, asked for by the reader.
const translation = ref<TrialTranslation | null>(null);
const showOriginal = ref(false);
const translating = ref(false);
const translationError = ref<string | null>(null);
const translated = computed(() => (translation.value && !showOriginal.value ? translation.value.fields : null));
const text = computed(() => ({
    briefTitle: translated.value?.brief_title ?? trial.value?.brief_title ?? '',
    officialTitle: translated.value?.official_title ?? trial.value?.official_title ?? null,
    briefSummary: translated.value?.brief_summary ?? trial.value?.brief_summary ?? null,
    criteria: translated.value?.eligibility_criteria ?? trial.value?.eligibility.criteria ?? null,
    conditions: translated.value?.conditions ?? trial.value?.conditions ?? [],
}));
// The study's main condition, in the registry's words: an alert on it can be created from this page.
const mainCondition = computed(() => trial.value?.conditions?.[0]);
const languageName = computed(() => LOCALES.find((item) => item.code === locale.value)?.name ?? locale.value);

const countries = computed(() => [...new Set((trial.value?.locations ?? []).map((l) => l.country).filter(Boolean))]);
const outcomesByType = computed(() => ({
    PRIMARY: trial.value?.outcomes.filter((o) => o.type === 'PRIMARY') ?? [],
    SECONDARY: trial.value?.outcomes.filter((o) => o.type === 'SECONDARY') ?? [],
}));

watch(
    () => (props.nctId ? { path: props.nctId, id: props.nctId } : { path: `${props.source}/${encodeURIComponent(props.sourceId ?? '')}`, id: props.sourceId ?? '' }),
    async ({ path, id: nctId }) => {
        trial.value = null;
        error.value = null;
        try {
            trial.value = (await api.get<{ data: TrialDetail }>(`/trials/${path}`)).data;
            setTitle();
            await loadTranslation();
        } catch (exception) {
            error.value = exception instanceof ApiError && exception.status === 404
                ? t('study.notFound', { nctId })
                : t('study.loadFailed');
        }
    },
    { immediate: true },
);

function translationPath(): string {
    return `/trials/${trial.value!.source}/${encodeURIComponent(trial.value!.source_id)}/translations/${locale.value}`;
}

/** The stored translation for the current language, if one exists; never asks for a new one. */
async function loadTranslation(): Promise<void> {
    translation.value = null;
    showOriginal.value = false;
    translationError.value = null;
    if (!trial.value?.translatable) return;
    try {
        translation.value = (await api.get<{ data: TrialTranslation }>(translationPath())).data;
    } catch {
        translation.value = null; // not translated yet
    }
}

async function translate(): Promise<void> {
    translating.value = true;
    translationError.value = null;
    try {
        translation.value = (await api.post<{ data: TrialTranslation }>(translationPath())).data;
        showOriginal.value = false;
    } catch (exception) {
        translationError.value = exception instanceof ApiError && exception.status !== 422 && exception.message ? exception.message : t('study.translateFailed');
    } finally {
        translating.value = false;
    }
}

function setTitle(): void {
    if (trial.value) document.title = t('titles.suffix', { title: trial.value.nct_id ?? trial.value.source_id });
}

watch(locale, () => {
    setTitle();
    void loadTranslation();
});
</script>

<template>
    <div class="page">
        <p><RouterLink to="/search">{{ t('study.back') }}</RouterLink></p>
        <p v-if="error" class="notice error" role="alert">{{ error }}</p>
        <p v-else-if="!trial" class="muted" role="status"><i class="fas fa-circle-notch fa-spin mr-2 text-mint-text" aria-hidden="true" />{{ t('study.loading') }}</p>
        <article v-else class="study">
            <header class="max-w-[860px]">
                <p class="nct flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>{{ trial.nct_id ?? trial.source_id }}<span v-if="trial.acronym" class="muted"> ({{ trial.acronym }})</span></span>
                    <RegistryBadge :source="trial.source" :name="trial.registry" class="rounded-full border border-line px-2.5 py-0.5 font-sans text-xs text-muted" />
                </p>
                <h1 data-aos="fade-up">{{ text.briefTitle }}</h1>
                <p v-if="text.officialTitle && trial.official_title !== trial.brief_title" class="muted">{{ text.officialTitle }}</p>
                <div class="my-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm">
                    <!-- A new alert for studies on this study's main condition (in the registry's words). -->
                    <RouterLink v-if="auth.can('create_alerts') && mainCondition" class="button secondary" :to="{ path: '/alerts/new', query: { condition: mainCondition } }" data-test="create-alert">
                        <i class="fas fa-bell mr-1.5" aria-hidden="true" />{{ t('study.createAlert', { condition: mainCondition }) }}
                    </RouterLink>
                    <div v-if="trial.translatable && !translation?.same_language" class="contents" data-test="translation">
                    <template v-if="translation">
                        <span class="muted"><i class="fas fa-language mr-1.5" aria-hidden="true" />{{ t('study.machineTranslated') }}</span>
                        <button type="button" class="cursor-pointer font-semibold text-mint-text underline underline-offset-2 hover:no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mint" :aria-pressed="showOriginal" @click="showOriginal = !showOriginal">{{ showOriginal ? t('study.showTranslation') : t('study.showOriginal') }}</button>
                    </template>
                    <button v-else type="button" class="button secondary" :disabled="translating" @click="translate">
                        <i class="fas mr-1.5" :class="translating ? 'fa-circle-notch fa-spin' : 'fa-language'" aria-hidden="true" />{{ translating ? t('study.translating') : t('study.translate', { language: languageName }) }}
                    </button>
                    <span v-if="translationError" class="text-danger" role="alert">{{ translationError }}</span>
                    </div>
                </div>
                <StatusTrack class="my-6 max-w-[520px]" :status="trial.overall_status" />
                <p class="notice warning">{{ t('app.disclaimer') }}</p>
            </header>

            <div class="mt-8 grid items-start gap-8 min-[901px]:grid-cols-[minmax(0,1fr)_320px]">
                <div class="space-y-8">
                    <section data-aos="fade-up" v-if="text.briefSummary">
                        <h2>{{ t('study.summary') }}</h2>
                        <p class="whitespace-pre-line">{{ text.briefSummary }}</p>
                    </section>
                    <section data-aos="fade-up" v-if="trial.interventions.length">
                        <h2>{{ t('study.interventions') }}</h2>
                        <ul>
                            <li v-for="item in trial.interventions" :key="item.name"><strong>{{ item.name }}</strong><span v-if="item.type" class="muted"> ({{ item.type.toLowerCase().replace('_', ' ') }})</span><span v-if="item.description">: {{ item.description }}</span></li>
                        </ul>
                    </section>
                    <section data-aos="fade-up" v-if="outcomesByType.PRIMARY.length">
                        <h2>{{ t('study.primaryOutcomes') }}</h2>
                        <ul>
                            <li v-for="outcome in outcomesByType.PRIMARY" :key="outcome.measure">{{ outcome.measure }}<span v-if="outcome.time_frame" class="muted"> — {{ outcome.time_frame }}</span></li>
                        </ul>
                    </section>
                    <section data-aos="fade-up" v-if="trial.eligibility.criteria">
                        <h2>{{ t('study.eligibility') }}</h2>
                        <p class="muted">{{ t('study.ages', { min: trial.eligibility.min_age ?? t('study.notLimited'), max: trial.eligibility.max_age ?? t('study.notLimited') }) }}<template v-if="trial.eligibility.sex">, {{ t('study.sex', { sex: trial.eligibility.sex.toLowerCase() }) }}</template>. {{ t('study.teamDecides') }}</p>
                        <p class="whitespace-pre-line">{{ text.criteria }}</p>
                    </section>
                    <section data-aos="fade-up" v-if="trial.references.length">
                        <h2>{{ t('study.publications') }}</h2>
                        <ul class="space-y-2">
                            <li v-for="(reference, index) in trial.references" :key="reference.pmid ?? index">
                                {{ reference.citation }}
                                <a v-if="reference.pubmed_url" :href="reference.pubmed_url" target="_blank" rel="noopener">PubMed {{ reference.pmid }}</a>
                            </li>
                        </ul>
                    </section>
                    <section data-aos="fade-up" v-if="trial.status_history.length">
                        <h2>{{ t('study.statusHistory') }}</h2>
                        <ul>
                            <li v-for="change in trial.status_history" :key="change.detected_at">{{ t('study.statusChange', { date: formatDate(change.detected_at), before: statusLabel(change.previous_status), after: statusLabel(change.new_status) }) }}</li>
                        </ul>
                    </section>
                </div>

                <aside data-aos="fade-up" class="panel">
                    <dl class="mb-6 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                        <dt class="text-muted">{{ t('study.studyType') }}</dt><dd class="m-0">{{ trial.study_type ? studyTypeLabel(trial.study_type) : '—' }}</dd>
                        <dt class="text-muted">{{ t('study.phase') }}</dt><dd class="m-0">{{ trial.phases.length ? phaseLabel(trial.phases) : '—' }}</dd>
                        <dt class="text-muted">{{ t('study.enrollment') }}</dt><dd class="m-0">{{ trial.enrollment.count !== null ? formatNumber(trial.enrollment.count) : '—' }}<span v-if="trial.enrollment.type" class="muted"> ({{ trial.enrollment.type.toLowerCase() }})</span></dd>
                        <dt class="text-muted">{{ t('study.start') }}</dt><dd class="m-0">{{ formatDate(trial.start_date) }}</dd>
                        <dt class="text-muted">{{ t('study.primaryCompletion') }}</dt><dd class="m-0">{{ formatDate(trial.primary_completion_date) }}</dd>
                        <dt class="text-muted">{{ t('study.completion') }}</dt><dd class="m-0">{{ formatDate(trial.completion_date) }}</dd>
                        <dt class="text-muted">{{ t('study.sponsor') }}</dt><dd class="m-0">{{ trial.sponsor_name ?? '—' }}</dd>
                        <dt class="text-muted">{{ t('study.conditions') }}</dt><dd class="m-0">{{ text.conditions.join(', ') || '—' }}</dd>
                        <dt class="text-muted">{{ t('study.countries') }}</dt><dd class="m-0">{{ countries.join(', ') || '—' }}</dd>
                        <dt class="text-muted">{{ t('study.sites') }}</dt><dd class="m-0">{{ trial.locations.length }}</dd>
                        <dt class="text-muted">{{ t('study.lastUpdate') }}</dt><dd class="m-0">{{ formatDate(trial.last_update_post_date) }}</dd>
                    </dl>
                    <a v-if="trial.registry_url" class="button secondary" :href="trial.registry_url" target="_blank" rel="noopener">{{ t('study.openRegistry', { registry: trial.registry }) }}</a>
                    <p v-if="trial.attribution" class="muted">{{ trial.attribution }}</p>
                    <template v-if="trial.also_registered_as?.length">
                        <h2 class="mt-4 mb-1 text-base">{{ t('study.alsoRegistered') }}</h2>
                        <ul>
                            <li v-for="item in trial.also_registered_as" :key="`${item.source}:${item.source_id}`">
                                <a v-if="item.registry_url" :href="item.registry_url" target="_blank" rel="noopener">{{ item.source_id }}</a>
                                <span v-else>{{ item.source_id }}</span>
                                <RegistryBadge :source="item.source" :name="item.registry" class="ml-1.5 align-middle text-sm text-muted" />
                            </li>
                        </ul>
                    </template>
                    <p v-if="trial.duplicate_of" class="muted">
                        {{ t('study.shownAs') }}
                        <RouterLink :to="studyPath(trial.duplicate_of)">{{ trial.duplicate_of.source_id }}</RouterLink>
                    </p>
                </aside>
            </div>
        </article>
    </div>
</template>
