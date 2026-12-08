<script setup lang="ts">
import { t, type MessageKey } from '@/i18n';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();

const badges: { icon: string; title: MessageKey; note: MessageKey }[] = [
    { icon: 'fa-lock', title: 'site.footer.badges.secure', note: 'site.footer.badges.secureNote' },
    { icon: 'fa-shield-halved', title: 'site.footer.badges.privacy', note: 'site.footer.badges.privacyNote' },
    { icon: 'fa-credit-card', title: 'site.footer.badges.payment', note: 'site.footer.badges.paymentNote' },
];
const year = new Date().getFullYear();

function backToTop(): void {
    const reduced = globalThis.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
    globalThis.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
}
</script>

<template>
    <!-- The footer stays dark in both themes, like the white logo it carries. -->
    <footer class="mt-12 bg-[#070d1b] text-[#9aabc4]">
        <div class="mx-auto max-w-[1180px] px-4">
            <nav
                class="grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)]"
                :aria-label="t('site.footer.label')"
            >
                <div>
                    <p class="mb-4 flex items-center gap-3 text-lg font-extrabold text-white">
                        <span class="grid h-11 w-11 place-items-center rounded-xl border border-white/15 bg-white/5">
                            <img src="/logo-white.svg" alt="" width="34" height="34" />
                        </span>
                        {{ t('app.name') }}
                    </p>
                    <p class="max-w-[36ch] text-sm leading-relaxed">{{ t('site.footer.tagline') }}</p>
                    <p class="mt-3 max-w-[40ch] text-xs leading-relaxed text-[#7d8fa9]">{{ t('site.footer.notAdvice') }}</p>
                </div>
                <div>
                    <h2 class="mb-4 text-sm font-bold text-white">{{ t('site.footer.product') }}</h2>
                    <ul class="footer-links">
                        <li><RouterLink to="/">{{ t('site.nav.home') }}</RouterLink></li>
                        <li><RouterLink to="/pricing">{{ t('site.nav.pricing') }}</RouterLink></li>
                        <li><RouterLink to="/sources">{{ t('site.nav.sources') }}</RouterLink></li>
                        <li><RouterLink to="/digests/samples">{{ t('site.nav.samples') }}</RouterLink></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-4 text-sm font-bold text-white">{{ t('site.footer.account') }}</h2>
                    <ul v-if="auth.isLoggedIn" class="footer-links">
                        <li><RouterLink to="/search">{{ t('nav.search') }}</RouterLink></li>
                        <li><RouterLink to="/alerts">{{ t('nav.alerts') }}</RouterLink></li>
                        <li><RouterLink to="/digests">{{ t('nav.digests') }}</RouterLink></li>
                        <li><RouterLink to="/account">{{ t('nav.account') }}</RouterLink></li>
                    </ul>
                    <ul v-else class="footer-links">
                        <li><RouterLink to="/register">{{ t('site.nav.createAccount') }}</RouterLink></li>
                        <li><RouterLink to="/login">{{ t('site.nav.signIn') }}</RouterLink></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-4 text-sm font-bold text-white">{{ t('site.footer.legal') }}</h2>
                    <ul class="footer-links">
                        <li><RouterLink to="/terms">{{ t('site.footer.terms') }}</RouterLink></li>
                        <li><RouterLink to="/privacy">{{ t('site.footer.privacy') }}</RouterLink></li>
                        <li><RouterLink to="/cookies">{{ t('site.footer.cookies') }}</RouterLink></li>
                        <li><RouterLink to="/cookies#cookie-choices">{{ t('site.footer.cookieSettings') }}</RouterLink></li>
                    </ul>
                    <ul class="mt-5 grid list-none gap-2.5 p-0">
                        <li v-for="badge in badges" :key="badge.title" class="flex items-center gap-3 rounded-xl border border-white/10 px-3 py-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-[#63e2c3]/12 text-sm text-[#63e2c3]">
                                <i class="fas" :class="badge.icon" aria-hidden="true" />
                            </span>
                            <span class="min-w-0">
                                <strong class="block text-[0.8rem] font-semibold text-white">{{ t(badge.title) }}</strong>
                                <span class="block text-[0.7rem] text-[#7d8fa9]">{{ t(badge.note) }}</span>
                            </span>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 py-6 text-sm">
                <p class="m-0 text-[#7d8fa9]">{{ t('site.footer.copyright', { year, name: t('app.name') }) }}</p>
                <button
                    type="button"
                    class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-transparent px-4 text-[#c9d4e3] transition-colors hover:border-white/30 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#63e2c3]"
                    @click="backToTop"
                >
                    <i class="fas fa-arrow-up" aria-hidden="true" />{{ t('site.footer.backToTop') }}
                </button>
            </div>
            <a
                class="footer-credit"
                href="https://trentin.software"
                target="_blank"
                rel="noopener"
                :aria-label="t('site.footer.credit')"
                :title="t('site.footer.credit')"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" aria-hidden="true">
                    <!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path
                        fill="currentColor"
                        d="M352 124.5l-51.9-13c-6.5-1.6-11.3-7.1-12-13.8s2.8-13.1 8.7-16.1l40.8-20.4-43.3-32.5c-5.5-4.1-7.8-11.3-5.6-17.9S297.1 0 304 0L464 0c30.2 0 58.7 14.2 76.8 38.4l57.6 76.8c6.2 8.3 9.6 18.4 9.6 28.8 0 26.5-21.5 48-48 48l-21.5 0c-17 0-33.3-6.7-45.3-18.7l-13.3-13.3-32 0 0 21.5c0 24.8 12.8 47.9 33.8 61.1l106.6 66.6c32.1 20.1 51.6 55.2 51.6 93.1 0 60.6-49.1 109.8-109.8 109.8L32.3 512c-3.3 0-6.6-.4-9.6-1.4-9.2-2.8-16.7-9.6-20.4-18.6-1.3-3.3-2.2-6.9-2.3-10.7-.2-3.7 .3-7.3 1.3-10.7 2.8-9.2 9.6-16.7 18.6-20.4 3-1.2 6.2-2 9.5-2.2L433.3 412c8.3-.7 14.7-7.7 14.7-16.1 0-4.3-1.7-8.4-4.7-11.4l-44.4-44.4c-30-30-46.9-70.7-46.9-113.1l0-102.5zM512 72.3c0-.1 0-.2 0-.3s0-.2 0-.3l0 .6zm-1.3 7.4L464.3 68.1c-.2 1.3-.3 2.6-.3 3.9 0 13.3 10.7 24 24 24 10.6 0 19.5-6.8 22.7-16.3zM130.9 116.5c16.3-14.5 40.4-16.2 58.5-4.1l130.6 87 0 27.5c0 32.8 8.4 64.8 24 93l-232 0c-6.7 0-12.7-4.2-15-10.4s-.5-13.3 4.6-17.7L171 232.3 18.4 255.8c-7 1.1-13.9-2.6-16.9-9S.1 232.8 5.4 228L130.9 116.5z"
                    />
                </svg>
            </a>
        </div>
    </footer>
</template>

<style scoped>
.footer-links {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 0.85rem;
    font-size: 0.9rem;
}

.footer-links a {
    color: #9aabc4;
    text-decoration: none;
    transition: color 0.15s;
}

.footer-links a:hover,
.footer-links a:focus-visible {
    color: #ffffff;
}

.footer-credit {
    display: flex;
    width: fit-content;
    margin: 0 auto;
    padding: 0.25rem 0.5rem 1.5rem;
    color: #ffffff;
    opacity: 0.4;
    transition: opacity 0.2s;
}

.footer-credit:hover,
.footer-credit:focus-visible {
    opacity: 0.8;
}

.footer-credit svg {
    height: 20px;
    width: auto;
}

.footer-links a:focus-visible,
.footer-credit:focus-visible {
    outline: 2px solid #63e2c3;
    outline-offset: 2px;
    border-radius: 2px;
}
</style>
