<script setup lang="ts">
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRouter } from 'vue-router';
import { ApiError } from '../api/client';
import { useAuth } from '../stores/auth';

const { t, locale } = useI18n();
const router = useRouter();
const { login } = useAuth();

const username = ref('');
const password = ref('');
const error = ref('');
const loading = ref(false);

const submit = async () => {
    error.value = '';
    loading.value = true;
    try {
        await login(username.value, password.value, locale.value);
        await router.push('/');
    } catch (err) {
        error.value = err instanceof ApiError ? err.message : t('health.error');
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <section class="mx-auto max-w-md rounded-xl border border-border bg-surface p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-brand-navy">{{ t('auth.loginTitle') }}</h1>
        <p class="mt-1 text-sm text-text-muted">{{ t('auth.loginSubtitle') }}</p>

        <form class="mt-6 space-y-4" @submit.prevent="submit">
            <div v-if="error" role="alert" class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                {{ error }}
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-text-main">{{ t('auth.username') }}</label>
                <input
                    id="username"
                    v-model="username"
                    type="text"
                    autocomplete="username"
                    required
                    class="mt-1 w-full rounded-lg border border-border px-3 py-2 text-text-main focus:border-brand-teal focus:outline-none"
                />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-text-main">{{ t('auth.password') }}</label>
                <input
                    id="password"
                    v-model="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="mt-1 w-full rounded-lg border border-border px-3 py-2 text-text-main focus:border-brand-teal focus:outline-none"
                />
            </div>

            <button
                type="submit"
                :disabled="loading"
                class="w-full rounded-lg bg-brand-navy px-4 py-2 font-medium text-white hover:bg-brand-blue disabled:opacity-60"
            >
                {{ loading ? t('auth.signingIn') : t('auth.signIn') }}
            </button>
        </form>

        <div class="mt-4 text-center text-sm">
            <RouterLink to="/password-recovery" class="text-brand-teal hover:underline">
                {{ t('auth.forgotPassword') }}
            </RouterLink>
        </div>
    </section>
</template>
