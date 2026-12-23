<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import HealthStatus from '../components/HealthStatus.vue';

const { t } = useI18n();
</script>

<template>
    <h1 class="pt-6 text-3xl font-bold text-brand-navy">{{ t('home.title') }}</h1>
    <p class="text-text-muted">{{ t('home.text') }}</p>
    <HealthStatus />
</template>
