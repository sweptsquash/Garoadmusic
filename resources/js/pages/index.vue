<script lang="ts" setup>
import type { Project as ProjectType } from '@/types';
import AppHead from '@/components/AppHead.vue';
import Project from '@/components/Project.vue';

defineProps<{ projects: ProjectType[] }>();
</script>

<template>
    <div class="projects grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <AppHead />
        <Project
            v-for="(project, index) in projects"
            :key="index"
            :project="project"
        />
    </div>
</template>
