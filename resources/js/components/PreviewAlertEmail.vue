<script setup lang="ts">
import { t } from '@/i18n';
import { statusLabel } from '@/registry';

/** A drawing of an alert email with synthetic changes, for the public website. */
</script>

<template>
    <figure class="m-0 overflow-hidden rounded-panel border border-line bg-surface shadow-[0_18px_40px_rgb(11_20_39/0.12)]">
        <div class="flex items-center gap-3 border-b border-line bg-surface-raised px-4 py-3">
            <img src="/logo.svg" alt="" width="32" height="32" class="rounded-lg" />
            <div class="min-w-0">
                <p class="m-0 text-sm font-semibold">{{ t('app.name') }}</p>
                <p class="m-0 truncate text-sm text-muted">{{ t('site.preview.emailSubject', { name: t('site.preview.alertName') }) }}</p>
            </div>
            <i class="fas fa-envelope ml-auto text-mint-text" aria-hidden="true" />
        </div>
        <ul class="m-0 list-none space-y-3 p-4">
            <li class="flex gap-3 rounded-control border border-line p-3">
                <i class="fas fa-circle-play mt-1 text-mint-text" aria-hidden="true" />
                <div class="min-w-0 text-sm">
                    <p class="nct mb-1 text-xs text-muted">NCT00000002</p>
                    <p class="m-0">{{ t('site.preview.statusChanged', { from: statusLabel('NOT_YET_RECRUITING'), to: statusLabel('RECRUITING') }) }}</p>
                </div>
            </li>
            <li class="flex gap-3 rounded-control border border-line p-3">
                <i class="fas fa-location-dot mt-1 text-mint-text" aria-hidden="true" />
                <div class="min-w-0 text-sm">
                    <p class="nct mb-1 text-xs text-muted">NCT00000001</p>
                    <p class="m-0">{{ t('site.preview.siteAdded', { place: 'Porto Alegre, Brazil' }) }}</p>
                </div>
            </li>
            <li class="flex gap-3 rounded-control border border-line p-3">
                <i class="fas fa-square-poll-vertical mt-1 text-mint-text" aria-hidden="true" />
                <div class="min-w-0 text-sm">
                    <p class="nct mb-1 text-xs text-muted">NCT00000003</p>
                    <p class="m-0">{{ t('site.preview.resultsPosted') }}</p>
                </div>
            </li>
        </ul>
        <p class="mx-4 mb-4 text-sm"><span class="font-semibold text-mint-text">{{ t('site.preview.verify') }} <i class="fas fa-arrow-up-right-from-square text-xs" aria-hidden="true" /></span></p>
        <figcaption class="border-t border-line px-4 py-2 text-xs text-muted">{{ t('site.preview.example') }}</figcaption>
    </figure>
</template>
