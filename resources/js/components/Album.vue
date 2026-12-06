<script lang="ts" setup>
import type { Album } from '@/types';
import { useIsWebpSupported } from '@/Composables/useIsWebpSupported';

defineProps<{ album: Album }>();
</script>

<template>
    <a
        :href="album.url"
        class="album"
        target="_blank"
        rel="noopener noreferrer"
    >
        <div class="cover">
            <img
                v-if="album.cover.original"
                :src="
                    !useIsWebpSupported() || album.cover.webp === null
                        ? album.cover.original
                        : album.cover.webp
                "
            />
        </div>
        <div class="info">
            <p class="mb-0 text-lg font-bold">{{ album.name }}</p>
        </div>
    </a>
</template>
