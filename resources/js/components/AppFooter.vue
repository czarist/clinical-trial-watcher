<script setup lang="ts">
import { t } from '@/i18n';

const year = new Date().getFullYear();
</script>

<template>
    <footer class="mt-12 border-t border-line bg-surface">
        <nav class="mx-auto grid max-w-[1180px] gap-8 px-4 py-10 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)]" :aria-label="t('site.footer.label')">
            <div>
                <p class="mb-2 flex items-center gap-2 font-extrabold">
                    <img src="/logo.svg" alt="" width="24" height="24" class="rounded-md" />
                    {{ t('app.name') }}
                </p>
                <p class="max-w-[48ch] text-sm text-muted">{{ t('site.footer.notAdvice') }}</p>
                <p class="text-sm text-muted">{{ t('site.footer.copyright', { year, name: t('app.name') }) }}</p>
            </div>
            <div>
                <h2 class="mb-2 text-sm font-semibold text-muted uppercase">{{ t('site.footer.product') }}</h2>
                <ul class="m-0 list-none space-y-1 p-0 text-sm">
                    <li><RouterLink to="/pricing">{{ t('site.nav.pricing') }}</RouterLink></li>
                    <li><RouterLink to="/sources">{{ t('site.nav.sources') }}</RouterLink></li>
                    <li><RouterLink to="/digests/samples">{{ t('site.nav.samples') }}</RouterLink></li>
                </ul>
            </div>
            <div>
                <h2 class="mb-2 text-sm font-semibold text-muted uppercase">{{ t('site.footer.legal') }}</h2>
                <ul class="m-0 list-none space-y-1 p-0 text-sm">
                    <li><RouterLink to="/terms">{{ t('site.footer.terms') }}</RouterLink></li>
                    <li><RouterLink to="/privacy">{{ t('site.footer.privacy') }}</RouterLink></li>
                    <li><RouterLink to="/cookies">{{ t('site.footer.cookies') }}</RouterLink></li>
                    <li><RouterLink to="/cookies#cookie-choices">{{ t('site.footer.cookieSettings') }}</RouterLink></li>
                </ul>
            </div>
        </nav>
    </footer>
</template>
