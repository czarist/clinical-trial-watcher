<script setup lang="ts">
import { onMounted, ref } from 'vue';
import type { PublicRegistry } from '@/api/types';
import SiteIllustration from '@/components/SiteIllustration.vue';
import { loadRegistries } from '@/registries';
import { registryPlace } from '@/registry';
import { t } from '@/i18n';

const registries = ref<PublicRegistry[]>([]);
const loading = ref(true);
const failed = ref(false);

onMounted(async () => {
    try {
        registries.value = await loadRegistries();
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
            <li v-for="(registry, index) in registries" :key="registry.key" class="panel flex flex-col" data-aos="fade-up" :data-aos-delay="(index % 2) * 100">
                <div class="mb-4 flex items-center gap-3">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-control border border-line bg-surface-raised" aria-hidden="true">
                        <img v-if="registryPlace(registry.key).flag" :src="registryPlace(registry.key).flag!" alt="" width="32" height="24" class="h-6 w-8 rounded-[3px] object-cover shadow-[0_0_0_1px_rgb(11_20_39/0.15)]" />
                        <i v-else class="fas fa-earth-americas text-xl text-mint-text" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="m-0 text-xl">{{ registry.name }}</h2>
                        <p class="m-0 text-sm text-muted"><i class="fas fa-location-dot mr-1.5 text-xs" aria-hidden="true" />{{ registryPlace(registry.key).label }}</p>
                    </div>
                </div>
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
                <p v-if="!registry.commercial_use" class="mt-auto mb-0 flex items-start gap-2 pt-3 text-sm text-amber"><i class="fas fa-circle-info mt-0.5" aria-hidden="true" />{{ t('site.sources.nonCommercial') }}</p>
            </li>
        </ul>
    </div>
</template>
