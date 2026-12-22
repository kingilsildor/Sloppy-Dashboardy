<script setup lang="ts">
import { computed } from 'vue';
import { useNow } from '@/composables/useNow';
import { getDayNumber } from '@/widgets/dayNumber';

const now = useNow();
const day = computed(() => getDayNumber(now.value));
</script>

<template>
    <iframe
        :key="day"
        src="https://voeryou.nl/muziek"
        class="music-widget"
        :title="$t('widgets.music.title')"
        sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"
        referrerpolicy="no-referrer"
    />
</template>

<style lang="scss">
.music-widget {
    display: block;
    width: 100%;
    height: 100%;
    border: 0;
    border-radius: var(--radius-sm);

    .widget-frame.is-editing & {
        pointer-events: none;
    }
}
</style>
