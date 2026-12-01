<script setup lang="ts">
import { t } from '@/i18n';

defineProps<{ page: number; lastPage: number }>();
const emit = defineEmits<{ go: [page: number] }>();
</script>

<template>
    <nav v-if="lastPage > 1" class="mt-6 flex items-center justify-between gap-3" :aria-label="t('pagination.label')">
        <button class="button secondary" type="button" :disabled="page <= 1" @click="emit('go', page - 1)"><i class="fas fa-chevron-left" aria-hidden="true" />{{ t('pagination.previous') }}</button>
        <span>{{ t('pagination.status', { page, last: lastPage }) }}</span>
        <button class="button secondary" type="button" :disabled="page >= lastPage" @click="emit('go', page + 1)">{{ t('pagination.next') }}<i class="fas fa-chevron-right" aria-hidden="true" /></button>
    </nav>
</template>
