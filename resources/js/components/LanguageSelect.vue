<script setup lang="ts">
import { ref } from 'vue';
import { LOCALES, locale, t, type LocaleCode } from '@/i18n';
import { useAuthStore } from '@/stores/auth';

defineProps<{ dark?: boolean }>();
const emit = defineEmits<{ changed: [] }>();

const auth = useAuthStore();
const busy = ref(false);
const id = `language-${Math.random().toString(36).slice(2, 8)}`;

async function change(event: Event): Promise<void> {
    busy.value = true;
    try {
        await auth.changeLocale((event.target as HTMLSelectElement).value as LocaleCode);
        emit('changed');
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <!-- A native select keeps keyboard and screen reader behavior; the options get explicit colors
         because the browser draws the open list with the page's color scheme. -->
    <div class="relative inline-flex w-auto items-center">
        <label :for="id" class="visually-hidden">{{ t('language.label') }}</label>
        <i class="fas fa-globe pointer-events-none absolute left-3 text-sm" :class="dark ? 'text-mint' : 'text-mint-text'" aria-hidden="true" />
        <select
            :id="id"
            :value="locale"
            :disabled="busy"
            class="w-auto cursor-pointer appearance-none py-1.5 pr-8 pl-8 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-wait disabled:opacity-70"
            :class="
                dark
                    ? 'max-w-40 truncate border-white/20 bg-white/10 text-white scheme-dark hover:border-white/40 hover:bg-white/15 focus-visible:outline-mint'
                    : 'hover:border-mint-text/60 focus-visible:outline-mint-text'
            "
            @change="change"
        >
            <option v-for="item in LOCALES" :key="item.code" :value="item.code" :lang="item.tag" :class="dark ? 'bg-ink text-white' : 'bg-surface text-text'">{{ item.name }}</option>
        </select>
        <i class="fas fa-chevron-down pointer-events-none absolute right-3 text-[0.65rem]" :class="dark ? 'text-[#c9d4e6]' : 'text-muted'" aria-hidden="true" />
    </div>
</template>
