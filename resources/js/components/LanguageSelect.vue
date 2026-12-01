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
    <div>
        <label :for="id" class="visually-hidden">{{ t('language.label') }}</label>
        <select :id="id" :value="locale" :disabled="busy" class="w-auto px-2 py-1 text-sm" :class="dark ? 'border-[#33456a] bg-transparent text-[#c9d4e6]' : undefined" @change="change">
            <option v-for="item in LOCALES" :key="item.code" :value="item.code" :lang="item.tag" :class="dark ? 'text-ink' : undefined">{{ item.name }}</option>
        </select>
    </div>
</template>
