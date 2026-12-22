<script setup lang="ts">
defineProps<{
    title: string;
}>();
</script>

<template>
    <section class="server-section">
        <h3 class="server-section__title">{{ title }}</h3>
        <slot />
    </section>
</template>

<style lang="scss">
.server-section {
    min-width: 0;

    &__title {
        margin: 0;
        overflow: hidden;
        font-size: var(--text-md);
        line-height: 30px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
