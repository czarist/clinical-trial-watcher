<script setup lang="ts">
import { t, type MessageKey } from '@/i18n';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const sections: { to: string; label: MessageKey; permission: string; icon: string }[] = [
    { to: '/admin/users', label: 'admin.users', permission: 'manage_users', icon: 'fa-users-gear' },
    { to: '/admin/plans', label: 'admin.plans', permission: 'manage_plans', icon: 'fa-tags' },
    { to: '/admin/roles', label: 'admin.roles', permission: 'manage_roles', icon: 'fa-user-shield' },
    { to: '/admin/imports', label: 'admin.imports', permission: 'manage_imports', icon: 'fa-cloud-arrow-down' },
    { to: '/admin/registries', label: 'admin.registries', permission: 'manage_imports', icon: 'fa-key' },
];
</script>

<template>
    <div class="page admin">
        <h1 data-aos="fade-up">{{ t('admin.title') }}</h1>
        <nav class="mb-6 flex gap-2 border-b border-line" :aria-label="t('admin.title')">
            <template v-for="section in sections" :key="section.to">
                <RouterLink v-if="auth.can(section.permission)" class="-mb-px border-b-[3px] border-transparent px-3 py-2 text-muted no-underline [&.router-link-active]:border-b-mint-text [&.router-link-active]:font-semibold [&.router-link-active]:text-text" :to="section.to"><i class="fas mr-1.5" :class="section.icon" aria-hidden="true" />{{ t(section.label) }}</RouterLink>
            </template>
        </nav>
        <RouterView />
    </div>
</template>
