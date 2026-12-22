<script setup lang="ts">
import ClockFace from '@/components/ClockFace.vue';
import type { Widget } from '@/types';

defineProps<{
    widget: Widget<'clock'>;
}>();
</script>

<template>
    <ClockFace :show-seconds="widget.settings.showSeconds" />
</template>
