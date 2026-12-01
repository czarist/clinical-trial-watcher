<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import DigestReport from '@/components/DigestReport.vue';
import { api, ApiError } from '@/api/client';
import LanguageSelect from '@/components/LanguageSelect.vue';
import type { DigestSample } from '@/api/types';
import { LOCALES, t } from '@/i18n';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const samples = ref<DigestSample[]>([]);
const selected = ref(0);
const current = computed(() => samples.value[selected.value]);
const loading = ref(true);
const error = ref<string | null>(null);

onMounted(async () => {
    try {
        samples.value = (await api.get<{ data: DigestSample[] }>('/digests/samples')).data;
    } catch (exception) {
        error.value = exception instanceof ApiError ? exception.message : t('digests.samples.loadFailed');
    } finally {
        loading.value = false;
    }
});

const languageName = (code: string): string => LOCALES.find((item) => item.code === code)?.name ?? code;
</script>

<template>
    <div class="page">
        <LanguageSelect v-if="!auth.isLoggedIn" />
        <h1>{{ t('digests.samples.title') }}</h1>
        <p class="max-w-[70ch]">{{ t('digests.samples.lede') }} {{ t('digests.samples.languageNote') }}</p>
        <p>
            <RouterLink v-if="auth.isLoggedIn" class="button" to="/account">{{ t('common.seePlans') }}</RouterLink>
            <RouterLink v-else class="button" to="/register">{{ t('digests.samples.createAccount') }}</RouterLink>
        </p>

        <p v-if="loading" class="muted" role="status"><i class="fas fa-circle-notch fa-spin mr-2 text-mint-text" aria-hidden="true" />{{ t('digests.samples.loading') }}</p>
        <p v-else-if="error" class="notice error" role="alert">{{ error }}</p>
        <template v-else>
            <div class="mt-6 mb-4 flex flex-wrap gap-2" role="tablist" :aria-label="t('digests.samples.tabs')">
                <button
                    v-for="(sample, index) in samples"
                    :key="sample.id"
                    type="button"
                    role="tab"
                    class="cursor-pointer rounded-control border border-line bg-surface px-3 py-2 text-text aria-selected:border-ink aria-selected:bg-ink aria-selected:text-white"
                    :aria-selected="selected === index"
                    @click="selected = index"
                >
                    {{ sample.plan }} · {{ languageName(sample.language) }}
                </button>
            </div>
            <DigestReport v-if="current" :content="current" :sample-label="current.sample_label" />
        </template>
    </div>
</template>
