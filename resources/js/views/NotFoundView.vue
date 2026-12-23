<script setup lang="ts">
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
</script>

<template>
    <h1 class="pt-6 text-2xl font-bold">{{ t('notFound.title') }}</h1>
    <RouterLink to="/" class="text-brand-teal underline">{{ t('notFound.back') }}</RouterLink>
</template>
