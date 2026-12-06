<script lang="ts" setup>
import { onMounted } from 'vue';
import AppFooter from '@/components/AppFooter.vue';
import NavBar from '@/components/NavBar.vue';
import useDayJs from '@/Composables/useDayJs';

onMounted(() => {
    const timezone = useDayJs.tz.guess() ?? 'Europe/London';
    useDayJs.tz.setDefault(timezone);
});
</script>

<template>
    <NavBar />
    <main class="h-body p-6">
        <slot />
    </main>
    <AppFooter />
</template>
