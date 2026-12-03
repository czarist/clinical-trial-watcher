<script setup lang="ts">
/**
 * Small decorative drawings for the public website, in the brand palette. They use the theme
 * tokens, so they follow light and dark mode, and carry no text to translate.
 */
defineProps<{ name: 'search' | 'alert' | 'changes' }>();
</script>

<template>
    <svg viewBox="0 0 160 120" class="h-auto w-full" aria-hidden="true" focusable="false">
        <template v-if="name === 'search'">
            <rect x="14" y="16" width="108" height="88" rx="10" class="fill-surface stroke-line" stroke-width="2" />
            <rect x="26" y="30" width="56" height="7" rx="3.5" class="fill-ink-soft opacity-70" />
            <rect x="26" y="44" width="40" height="5" rx="2.5" class="fill-line" />
            <rect x="26" y="60" width="62" height="7" rx="3.5" class="fill-ink-soft opacity-70" />
            <rect x="26" y="74" width="34" height="5" rx="2.5" class="fill-line" />
            <rect x="92" y="29" width="20" height="9" rx="4.5" class="fill-mint" />
            <rect x="92" y="59" width="20" height="9" rx="4.5" class="fill-mint-wash" />
            <circle cx="112" cy="78" r="22" class="fill-mint-wash stroke-mint-text" stroke-width="5" />
            <path d="M128 94 L146 112" class="stroke-mint-text" stroke-width="8" stroke-linecap="round" />
        </template>
        <template v-else-if="name === 'alert'">
            <circle cx="80" cy="60" r="44" class="fill-mint-wash" />
            <path d="M80 28c-15 0-25 11-25 26v18l-8 10h66l-8-10V54c0-15-10-26-25-26z" class="fill-mint stroke-ink-soft" stroke-width="3" stroke-linejoin="round" />
            <circle cx="80" cy="90" r="7" class="fill-ink-soft" />
            <path d="M118 34c6 6 9 13 9 22M42 34c-6 6-9 13-9 22" class="stroke-mint-text" stroke-width="4" stroke-linecap="round" fill="none" />
            <circle cx="112" cy="30" r="9" class="fill-amber" />
        </template>
        <template v-else>
            <rect x="12" y="22" width="136" height="76" rx="10" class="fill-surface stroke-line" stroke-width="2" />
            <path d="M28 60 H132" class="stroke-line" stroke-width="4" stroke-linecap="round" />
            <path d="M28 60 H86" class="stroke-mint-text" stroke-width="4" stroke-linecap="round" />
            <circle cx="28" cy="60" r="7" class="fill-mint-text" />
            <circle cx="57" cy="60" r="7" class="fill-mint-text" />
            <circle cx="86" cy="60" r="10" class="fill-mint stroke-surface" stroke-width="3" />
            <circle cx="132" cy="60" r="7" class="fill-line" />
            <rect x="66" y="32" width="40" height="12" rx="6" class="fill-mint-wash stroke-mint-text" stroke-width="1.5" />
            <rect x="40" y="76" width="56" height="6" rx="3" class="fill-line" />
        </template>
    </svg>
</template>
