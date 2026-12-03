<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import CookiePreferences from '@/components/CookiePreferences.vue';
import { formatDate, locale, t } from '@/i18n';
import { fillLegalText, loadLegalDocuments, loadLegalInfo, type LegalDocumentName, type LegalDocuments, type LegalInfo } from '@/legal';

const props = defineProps<{ document: LegalDocumentName }>();

const documents = ref<LegalDocuments | null>(null);
const info = ref<LegalInfo | null>(null);
const failed = ref(false);

// The documents follow the reader's language; the operator details are loaded once.
watch(
    locale,
    async (code) => {
        failed.value = false;
        try {
            [documents.value, info.value] = await Promise.all([loadLegalDocuments(code), loadLegalInfo()]);
        } catch {
            failed.value = true;
        }
    },
    { immediate: true },
);

const current = computed(() => documents.value?.[props.document] ?? null);

function fill(text: string): string {
    return info.value ? fillLegalText(text, info.value, t('site.legal.notConfigured')) : text;
}
</script>

<template>
    <div class="page">
        <p v-if="failed" class="notice error" role="alert">{{ t('site.legal.loadFailed') }}</p>
        <p v-else-if="!current || !info" class="muted" role="status"><i class="fas fa-circle-notch fa-spin mr-2 text-mint-text" aria-hidden="true" />{{ t('site.legal.loading') }}</p>
        <article v-else class="mx-auto max-w-[80ch]">
            <h1 data-aos="fade-up">{{ current.title }}</h1>
            <p class="text-sm text-muted">{{ t('site.legal.version', { version: formatDate(info.version) }) }}</p>
            <p v-if="!info.reviewed" class="notice warning">{{ t('site.legal.draft') }}</p>
            <p class="text-lg">{{ fill(current.summary) }}</p>
            <p v-if="locale !== 'en'" class="text-sm text-muted">{{ t('site.legal.translationNote') }}</p>

            <CookiePreferences v-if="document === 'cookies'" class="my-8" />

            <nav data-aos="fade-up" class="panel my-8" :aria-label="t('site.legal.contents')">
                <h2 class="text-base">{{ t('site.legal.contents') }}</h2>
                <ol class="m-0 columns-1 text-sm sm:columns-2">
                    <li v-for="section in current.sections" :key="section.id"><a :href="`#${section.id}`">{{ section.heading }}</a></li>
                </ol>
            </nav>

            <section data-aos="fade-up" v-for="section in current.sections" :id="section.id" :key="section.id" class="mt-8 scroll-mt-24">
                <h2 class="text-xl">{{ section.heading }}</h2>
                <template v-for="(block, index) in section.body" :key="index">
                    <p v-if="typeof block === 'string'">{{ fill(block) }}</p>
                    <ul v-else class="mb-3">
                        <li v-for="(item, itemIndex) in block.list" :key="itemIndex" class="mb-1">{{ fill(item) }}</li>
                    </ul>
                </template>
            </section>
        </article>
    </div>
</template>
