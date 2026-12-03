<script setup lang="ts">
import { ref } from 'vue';
import { allows, globalPrivacyControl, saveConsent } from '@/consent';
import { locale, setLocale, t } from '@/i18n';

const preferences = ref(allows('preferences'));
const saved = ref(false);
const gpc = globalPrivacyControl();

async function save(): Promise<void> {
    saveConsent(preferences.value);
    // Remember the language already chosen now that it is allowed.
    if (preferences.value) await setLocale(locale.value);
    saved.value = true;
}
</script>

<template>
    <section id="cookie-choices" class="panel stack scroll-mt-24" aria-labelledby="cookie-choices-title">
        <h2 id="cookie-choices-title">{{ t('site.cookies.preferencesTitle') }}</h2>
        <p v-if="gpc && !preferences" class="notice">{{ t('site.cookies.gpc') }}</p>
        <div class="flex items-start justify-between gap-4 border-b border-line pb-4">
            <div>
                <h3 class="mb-1 text-base">{{ t('site.cookies.essential') }}</h3>
                <p class="m-0 text-sm text-muted">{{ t('site.cookies.essentialText') }}</p>
            </div>
            <span class="shrink-0 text-sm font-semibold text-mint-text">{{ t('site.cookies.alwaysOn') }}</span>
        </div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="mb-1 text-base"><label for="consent-preferences" class="m-0 text-base">{{ t('site.cookies.preferences') }}</label></h3>
                <p class="m-0 text-sm text-muted">{{ t('site.cookies.preferencesText') }}</p>
            </div>
            <input id="consent-preferences" v-model="preferences" type="checkbox" class="mt-1 size-5 shrink-0" @change="saved = false" />
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button class="button" type="button" @click="save">{{ t('site.cookies.save') }}</button>
            <p v-if="saved" class="m-0 text-sm text-mint-text" role="status">{{ t('site.cookies.saved') }}</p>
        </div>
    </section>
</template>
