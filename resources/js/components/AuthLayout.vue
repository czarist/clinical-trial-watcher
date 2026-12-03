<script setup lang="ts">
import LanguageSelect from '@/components/LanguageSelect.vue';
import { t } from '@/i18n';

defineProps<{ title: string }>();
</script>

<template>
    <div class="mx-auto grid max-w-[1000px] items-center gap-6 px-4 py-8 min-[761px]:min-h-screen min-[761px]:grid-cols-[minmax(0,1fr)_minmax(0,440px)] min-[761px]:gap-12">
        <section data-aos="fade-right">
            <img class="rounded-[14px]" src="/logo.svg" alt="" width="56" height="56" />
            <p class="mt-4 mb-2 text-2xl font-extrabold">{{ t('app.name') }}</p>
            <p class="max-w-[34ch] text-lg text-muted">{{ t('app.pitch') }}</p>
            <LanguageSelect class="mt-4" />
        </section>
        <section data-aos="fade-up" class="panel">
            <h1>{{ title }}</h1>
            <slot />
        </section>
    </div>
</template>
