<script setup lang="ts">
/**
 * Small decorative drawings for the public website, in the brand palette. They use the theme
 * tokens, so they follow light and dark mode, and carry no text to translate. Each one moves in
 * a slow loop (the lens scans the list, the bell rings, the timeline advances) only when the
 * visitor has not asked for reduced motion.
 */
defineProps<{ name: 'search' | 'alert' | 'changes' }>();
</script>

<template>
    <svg viewBox="0 0 160 120" class="illustration h-auto w-full overflow-visible" aria-hidden="true" focusable="false">
        <template v-if="name === 'search'">
            <rect x="14" y="16" width="108" height="88" rx="10" class="fill-surface stroke-line" stroke-width="2" />
            <rect x="26" y="30" width="56" height="7" rx="3.5" class="fill-ink-soft opacity-70" />
            <rect x="26" y="44" width="40" height="5" rx="2.5" class="fill-line" />
            <rect x="26" y="60" width="62" height="7" rx="3.5" class="fill-ink-soft opacity-70" />
            <rect x="26" y="74" width="34" height="5" rx="2.5" class="fill-line" />
            <rect x="92" y="29" width="20" height="9" rx="4.5" class="match match-1 fill-mint" />
            <rect x="92" y="59" width="20" height="9" rx="4.5" class="match match-2 fill-mint" />
            <g class="lens">
                <circle cx="112" cy="78" r="22" class="fill-mint-wash stroke-mint-text" stroke-width="5" />
                <path d="M128 94 L146 112" class="stroke-mint-text" stroke-width="8" stroke-linecap="round" />
            </g>
        </template>
        <template v-else-if="name === 'alert'">
            <circle cx="80" cy="60" r="44" class="fill-mint-wash" />
            <path d="M118 34c6 6 9 13 9 22" class="wave wave-right stroke-mint-text" stroke-width="4" stroke-linecap="round" fill="none" />
            <path d="M42 34c-6 6-9 13-9 22" class="wave wave-left stroke-mint-text" stroke-width="4" stroke-linecap="round" fill="none" />
            <g class="bell">
                <path d="M80 28c-15 0-25 11-25 26v18l-8 10h66l-8-10V54c0-15-10-26-25-26z" class="fill-mint stroke-ink-soft" stroke-width="3" stroke-linejoin="round" />
                <circle cx="80" cy="90" r="7" class="clapper fill-ink-soft" />
            </g>
            <circle cx="112" cy="30" r="9" class="badge fill-amber" />
        </template>
        <template v-else>
            <rect x="12" y="22" width="136" height="76" rx="10" class="fill-surface stroke-line" stroke-width="2" />
            <path d="M28 60 H132" class="stroke-line" stroke-width="4" stroke-linecap="round" />
            <path d="M28 60 H86" class="progress stroke-mint-text" stroke-width="4" stroke-linecap="round" pathLength="100" />
            <circle cx="28" cy="60" r="7" class="fill-mint-text" />
            <circle cx="57" cy="60" r="7" class="step fill-mint-text" />
            <circle cx="86" cy="60" r="10" class="pulse fill-none stroke-mint-text" stroke-width="2" />
            <circle cx="86" cy="60" r="10" class="current fill-mint stroke-surface" stroke-width="3" />
            <circle cx="132" cy="60" r="7" class="fill-line" />
            <rect x="66" y="32" width="40" height="12" rx="6" class="label fill-mint-wash stroke-mint-text" stroke-width="1.5" />
            <rect x="40" y="76" width="56" height="6" rx="3" class="fill-line" />
        </template>
    </svg>
</template>

<style scoped>
/* Transform origins are in view box units (the default transform box for SVG). */
@media (prefers-reduced-motion: no-preference) {
    /* Search: the lens moves over each row and its match lights up as it passes. */
    .lens {
        animation: scan 6s ease-in-out infinite;
    }
    .match {
        opacity: 0.35;
        animation: found 6s ease-in-out infinite;
    }
    .match-2 {
        animation-name: found-later;
    }

    /* Alert: the bell rings from its top, the waves answer and the badge pops. */
    .bell {
        transform-origin: 80px 30px;
        animation: ring 3.2s ease-in-out infinite;
    }
    .clapper {
        transform-origin: 80px 82px;
        animation: swing 3.2s ease-in-out infinite;
    }
    .wave {
        animation: wave 3.2s ease-out infinite;
    }
    .wave-left {
        transform-origin: 60px 45px;
    }
    .wave-right {
        transform-origin: 100px 45px;
    }
    .badge {
        transform-origin: 112px 30px;
        animation: pop 3.2s ease-out infinite;
    }

    /* Changes: the timeline fills to the current step, which then pulses. */
    .progress {
        stroke-dasharray: 100;
        animation: advance 5s ease-in-out infinite;
    }
    .step {
        transform-origin: 57px 60px;
        animation: reach 5s ease-out infinite;
    }
    .current {
        transform-origin: 86px 60px;
        animation: arrive 5s ease-out infinite;
    }
    .pulse {
        transform-origin: 86px 60px;
        animation: ripple 5s ease-out infinite;
    }
    .label {
        transform-origin: 86px 38px;
        animation: label 5s ease-out infinite;
    }
}

@keyframes scan {
    0%,
    100% {
        transform: translate(-42px, -44px);
    }
    20%,
    35% {
        transform: translate(-10px, -44px);
    }
    55%,
    75% {
        transform: translate(-14px, -14px);
    }
}
@keyframes found {
    0%,
    12%,
    45%,
    100% {
        opacity: 0.35;
    }
    22%,
    35% {
        opacity: 1;
    }
}
@keyframes found-later {
    0%,
    48%,
    85%,
    100% {
        opacity: 0.35;
    }
    58%,
    75% {
        opacity: 1;
    }
}

@keyframes ring {
    0%,
    40%,
    100% {
        transform: rotate(0);
    }
    5% {
        transform: rotate(14deg);
    }
    12% {
        transform: rotate(-12deg);
    }
    19% {
        transform: rotate(9deg);
    }
    26% {
        transform: rotate(-6deg);
    }
    33% {
        transform: rotate(3deg);
    }
}
@keyframes swing {
    0%,
    40%,
    100% {
        transform: translateX(0);
    }
    8% {
        transform: translateX(-4px);
    }
    16% {
        transform: translateX(4px);
    }
    24% {
        transform: translateX(-2px);
    }
}
@keyframes wave {
    0%,
    100% {
        opacity: 0;
        transform: scale(0.85);
    }
    10% {
        opacity: 1;
    }
    40% {
        opacity: 0;
        transform: scale(1.15);
    }
}
@keyframes pop {
    0%,
    100% {
        transform: scale(1);
    }
    6% {
        transform: scale(1.35);
    }
    14% {
        transform: scale(0.95);
    }
    20% {
        transform: scale(1);
    }
}

@keyframes advance {
    0% {
        stroke-dashoffset: 100;
    }
    45%,
    90% {
        stroke-dashoffset: 0;
    }
    100% {
        stroke-dashoffset: 100;
    }
}
@keyframes reach {
    0%,
    18% {
        transform: scale(0.6);
        opacity: 0.4;
    }
    24% {
        transform: scale(1.2);
        opacity: 1;
    }
    30%,
    90% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(0.6);
        opacity: 0.4;
    }
}
@keyframes arrive {
    0%,
    40% {
        transform: scale(0.7);
    }
    48% {
        transform: scale(1.15);
    }
    54%,
    90% {
        transform: scale(1);
    }
    100% {
        transform: scale(0.7);
    }
}
@keyframes ripple {
    0%,
    48% {
        opacity: 0;
        transform: scale(1);
    }
    52% {
        opacity: 0.9;
    }
    80%,
    100% {
        opacity: 0;
        transform: scale(2);
    }
}
@keyframes label {
    0%,
    45% {
        opacity: 0;
        transform: translateY(4px);
    }
    55%,
    90% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(4px);
    }
}
</style>
