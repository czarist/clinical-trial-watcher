<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { api, ApiError } from '@/api/client';
import type { Alert, Paginated } from '@/api/types';
import { formatDate, t } from '@/i18n';

const alerts = ref<Paginated<Alert> | null>(null);
const error = ref<string | null>(null);


function describe(alert: Alert): string {
    const c = alert.criteria;
    const parts = [c.q && `“${c.q}”`, c.condition, c.mesh_term, c.keyword, c.sponsor, c.city, c.country].filter(Boolean);
    if (c.status?.length) parts.push(t('alerts.statusFilters', { count: c.status.length }));
    if (c.phase?.length) parts.push(t('alerts.phaseFilters', { count: c.phase.length }));
    if (c.radius_km) parts.push(t('alerts.within', { km: c.radius_km }));
    return parts.join(', ') || t('alerts.allStudies');
}

onMounted(async () => {
    try {
        alerts.value = await api.get<Paginated<Alert>>('/alerts');
    } catch (exception) {
        error.value = exception instanceof ApiError ? exception.message : t('alerts.loadFailed');
    }
});
</script>

<template>
    <div class="page">
        <div class="flex items-baseline justify-between gap-4">
            <h1 data-aos="fade-up">{{ t('alerts.title') }}</h1>
            <RouterLink class="button" to="/alerts/new">{{ t('alerts.new') }}</RouterLink>
        </div>
        <p class="muted">{{ t('alerts.intro') }}</p>

        <p v-if="error" class="notice error" role="alert">{{ error }}</p>
        <template v-else-if="alerts">
            <p class="muted">
                {{ t('alerts.usage', { used: alerts.meta.total, limit: alerts.meta.alerts_limit ?? 0 }) }}
                <template v-if="!alerts.meta.ai_digests_available">{{ t('alerts.aiUpsell') }} <RouterLink to="/digests/samples">{{ t('alerts.seeSamples') }}</RouterLink>.</template>
            </p>
            <p v-if="alerts.data.length === 0" class="notice">{{ t('alerts.empty') }}</p>
            <ul class="m-0 mt-6 list-none border-t-2 border-ink p-0">
                <li data-aos="fade-up" v-for="alert in alerts.data" :key="alert.id" class="grid gap-2 border-b border-line py-4 md:grid-cols-[minmax(0,1fr)_300px] md:gap-6" :class="{ 'text-muted': !alert.is_active }">
                    <div>
                        <h2 class="mb-1 text-lg font-semibold"><RouterLink :to="`/alerts/${alert.id}`">{{ alert.name }}</RouterLink></h2>
                        <p>{{ describe(alert) }}</p>
                    </div>
                    <dl class="m-0 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                        <dt class="text-muted">{{ t('alerts.email') }}</dt><dd class="m-0">{{ alert.is_active ? t(`alerts.frequency.${alert.frequency}`) : t('alerts.paused') }}</dd>
                        <dt class="text-muted">{{ t('alerts.waiting') }}</dt><dd class="m-0">{{ alert.pending_matches_count ?? 0 }}</dd>
                        <dt class="text-muted">{{ t('alerts.lastEmail') }}</dt><dd class="m-0">{{ formatDate(alert.last_notified_at) }}</dd>
                        <dt class="text-muted">{{ t('alerts.aiDigest') }}</dt><dd class="m-0">{{ alert.ai_digest.enabled ? t(`alerts.${alert.ai_digest.frequency}`) : t('alerts.off') }}</dd>
                    </dl>
                </li>
            </ul>
        </template>
    </div>
</template>
