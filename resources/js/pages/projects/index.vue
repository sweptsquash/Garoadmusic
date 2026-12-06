<script lang="ts" setup>
import type {
    PageResource as PageResourceType,
    Project as ProjectType,
} from '@/types';
import { computed } from 'vue';
import AppHead from '@/components/AppHead.vue';
import Project from '@/components/Project.vue';

const props = defineProps<{ projects: PageResourceType<ProjectType> }>();

const pageTitle = computed(() => {
    if (props.projects.meta.current_page > 1) {
        return `Projects - Page ${props.projects.meta.current_page}`;
    }

    return 'Projects';
});
</script>

<template>
    <div class="projects grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <AppHead :title="pageTitle" />
        <Project
            v-for="(project, index) in projects.data"
            :key="index"
            :project="project"
        />
    </div>
</template>
