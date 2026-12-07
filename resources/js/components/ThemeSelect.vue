<script setup lang="ts">
import { t, type MessageKey } from '@/i18n';
import { computed } from 'vue';
import { setTheme, theme, type ThemeChoice } from '@/theme';

/** compact: one button that moves to the next choice, for the crowded app header. */
defineProps<{ compact?: boolean }>();

const options: { value: ThemeChoice; icon: string; label: MessageKey }[] = [
    { value: 'light', icon: 'fa-sun', label: 'theme.light' },
    { value: 'dark', icon: 'fa-moon', label: 'theme.dark' },
    { value: 'system', icon: 'fa-desktop', label: 'theme.system' },
];

const current = computed(() => options.find((option) => option.value === theme.value) ?? options[2]!);

function next(): void {
    const index = options.findIndex((option) => option.value === theme.value);
    setTheme(options[(index + 1) % options.length]!.value);
}
</script>

<template>
    <button
        v-if="compact"
        type="button"
        :aria-label="t('theme.current', { theme: t(current.label) })"
        :title="t('theme.current', { theme: t(current.label) })"
        class="grid size-9 shrink-0 cursor-pointer place-items-center rounded-control border border-white/20 bg-white/10 text-sm text-white transition-colors hover:border-white/40 hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mint"
        @click="next"
    >
        <i class="fas" :class="current.icon" aria-hidden="true" />
    </button>
    <!-- Three toggle buttons on the dark header: light, dark, or follow the device. -->
    <div v-else role="group" :aria-label="t('theme.label')" class="inline-flex shrink-0 items-center gap-0.5 rounded-control border border-white/20 bg-white/10 p-0.5">
        <button
            v-for="option in options"
            :key="option.value"
            type="button"
            :aria-pressed="theme === option.value"
            :aria-label="t(option.label)"
            :title="t(option.label)"
            class="grid size-7 cursor-pointer place-items-center rounded-[4px] text-xs transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-mint"
            :class="theme === option.value ? 'bg-mint text-ink' : 'text-[#c9d4e6] hover:bg-white/15 hover:text-white'"
            @click="setTheme(option.value)"
        >
            <i class="fas" :class="option.icon" aria-hidden="true" />
        </button>
    </div>
</template>
