<script lang="ts" setup>
import type {
    PageResource as PageResourceType,
    Album as AlbumType,
} from '@/types';

import AppHead from '@/components/AppHead.vue';
import Album from '@/components/Album.vue';

defineProps<{ albums: PageResourceType<AlbumType> }>();
</script>

<template>
    <div
        class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6"
    >
        <AppHead title="Music" />
        <Album
            v-for="(album, index) in albums.data"
            :key="index"
            :album="album"
        />
    </div>
</template>
