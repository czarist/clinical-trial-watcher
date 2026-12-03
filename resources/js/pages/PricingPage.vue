<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { api } from '@/api/client';
import type { Plan } from '@/api/types';
import { t, type MessageKey } from '@/i18n';
import { planFeatures, planPrice } from '@/plans';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const plans = ref<Plan[]>([]);
const loading = ref(true);
const failed = ref(false);

onMounted(async () => {
    try {
        // Legacy plans stay with their subscribers and are not offered here.
        plans.value = (await api.get<{ data: Plan[] }>('/plans')).data.filter((plan) => !plan.is_legacy);
    } catch {
        failed.value = true;
    } finally {
        loading.value = false;
    }
});

/** An icon for each current plan; other plans get a generic one. */
const planIcons: Record<string, string> = { Free: 'fa-magnifying-glass', 'Pro AI': 'fa-wand-magic-sparkles', 'Team AI': 'fa-users' };

const faq: { question: MessageKey; answer: MessageKey }[] = [
    { question: 'site.pricing.faq.free.question', answer: 'site.pricing.faq.free.answer' },
    { question: 'site.pricing.faq.cancel.question', answer: 'site.pricing.faq.cancel.answer' },
    { question: 'site.pricing.faq.advice.question', answer: 'site.pricing.faq.advice.answer' },
];
</script>

<template>
    <div class="page">
        <h1 data-aos="fade-up">{{ t('site.pricing.title') }}</h1>
        <p class="text-lg text-muted" data-aos="fade-up" data-aos-delay="80">{{ t('site.pricing.lede') }}</p>

        <p v-if="loading" class="muted" role="status"><i class="fas fa-circle-notch fa-spin mr-2 text-mint-text" aria-hidden="true" />{{ t('site.pricing.loading') }}</p>
        <p v-else-if="failed" class="notice error" role="alert">{{ t('site.pricing.loadFailed') }}</p>
        <ul v-else class="my-8 grid list-none grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-4 p-0">
            <li
                v-for="(plan, index) in plans"
                :key="plan.id"
                class="panel flex flex-col motion-safe:transition-transform motion-safe:duration-200 motion-safe:hover:-translate-y-1"
                :class="plan.ai_digests && !plan.team_workspace ? 'border-2 border-mint-text' : undefined"
                data-aos="fade-up"
                :data-aos-delay="index * 120"
            >
                <span class="mb-3 inline-flex size-11 items-center justify-center rounded-full bg-mint-wash text-lg text-mint-text" aria-hidden="true"><i class="fas" :class="planIcons[plan.name] ?? 'fa-star'" /></span>
                <h2 class="text-xl">{{ plan.name }}</h2>
                <p class="text-2xl font-extrabold tabular-nums">
                    {{ planPrice(plan) }} <span v-if="!plan.is_free" class="text-sm font-normal text-muted">{{ plan.currency }}</span>
                </p>
                <ul class="mb-6 flex-1 pl-4">
                    <li v-for="feature in planFeatures[plan.name] ?? []" :key="feature" class="list-none"><i class="fas fa-check mr-2 -ml-4 text-mint-text" aria-hidden="true" />{{ t(feature) }}</li>
                </ul>
                <RouterLink :to="auth.isLoggedIn ? '/account' : '/register'" class="button" :class="plan.is_free ? undefined : 'secondary'">
                    {{ auth.isLoggedIn ? t('common.seePlans') : t('site.pricing.start', { plan: plan.name }) }}
                </RouterLink>
            </li>
        </ul>
        <p class="muted">{{ t('site.pricing.note') }} <RouterLink to="/digests/samples">{{ t('site.pricing.samples') }}</RouterLink>.</p>

        <section class="mt-12" aria-labelledby="faq-title">
            <h2 id="faq-title" data-aos="fade-up"><i class="fas fa-circle-question mr-2 text-mint-text" aria-hidden="true" />{{ t('site.pricing.faqTitle') }}</h2>
            <dl class="m-0 grid gap-4 md:grid-cols-3">
                <div v-for="(item, index) in faq" :key="item.question" class="panel" data-aos="fade-up" :data-aos-delay="index * 100">
                    <dt class="mb-2 font-semibold">{{ t(item.question) }}</dt>
                    <dd class="m-0 text-muted">{{ t(item.answer) }}</dd>
                </div>
            </dl>
        </section>
    </div>
</template>
