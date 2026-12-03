<script setup lang="ts">
import StatusTrack from '@/components/StatusTrack.vue';
import { t } from '@/i18n';

/**
 * A drawing of the search page with synthetic studies, for the public website. The NCT numbers
 * are the placeholders used by the quality checks, not real registrations; study titles stay in
 * English, as registry data does in the app.
 */
const studies = [
    { nct: 'NCT00000001', title: 'Example study of an inhaled therapy in adults with asthma', status: 'RECRUITING', sponsor: 'Example University Hospital' },
    { nct: 'NCT00000002', title: 'Example study of breathing exercises for children with asthma', status: 'NOT_YET_RECRUITING', sponsor: 'Example Research Network' },
    { nct: 'NCT00000003', title: 'Example follow-up study of long-term asthma control', status: 'COMPLETED', sponsor: 'Example Health Institute' },
];
</script>

<template>
    <figure class="m-0 overflow-hidden rounded-panel border border-line bg-surface shadow-[0_18px_40px_rgb(11_20_39/0.12)]">
        <div class="flex items-center gap-1.5 border-b border-line bg-surface-raised px-3 py-2" aria-hidden="true">
            <span class="size-2.5 rounded-full bg-line" /><span class="size-2.5 rounded-full bg-line" /><span class="size-2.5 rounded-full bg-line" />
        </div>
        <div class="p-4">
            <div class="mb-4 flex items-center gap-2 rounded-control border border-line px-3 py-2 text-sm">
                <i class="fas fa-magnifying-glass text-muted" aria-hidden="true" />
                <span class="text-muted">{{ t('filters.condition') }}:</span>
                <span class="font-semibold">asthma</span>
                <span class="ml-auto rounded-full bg-mint-wash px-2 py-0.5 text-xs font-semibold text-mint-text">{{ t('search.count', { count: 3 }) }}</span>
            </div>
            <ul class="m-0 list-none space-y-3 p-0">
                <li v-for="study in studies" :key="study.nct" class="rounded-control border border-line p-3">
                    <p class="nct mb-1 text-xs text-muted">{{ study.nct }}</p>
                    <p class="mb-2 text-sm leading-snug font-semibold" lang="en">{{ study.title }}</p>
                    <StatusTrack :status="study.status" compact />
                </li>
            </ul>
        </div>
        <figcaption class="border-t border-line px-4 py-2 text-xs text-muted">{{ t('site.preview.example') }}</figcaption>
    </figure>
</template>
