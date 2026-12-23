<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { applyLocale } from '../i18n';
import { useAuth } from '../stores/auth';

const { t, locale } = useI18n();
const { user, isAuthenticated, logout } = useAuth();
const toggle = () => applyLocale(locale.value === 'ar' ? 'en' : 'ar');
</script>

<template>
    <a href="#main" class="sr-only focus:not-sr-only focus:block focus:bg-surface focus:p-3">{{ t('app.skip') }}</a>
    <header class="bg-brand-navy text-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 p-4">
            <RouterLink to="/" class="font-bold">{{ t('app.name') }}</RouterLink>
            <div class="flex items-center gap-3 text-sm">
                <span v-if="isAuthenticated" class="text-white/90">{{ t('auth.signedInAs') }}: {{ user?.username }}</span>
                <button
                    v-if="isAuthenticated"
                    type="button"
                    class="rounded-lg border border-white/50 px-3 py-1"
                    @click="logout(locale)"
                >
                    {{ t('auth.signOut') }}
                </button>
                <RouterLink v-else to="/login" class="rounded-lg border border-white/50 px-3 py-1">
                    {{ t('auth.signIn') }}
                </RouterLink>
                <button type="button" class="rounded-lg border border-white/50 px-3 py-1" @click="toggle">{{ t('app.language') }}</button>
            </div>
        </div>
    </header>
    <main id="main" class="mx-auto max-w-5xl space-y-6 p-4">
        <slot />
    </main>
</template>
