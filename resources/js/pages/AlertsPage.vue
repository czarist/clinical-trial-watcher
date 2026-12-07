<script setup lang="ts">
import { onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { api, ApiError } from '@/api/client';
import type { Alert, Digest, Paginated } from '@/api/types';
import { formatDate, t } from '@/i18n';

const alerts = ref<Paginated<Alert> | null>(null);
const error = ref<string | null>(null);

/** Polling for an AI digest the user asked for: every 3 s, for at most 2 minutes. */
const POLL_MS = 3000;
const MAX_POLLS = 40;

type DigestRequest =
    | { state: 'requesting' }
    | { state: 'pending' | 'slow' | 'empty'; digest: Digest }
    | { state: 'ready'; digest: Digest }
    | { state: 'failed'; message: string };

const requests = reactive<Record<number, DigestRequest>>({});
const timers = new Set<ReturnType<typeof setTimeout>>();

function canRequestDigest(alert: Alert): boolean {
    return Boolean(alerts.value?.meta.ai_digests_available && alert.is_active && alert.ai_digest.enabled);
}

function settle(alertId: number, digest: Digest, polls = 0): void {
    if (digest.status === 'generated') {
        requests[alertId] = { state: 'ready', digest };
    } else if (digest.status === 'pending') {
        requests[alertId] = { state: polls >= MAX_POLLS ? 'slow' : 'pending', digest };
        if (polls < MAX_POLLS) {
            const timer = setTimeout(async () => {
                timers.delete(timer);
                try {
                    const { data } = await api.get<{ data: Digest }>(`/digests/${digest.id}`);
                    settle(alertId, data, polls + 1);
                } catch {
                    requests[alertId] = { state: 'slow', digest };
                }
            }, POLL_MS);
            timers.add(timer);
        }
    } else {
        requests[alertId] = { state: 'empty', digest };
    }
}

async function requestDigest(alert: Alert): Promise<void> {
    requests[alert.id] = { state: 'requesting' };
    try {
        const { data } = await api.post<{ data: Digest }>(`/alerts/${alert.id}/digests`);
        settle(alert.id, data);
    } catch (exception) {
        requests[alert.id] = { state: 'failed', message: exception instanceof ApiError ? exception.message : t('alerts.digestFailed') };
    }
}

// The status line under the button: a message, or the link to the finished digest.
function digestMessage(alert: Alert): string {
    const request = requests[alert.id];
    const period = t(`alerts.digestPeriod.${alert.ai_digest.frequency}`);
    switch (request?.state) {
        case 'pending': return t('alerts.digestPending', { period });
        case 'slow': return t('alerts.digestSlow');
        case 'empty': return t('alerts.digestEmpty', { period });
        case 'failed': return request.message;
        default: return '';
    }
}

function readyDigest(alert: Alert): Digest | null {
    const request = requests[alert.id];
    return request?.state === 'ready' ? request.digest : null;
}

onBeforeUnmount(() => {
    timers.forEach((timer) => clearTimeout(timer));
    timers.clear();
});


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
                    <div v-if="canRequestDigest(alert)" class="md:col-span-2" data-test="digest-request">
                        <button
                            type="button"
                            class="button"
                            :disabled="requests[alert.id]?.state === 'requesting' || requests[alert.id]?.state === 'pending'"
                            @click="requestDigest(alert)"
                        >
                            {{ requests[alert.id]?.state === 'requesting' ? t('alerts.requestingDigest') : t('alerts.requestDigest') }}
                        </button>
                        <p v-if="requests[alert.id]" class="mt-2 text-sm" role="status" aria-live="polite">
                            <RouterLink v-if="readyDigest(alert)" :to="`/digests/${readyDigest(alert)?.id}`">{{ t('alerts.openDigest') }}</RouterLink>
                            <span v-else :class="{ 'text-danger': requests[alert.id]?.state === 'failed' }">{{ digestMessage(alert) }}</span>
                        </p>
                    </div>
                </li>
            </ul>
        </template>
    </div>
</template>
