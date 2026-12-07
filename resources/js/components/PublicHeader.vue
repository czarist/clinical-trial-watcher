<script setup lang="ts">
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import LanguageSelect from '@/components/LanguageSelect.vue';
import ThemeSelect from '@/components/ThemeSelect.vue';
import { t } from '@/i18n';

const route = useRoute();
const menuOpen = ref(false);

// A link opens a new page; the small-screen menu should not stay over it.
watch(
    () => route.fullPath,
    () => (menuOpen.value = false),
);

const link =
    'block rounded-control px-3 py-2 whitespace-nowrap text-[#c9d4e6] no-underline transition-colors hover:bg-white/5 hover:text-white lg:rounded-none lg:border-b-2 lg:border-transparent lg:px-0 lg:py-1 lg:hover:bg-transparent [&.router-link-exact-active]:text-white lg:[&.router-link-exact-active]:border-mint';
</script>

<template>
    <header class="sticky top-0 z-30 bg-ink text-white shadow-[0_1px_0_rgb(255_255_255/0.06)]">
        <nav class="mx-auto flex max-w-[1180px] flex-wrap items-center gap-x-8 gap-y-2 px-4 py-3" :aria-label="t('site.nav.label')">
            <!-- The logo alone takes the visitor home; its name is read by assistive technology. -->
            <RouterLink to="/" class="flex shrink-0 items-center rounded-lg no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mint" :aria-label="t('app.name')" :title="t('app.name')">
                <img src="/logo.svg" alt="" width="40" height="40" class="size-10 rounded-lg transition-transform hover:scale-105" />
            </RouterLink>

            <button
                type="button"
                class="ml-auto inline-flex size-11 items-center justify-center rounded-control border border-[#33456a] text-[#c9d4e6] hover:text-white lg:hidden"
                :aria-expanded="menuOpen"
                aria-controls="public-menu"
                @click="menuOpen = !menuOpen"
            >
                <span class="visually-hidden">{{ t('nav.menu') }}</span>
                <i class="fas text-lg" :class="menuOpen ? 'fa-xmark' : 'fa-bars'" aria-hidden="true" />
            </button>

            <div
                id="public-menu"
                class="w-full flex-col gap-4 border-t border-white/10 pt-3 pb-2 lg:flex lg:w-auto lg:flex-1 lg:flex-row lg:items-center lg:border-0 lg:p-0"
                :class="menuOpen ? 'flex' : 'hidden'"
            >
                <ul class="m-0 flex list-none flex-col gap-1 p-0 lg:flex-1 lg:flex-row lg:gap-6">
                    <li><RouterLink to="/" :class="link">{{ t('site.nav.home') }}</RouterLink></li>
                    <li><RouterLink to="/pricing" :class="link">{{ t('site.nav.pricing') }}</RouterLink></li>
                    <li><RouterLink to="/sources" :class="link">{{ t('site.nav.sources') }}</RouterLink></li>
                    <li><RouterLink to="/digests/samples" :class="link">{{ t('site.nav.samples') }}</RouterLink></li>
                </ul>
                <div class="flex flex-wrap items-center gap-3 px-3 lg:px-0">
                    <ThemeSelect />
                    <LanguageSelect dark />
                    <RouterLink to="/login" class="rounded-control px-3 py-1.5 whitespace-nowrap text-[#c9d4e6] no-underline hover:text-white">{{ t('site.nav.signIn') }}</RouterLink>
                    <RouterLink to="/register" class="rounded-control bg-mint px-3 py-1.5 font-semibold whitespace-nowrap text-ink no-underline hover:bg-[#8beed6]">{{ t('site.nav.createAccount') }}</RouterLink>
                </div>
            </div>
        </nav>
    </header>
</template>
