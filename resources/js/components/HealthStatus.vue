<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { apiGet } from '../api/client';

const { t, locale } = useI18n();
const state = ref<'loading' | 'ok' | 'error'>('loading');

async function check(): Promise<void> {
    state.value = 'loading';
    try {
        await apiGet('/health', locale.value);
        state.value = 'ok';
    } catch {
        state.value = 'error';
    }
}

onMounted(check);
</script>

<template>
    <section class="rounded-xl border border-border bg-surface p-6">
        <h2 class="mb-2 text-lg font-semibold text-brand-blue">{{ t('health.title') }}</h2>
        <p role="status">{{ t(`health.${state}`) }}</p>
        <button v-if="state === 'error'" type="button" class="mt-4 rounded-lg bg-brand-teal px-4 py-2 text-white" @click="check">
            {{ t('health.retry') }}
        </button>
    </section>
</template>
