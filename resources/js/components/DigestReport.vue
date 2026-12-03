<script setup lang="ts">
import type { DigestContent } from '@/api/types';
import { matchLocale, t, tagOf } from '@/i18n';

/**
 * Renders a digest edition from the same stored content the email uses, so the report page
 * and the email always say the same thing.
 */
defineProps<{ content: DigestContent; sampleLabel?: string }>();

/** The edition keeps the language it was written in, whatever the page language is. */
const languageTag = (content: DigestContent): string => tagOf(matchLocale(content.language) ?? 'en');
</script>

<template>
    <article class="max-w-[78ch] rounded-panel border border-line bg-surface p-6" :lang="languageTag(content)">
        <p v-if="sampleLabel" class="mb-4 rounded-control bg-amber-wash px-3 py-2 font-bold text-amber">{{ sampleLabel }}</p>
        <header>
            <h2 class="m-0">{{ content.title }}</h2>
            <p class="mt-1 text-muted">{{ content.period.label }}</p>
            <p>{{ content.intro }}</p>
        </header>

        <ol class="m-0 mt-6 list-none p-0">
            <li data-aos="fade-up" v-for="item in content.items" :key="`${item.rank}-${item.nct_id}`" class="border-t-2 border-ink py-4">
                <h3 class="m-0 text-base leading-snug">
                    <span class="nct mr-2">{{ item.nct_id ?? item.source_id ?? content.labels.missing_fact }}</span>
                    {{ item.title ?? content.labels.missing_fact }}
                </h3>
                <p v-if="item.status" class="m-0 mt-2 inline-block rounded-control bg-mint-wash px-2 text-sm font-bold text-mint-text">{{ item.status }}</p>
                <p class="my-3">{{ item.summary }}</p>
                <ul class="mb-3 pl-4">
                    <li v-for="fact in item.facts" :key="fact">{{ fact }}</li>
                </ul>
                <ul class="m-0 list-none border-l-[3px] border-mint pl-3 text-sm" :aria-label="content.labels.why_matches ?? t('digests.whyMatches')">
                    <li v-for="reason in item.reasons" :key="reason">{{ reason }}</li>
                </ul>
                <p class="m-0 mt-2 text-sm text-muted">
                    {{ content.labels.updated_on.replace(':date', item.update_date_label ?? content.labels.missing_fact) }}
                    <template v-if="item.url">
                        ·
                        <a :href="item.url" target="_blank" rel="noopener noreferrer">{{ content.labels.view_registry }}</a>
                    </template>
                </p>
                <p class="m-0 mt-2 text-sm text-muted">{{ item.summary_source === 'ai' ? content.labels.source_ai : content.labels.source_factual }}</p>
            </li>
        </ol>

        <footer class="border-t border-line pt-3 text-sm text-muted">
            <p>{{ content.notice }}</p>
        </footer>
    </article>
</template>
