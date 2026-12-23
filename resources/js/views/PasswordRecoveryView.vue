<script setup lang="ts">
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { ApiError, apiPost } from '../api/client';

const { t, locale } = useI18n();

const reqUsername = ref('');
const reqNote = ref('');
const reqMessage = ref('');
const reqError = ref('');

const recUsername = ref('');
const recCode = ref('');
const recPassword = ref('');
const recPasswordConfirm = ref('');
const recMessage = ref('');
const recError = ref('');

const submitRequest = async () => {
    reqMessage.value = '';
    reqError.value = '';
    try {
        const res = await apiPost<{ message: string }>(
            '/auth/password/recovery-request',
            { username: reqUsername.value, note: reqNote.value || null },
            locale.value,
        );
        reqMessage.value = res.message;
    } catch (err) {
        reqError.value = err instanceof ApiError ? err.message : t('health.error');
    }
};

const submitComplete = async () => {
    recMessage.value = '';
    recError.value = '';
    try {
        const res = await apiPost<{ message: string }>(
            '/auth/password/recover',
            {
                username: recUsername.value,
                recovery_code: recCode.value,
                password: recPassword.value,
                password_confirmation: recPasswordConfirm.value,
            },
            locale.value,
        );
        recMessage.value = res.message;
    } catch (err) {
        recError.value = err instanceof ApiError ? err.message : t('health.error');
    }
};
</script>

<template>
    <section class="mx-auto max-w-2xl space-y-6">
        <div class="rounded-xl border border-border bg-surface p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-brand-navy">{{ t('auth.recoveryTitle') }}</h1>
            <p class="mt-1 text-sm text-text-muted">{{ t('auth.recoveryRequestText') }}</p>

            <form class="mt-4 space-y-3" @submit.prevent="submitRequest">
                <div v-if="reqMessage" class="rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-800">
                    {{ reqMessage }}
                </div>
                <div v-if="reqError" role="alert" class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                    {{ reqError }}
                </div>
                <div>
                    <label for="req-username" class="block text-sm font-medium text-text-main">{{ t('auth.username') }}</label>
                    <input id="req-username" v-model="reqUsername" type="text" required class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <div>
                    <label for="req-note" class="block text-sm font-medium text-text-main">{{ t('auth.note') }}</label>
                    <input id="req-note" v-model="reqNote" type="text" class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-teal px-4 py-2 font-medium text-white hover:bg-brand-blue">
                    {{ t('auth.requestRecovery') }}
                </button>
            </form>
        </div>

        <div class="rounded-xl border border-border bg-surface p-6 shadow-sm">
            <p class="text-sm text-text-muted">{{ t('auth.recoveryCompleteText') }}</p>

            <form class="mt-4 space-y-3" @submit.prevent="submitComplete">
                <div v-if="recMessage" class="rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-800">
                    {{ recMessage }}
                </div>
                <div v-if="recError" role="alert" class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                    {{ recError }}
                </div>
                <div>
                    <label for="rec-username" class="block text-sm font-medium text-text-main">{{ t('auth.username') }}</label>
                    <input id="rec-username" v-model="recUsername" type="text" required class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <div>
                    <label for="rec-code" class="block text-sm font-medium text-text-main">{{ t('auth.recoveryCode') }}</label>
                    <input id="rec-code" v-model="recCode" type="text" required class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <div>
                    <label for="rec-password" class="block text-sm font-medium text-text-main">{{ t('auth.newPassword') }}</label>
                    <input id="rec-password" v-model="recPassword" type="password" required class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <div>
                    <label for="rec-confirm" class="block text-sm font-medium text-text-main">{{ t('auth.confirmPassword') }}</label>
                    <input id="rec-confirm" v-model="recPasswordConfirm" type="password" required class="mt-1 w-full rounded-lg border border-border px-3 py-2" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-navy px-4 py-2 font-medium text-white hover:bg-brand-blue">
                    {{ t('auth.completeRecovery') }}
                </button>
            </form>
        </div>

        <div class="text-center text-sm">
            <RouterLink to="/login" class="text-brand-teal hover:underline">{{ t('auth.backToLogin') }}</RouterLink>
        </div>
    </section>
</template>
