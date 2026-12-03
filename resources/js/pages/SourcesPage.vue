<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { api } from '@/api/client';
import type { PublicRegistry } from '@/api/types';
import SiteIllustration from '@/components/SiteIllustration.vue';
import { t } from '@/i18n';

const registries = ref<PublicRegistry[]>([]);
const loading = ref(true);
const failed = ref(false);

onMounted(async () => {
    try {
        registries.value = (await api.get<{ data: PublicRegistry[] }>('/registries')).data;
    } catch {
        failed.value = true;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div class="page">
        <div class="grid items-center gap-6 md:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <div>
                <h1 data-aos="fade-up">{{ t('site.sources.title') }}</h1>
                <p class="text-lg text-muted" data-aos="fade-up" data-aos-delay="80">{{ t('site.sources.lede') }}</p>
            </div>
            <div class="mx-auto w-full max-w-[220px]" data-aos="zoom-in"><SiteIllustration name="search" /></div>
        </div>
        <p class="notice warning" data-aos="fade-up"><i class="fas fa-triangle-exclamation mr-2" aria-hidden="true" />{{ t('site.sources.notAdvice') }}</p>

        <p v-if="loading" class="muted" role="status"><i class="fas fa-circle-notch fa-spin mr-2 text-mint-text" aria-hidden="true" />{{ t('site.sources.loading') }}</p>
        <p v-else-if="failed" class="notice error" role="alert">{{ t('site.sources.loadFailed') }}</p>
        <ul v-else class="mt-6 grid list-none gap-4 p-0 md:grid-cols-2">
            <li v-for="(registry, index) in registries" :key="registry.key" class="panel" data-aos="fade-up" :data-aos-delay="(index % 2) * 100">
                <h2 class="text-xl"><i class="fas fa-building-columns mr-2 text-mint-text" aria-hidden="true" />{{ registry.name }}</h2>
                <!-- Licence and attribution are the registry's own words, as recorded in the legal review; they are not translated. -->
                <dl class="m-0 space-y-2 text-sm">
                    <div>
                        <dt class="font-semibold">{{ t('site.sources.licence') }}</dt>
                        <dd class="m-0 text-muted" lang="en">{{ registry.licence }}</dd>
                    </div>
                    <div v-if="registry.attribution">
                        <dt class="font-semibold">{{ t('site.sources.attribution') }}</dt>
                        <dd class="m-0 text-muted" lang="en">{{ registry.attribution }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">{{ t('site.sources.terms') }}</dt>
                        <dd class="m-0 break-all"><a :href="registry.terms_url" rel="noopener noreferrer" target="_blank">{{ registry.terms_url }}</a></dd>
                    </div>
                </dl>
                <p v-if="!registry.commercial_use" class="mt-3 mb-0 text-sm text-amber">{{ t('site.sources.nonCommercial') }}</p>
            </li>
        </ul>
    </div>
</template>
