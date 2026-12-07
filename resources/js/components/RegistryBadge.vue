<script setup lang="ts">
import { computed } from 'vue';
import { registryPlace } from '@/registry';

const props = defineProps<{ source: string; name?: string; size?: 'sm' | 'md' }>();

const place = computed(() => registryPlace(props.source));
</script>

<template>
    <!-- The flag says where the registry is kept, not where the study runs. -->
    <span class="inline-flex min-w-0 items-center gap-1.5" :title="place.label">
        <img
            v-if="place.flag"
            :src="place.flag"
            :alt="name ? place.label : ''"
            width="20"
            height="15"
            class="shrink-0 rounded-[3px] object-cover shadow-[0_0_0_1px_rgb(11_20_39/0.15)]"
            :class="size === 'md' ? 'h-[18px] w-6' : 'h-[12px] w-4'"
        />
        <i v-else class="fas fa-earth-americas shrink-0 text-mint-text" :class="size === 'md' ? 'text-base' : 'text-xs'" aria-hidden="true" />
        <span v-if="name" class="truncate">{{ name }}</span>
        <span v-else class="visually-hidden">{{ place.label }}</span>
    </span>
</template>
