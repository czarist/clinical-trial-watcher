<script setup lang="ts">
import { needsDecision, saveConsent } from '@/consent';
import { locale, setLocale, t } from '@/i18n';

async function choose(preferences: boolean): Promise<void> {
    saveConsent(preferences);
    // Remember the language already chosen now that it is allowed.
    if (preferences) await setLocale(locale.value);
}
</script>

<template>
    <section
        v-if="needsDecision"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface shadow-[0_-4px_16px_rgb(11_20_39/0.12)]"
        :aria-label="t('site.cookies.bannerLabel')"
    >
        <div class="mx-auto flex max-w-[1180px] flex-col gap-3 px-4 py-4 md:flex-row md:items-center md:justify-between">
            <p class="m-0 max-w-[80ch] text-sm">
                {{ t('site.cookies.bannerText') }}
                <RouterLink to="/cookies">{{ t('site.footer.cookies') }}</RouterLink>
            </p>
            <div class="flex shrink-0 flex-wrap gap-2">
                <!-- Refusing is as easy and as visible as accepting. -->
                <RouterLink class="button secondary" to="/cookies#cookie-choices">{{ t('site.cookies.customize') }}</RouterLink>
                <button class="button" type="button" @click="choose(false)">{{ t('site.cookies.essentialOnly') }}</button>
                <button class="button" type="button" @click="choose(true)">{{ t('site.cookies.acceptAll') }}</button>
            </div>
        </div>
    </section>
</template>
