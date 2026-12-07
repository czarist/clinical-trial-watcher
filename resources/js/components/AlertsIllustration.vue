<script setup lang="ts">
/**
 * Decorative scene for the alerts section of the home page: a stack of study cards where the
 * front one rings, its rows light up one by one as changes arrive and an email floats out.
 * Drawn with the theme tokens, so it follows light and dark mode; moves only when the visitor
 * has not asked for reduced motion.
 */
</script>

<template>
    <div class="rounded-panel border border-line bg-mint-wash/40 p-4 md:p-6">
        <svg viewBox="0 0 480 300" class="h-auto w-full overflow-visible" aria-hidden="true" focusable="false">
            <!-- Shadow and the two cards behind. -->
            <ellipse cx="250" cy="272" rx="150" ry="10" class="fill-ink-soft opacity-15" />
            <g class="card-back">
                <rect x="112" y="44" width="200" height="190" rx="16" class="fill-ink-soft opacity-80" />
                <rect x="132" y="80" width="110" height="9" rx="4.5" class="fill-surface opacity-20" />
                <rect x="132" y="104" width="140" height="9" rx="4.5" class="fill-surface opacity-20" />
                <rect x="132" y="128" width="90" height="9" rx="4.5" class="fill-surface opacity-20" />
            </g>
            <g class="card-middle">
                <rect x="146" y="56" width="200" height="190" rx="16" class="fill-mint-wash stroke-mint" stroke-width="2" />
                <rect x="166" y="96" width="120" height="9" rx="4.5" class="fill-mint opacity-50" />
                <rect x="166" y="120" width="96" height="9" rx="4.5" class="fill-mint opacity-50" />
            </g>

            <!-- Front card. -->
            <g class="card-front">
                <rect x="182" y="68" width="220" height="200" rx="16" class="fill-surface stroke-line" stroke-width="2" />
                <rect x="200" y="86" width="44" height="44" rx="12" class="fill-mint-wash" />
                <g class="bell">
                    <path d="M222 95c-7 0-12 5-12 12v8l-4 5h32l-4-5v-8c0-7-5-12-12-12z" class="fill-mint-text" />
                    <circle cx="222" cy="123" r="3.5" class="clapper fill-mint-text" />
                </g>
                <rect x="256" y="92" width="120" height="10" rx="5" class="fill-ink-soft" />
                <rect x="256" y="110" width="76" height="8" rx="4" class="fill-line" />

                <g v-for="(row, index) in [148, 174, 200]" :key="row" :class="`row row-${index + 1}`">
                    <circle cx="208" :cy="row" r="6" class="dot fill-mint" />
                    <rect x="222" :y="row - 4" width="96" height="8" rx="4" class="fill-line" />
                    <rect x="336" :y="row - 6" width="48" height="12" rx="6" class="pill fill-mint" />
                </g>

                <path d="M206 242 H378" class="stroke-line" stroke-width="3" stroke-linecap="round" />
                <path d="M206 242 H378" class="progress stroke-mint-text" stroke-width="3" stroke-linecap="round" pathLength="100" />
                <circle cx="206" cy="242" r="6" class="fill-mint-text" />
                <circle cx="292" cy="242" r="6" class="step fill-mint-text" />
                <circle cx="378" cy="242" r="7" class="end fill-ink-soft" />
            </g>

            <!-- Floating icons: an email leaving, a confirmation and a spark. -->
            <g class="float float-mail">
                <circle cx="430" cy="70" r="26" class="fill-surface stroke-mint-text" stroke-width="2" />
                <rect x="416" y="61" width="28" height="19" rx="3" class="fill-mint-wash stroke-mint-text" stroke-width="2" />
                <path d="M417 63l13 9 13-9" class="stroke-mint-text" stroke-width="2" fill="none" stroke-linejoin="round" />
            </g>
            <g class="float float-check">
                <circle cx="80" cy="210" r="22" class="fill-mint" />
                <path d="M70 210l7 7 13-14" class="stroke-ink-soft" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round" />
            </g>
            <g class="float float-spark">
                <path d="M98 70l5 12 12 5-12 5-5 12-5-12-12-5 12-5z" class="fill-amber" />
            </g>
        </svg>
    </div>
</template>

<style scoped>
/* Transform origins are in view box units (the default transform box for SVG). */
@media (prefers-reduced-motion: no-preference) {
    .card-back {
        animation: drift 7s ease-in-out infinite;
    }
    .card-middle {
        animation: drift 7s ease-in-out 0.4s infinite;
    }
    .card-front {
        animation: drift 7s ease-in-out 0.8s infinite;
    }
    .bell {
        transform-origin: 222px 96px;
        animation: ring 4s ease-in-out infinite;
    }
    .clapper {
        transform-origin: 222px 118px;
        animation: swing 4s ease-in-out infinite;
    }
    .row .dot,
    .row .pill {
        opacity: 0.3;
        animation: light 6s ease-out infinite;
    }
    .row-2 .dot,
    .row-2 .pill {
        animation-delay: 0.8s;
    }
    .row-3 .dot,
    .row-3 .pill {
        animation-delay: 1.6s;
    }
    .progress {
        stroke-dasharray: 100;
        animation: advance 6s ease-in-out infinite;
    }
    .step {
        transform-origin: 292px 242px;
        animation: reach 6s ease-out infinite;
    }
    .float-mail {
        transform-origin: 430px 70px;
        animation: bob 5s ease-in-out infinite;
    }
    .float-check {
        transform-origin: 80px 210px;
        animation: bob 5s ease-in-out 1.2s infinite;
    }
    .float-spark {
        transform-origin: 98px 87px;
        animation: twinkle 3s ease-in-out infinite;
    }
}

@keyframes drift {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-6px);
    }
}
@keyframes ring {
    0%,
    40%,
    100% {
        transform: rotate(0);
    }
    6% {
        transform: rotate(16deg);
    }
    14% {
        transform: rotate(-13deg);
    }
    22% {
        transform: rotate(9deg);
    }
    30% {
        transform: rotate(-5deg);
    }
}
@keyframes swing {
    0%,
    40%,
    100% {
        transform: translateX(0);
    }
    10% {
        transform: translateX(-2px);
    }
    20% {
        transform: translateX(2px);
    }
}
@keyframes light {
    0%,
    10% {
        opacity: 0.3;
    }
    20%,
    80% {
        opacity: 1;
    }
    100% {
        opacity: 0.3;
    }
}
@keyframes advance {
    0%,
    15% {
        stroke-dashoffset: 100;
    }
    55%,
    85% {
        stroke-dashoffset: 50;
    }
    100% {
        stroke-dashoffset: 100;
    }
}
@keyframes reach {
    0%,
    50% {
        transform: scale(0.7);
        opacity: 0.4;
    }
    58% {
        transform: scale(1.3);
        opacity: 1;
    }
    65%,
    85% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(0.7);
        opacity: 0.4;
    }
}
@keyframes bob {
    0%,
    100% {
        transform: translateY(0) rotate(0);
    }
    50% {
        transform: translateY(-10px) rotate(-4deg);
    }
}
@keyframes twinkle {
    0%,
    100% {
        transform: scale(0.8) rotate(0);
        opacity: 0.6;
    }
    50% {
        transform: scale(1.15) rotate(45deg);
        opacity: 1;
    }
}
</style>
