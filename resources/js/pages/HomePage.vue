<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import type { PublicRegistry } from '@/api/types';
import AlertsIllustration from '@/components/AlertsIllustration.vue';
import PreviewAlertEmail from '@/components/PreviewAlertEmail.vue';
import PreviewSearch from '@/components/PreviewSearch.vue';
import RegistryBadge from '@/components/RegistryBadge.vue';
import SiteIllustration from '@/components/SiteIllustration.vue';
import { t, type MessageKey } from '@/i18n';
import { startParallax } from '@/motion';
import { loadRegistries } from '@/registries';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const registries = ref<PublicRegistry[]>([]);
const hero = ref<HTMLElement | null>(null);
let stopParallax = (): void => undefined;

onMounted(async () => {
    if (hero.value) stopParallax = startParallax(hero.value);
    try {
        registries.value = await loadRegistries();
    } catch {
        // The page reads well without the list; the sources page reports the error.
    }
});
onBeforeUnmount(() => stopParallax());

const steps: { icon: string; art: 'search' | 'alert' | 'changes'; title: MessageKey; text: MessageKey }[] = [
    { icon: 'fa-magnifying-glass', art: 'search', title: 'site.home.steps.search.title', text: 'site.home.steps.search.text' },
    { icon: 'fa-bell', art: 'alert', title: 'site.home.steps.save.title', text: 'site.home.steps.save.text' },
    { icon: 'fa-envelope-open-text', art: 'changes', title: 'site.home.steps.know.title', text: 'site.home.steps.know.text' },
];

const features: { icon: string; title: MessageKey; text: MessageKey }[] = [
    { icon: 'fa-clock-rotate-left', title: 'site.home.features.history.title', text: 'site.home.features.history.text' },
    { icon: 'fa-wand-magic-sparkles', title: 'site.home.features.digests.title', text: 'site.home.features.digests.text' },
    { icon: 'fa-users', title: 'site.home.features.teams.title', text: 'site.home.features.teams.text' },
];

/** Screenshots captured by scripts/capture-screenshots.mjs from a QA server with synthetic data. */
const screens: { src: string; caption: MessageKey }[] = [
    { src: '/images/screenshots/search.jpg', caption: 'site.home.screens.search' },
    { src: '/images/screenshots/study.jpg', caption: 'site.home.screens.study' },
    { src: '/images/screenshots/digest.jpg', caption: 'site.home.screens.digest' },
];
</script>

<template>
    <div class="overflow-x-clip">
        <section ref="hero" class="relative isolate overflow-hidden bg-ink text-white">
            <!-- Decorative AI-generated background; the text stays readable over its empty left half. -->
            <img src="/images/hero-network.webp" alt="" width="1280" height="720" class="absolute inset-x-0 -top-[15%] -z-10 h-[115%] w-full object-cover object-right opacity-60 will-change-transform md:opacity-100" data-parallax="0.35" fetchpriority="high" />
            <div class="absolute inset-0 -z-10 bg-linear-to-r from-ink via-ink/85 to-ink/10" aria-hidden="true" />
            <!-- The picture fades out before the edge, which ends in a soft mint line and glow. -->
            <div class="absolute inset-x-0 bottom-0 -z-10 h-32 bg-linear-to-t from-ink to-transparent" aria-hidden="true" />
            <div class="absolute inset-x-0 bottom-0 h-px bg-linear-to-r from-transparent via-mint/70 to-transparent" aria-hidden="true" />
            <div class="pointer-events-none absolute inset-x-0 -bottom-6 mx-auto h-12 max-w-3xl rounded-full bg-mint/15 blur-2xl" aria-hidden="true" />
            <div class="mx-auto max-w-[1180px] px-4 py-16 md:py-28" data-parallax="-0.08">
                <p class="mb-3 text-sm font-semibold tracking-wide text-mint uppercase" data-aos="fade-up">{{ t('site.home.eyebrow') }}</p>
                <h1 class="max-w-[20ch] text-4xl leading-tight md:text-5xl" data-aos="fade-up" data-aos-delay="80">{{ t('site.home.title') }}</h1>
                <p class="mt-4 max-w-[62ch] text-lg text-[#c9d4e6]" data-aos="fade-up" data-aos-delay="160">{{ t('site.home.lede') }}</p>
                <div class="mt-8 flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="240">
                    <RouterLink :to="auth.isLoggedIn ? '/search' : '/register'" class="rounded-control bg-mint px-5 py-3 font-semibold text-ink no-underline hover:bg-[#8beed6]">
                        <i class="fas mr-2" :class="auth.isLoggedIn ? 'fa-arrow-right' : 'fa-user-plus'" aria-hidden="true" />{{ auth.isLoggedIn ? t('site.nav.openApp') : t('site.home.primary') }}
                    </RouterLink>
                    <RouterLink to="/digests/samples" class="rounded-control border border-[#33456a] bg-ink/40 px-5 py-3 font-semibold text-white no-underline hover:border-[#4a5f8a]">
                        <i class="fas fa-wand-magic-sparkles mr-2" aria-hidden="true" />{{ t('site.home.secondary') }}
                    </RouterLink>
                </div>
                <p v-if="!auth.isLoggedIn" class="mt-4 text-sm text-[#9aabc4]" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-circle-check mr-1.5 text-mint" aria-hidden="true" />{{ t('site.home.freeNote') }}
                </p>
            </div>
        </section>

        <div class="page">
            <section aria-labelledby="how-title">
                <h2 id="how-title" data-aos="fade-up">{{ t('site.home.howTitle') }}</h2>
                <ol class="mt-6 grid list-none gap-4 p-0 md:grid-cols-3">
                    <li v-for="(step, index) in steps" :key="step.title" class="panel" data-aos="fade-up" :data-aos-delay="index * 120">
                        <div class="mx-auto mb-4 max-w-[180px]"><SiteIllustration :name="step.art" /></div>
                        <p class="mb-2 flex items-center gap-3 font-extrabold">
                            <span class="inline-flex size-9 items-center justify-center rounded-full bg-mint-wash text-mint-text" aria-hidden="true"><i class="fas" :class="step.icon" /></span>
                            <span>{{ index + 1 }}. {{ t(step.title) }}</span>
                        </p>
                        <p class="m-0 text-muted">{{ t(step.text) }}</p>
                    </li>
                </ol>
            </section>

            <section class="mt-16" aria-labelledby="preview-title">
                <h2 id="preview-title" data-aos="fade-up">{{ t('site.home.previewTitle') }}</h2>
                <p class="text-muted" data-aos="fade-up">{{ t('site.home.previewText') }}</p>
                <div class="mt-6 grid items-start gap-6 md:grid-cols-2">
                    <div data-aos="fade-right"><PreviewSearch /></div>
                    <div data-aos="fade-left" data-aos-delay="120"><PreviewAlertEmail /></div>
                </div>
            </section>

            <section class="mt-16 grid items-center gap-8 md:grid-cols-2" aria-labelledby="alerts-title">
                <div data-aos="fade-up">
                    <h2 id="alerts-title"><i class="fas fa-bell mr-2 text-mint-text" aria-hidden="true" />{{ t('site.home.alertsTitle') }}</h2>
                    <p class="text-lg text-muted">{{ t('site.home.alertsText') }}</p>
                </div>
                <AlertsIllustration data-aos="zoom-in" />
            </section>

            <section class="mt-16" aria-labelledby="features-title">
                <h2 id="features-title" data-aos="fade-up">{{ t('site.home.featuresTitle') }}</h2>
                <ul class="mt-6 grid list-none gap-4 p-0 md:grid-cols-2">
                    <li class="panel" data-aos="fade-up">
                        <h3><i class="fas fa-database mr-2 text-mint-text" aria-hidden="true" />{{ t('site.home.features.registries.title') }}</h3>
                        <p class="m-0 text-muted">{{ t('site.home.features.registries.text', { count: Math.max(registries.length, 1) }) }}</p>
                    </li>
                    <li v-for="(feature, index) in features" :key="feature.title" class="panel" data-aos="fade-up" :data-aos-delay="(index + 1) * 80">
                        <h3><i class="fas mr-2 text-mint-text" :class="feature.icon" aria-hidden="true" />{{ t(feature.title) }}</h3>
                        <p class="m-0 text-muted">{{ t(feature.text) }}</p>
                    </li>
                </ul>
            </section>

            <section class="mt-16" aria-labelledby="screens-title">
                <h2 id="screens-title" data-aos="fade-up">{{ t('site.home.screensTitle') }}</h2>
                <p class="text-muted" data-aos="fade-up">{{ t('site.home.screensNote') }}</p>
                <ul class="mt-6 grid list-none gap-6 p-0 md:grid-cols-3">
                    <li v-for="(screen, index) in screens" :key="screen.src" data-aos="fade-up" :data-aos-delay="index * 120">
                        <figure class="m-0 overflow-hidden rounded-panel border border-line bg-surface shadow-[0_12px_30px_rgb(11_20_39/0.10)]">
                            <img :src="screen.src" :alt="t(screen.caption)" width="1280" height="800" loading="lazy" class="block h-auto w-full" />
                            <figcaption class="border-t border-line px-4 py-3 text-sm">{{ t(screen.caption) }}</figcaption>
                        </figure>
                    </li>
                </ul>
            </section>

            <section class="mt-16" aria-labelledby="sources-title">
                <h2 id="sources-title" data-aos="fade-up"><i class="fas fa-building-columns mr-2 text-mint-text" aria-hidden="true" />{{ t('site.home.sourcesTitle') }}</h2>
                <p data-aos="fade-up">{{ t('site.home.sourcesText') }}</p>
                <ul v-if="registries.length" class="my-4 flex list-none flex-wrap gap-2 p-0">
                    <li v-for="(registry, index) in registries" :key="registry.key" class="rounded-full border border-line bg-surface px-3 py-1.5 text-sm shadow-[0_1px_2px_rgb(11_20_39/0.05)]" data-aos="zoom-in" :data-aos-delay="Math.min(index * 40, 400)">
                        <RegistryBadge :source="registry.key" :name="registry.name" />
                    </li>
                </ul>
                <RouterLink to="/sources">{{ t('site.home.sourcesLink') }} <i class="fas fa-arrow-right text-xs" aria-hidden="true" /></RouterLink>
            </section>

            <section class="notice warning mt-16" aria-labelledby="advice-title" data-aos="fade-up">
                <h2 id="advice-title" class="text-lg"><i class="fas fa-triangle-exclamation mr-2" aria-hidden="true" />{{ t('site.home.disclaimerTitle') }}</h2>
                <p class="m-0">{{ t('site.home.disclaimer') }}</p>
            </section>

            <section v-if="!auth.isLoggedIn" class="mt-16 overflow-hidden rounded-panel border border-line bg-ink px-6 py-12 text-center text-white" aria-labelledby="cta-title" data-aos="zoom-in">
                <h2 id="cta-title">{{ t('site.home.ctaTitle') }}</h2>
                <p class="mx-auto text-[#c9d4e6]">{{ t('site.home.ctaText') }}</p>
                <RouterLink to="/register" class="mt-2 inline-block rounded-control bg-mint px-5 py-3 font-semibold text-ink no-underline hover:bg-[#8beed6]">
                    <i class="fas fa-user-plus mr-2" aria-hidden="true" />{{ t('site.home.primary') }}
                </RouterLink>
            </section>
        </div>
    </div>
</template>
