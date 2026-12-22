<template>
    <span class="example-badge">{{ $t('common.example') }}</span>
</template>

<style lang="scss">
.example-badge {
    flex-shrink: 0;
    padding: 4px 10px;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-sm);
    color: var(--color-text-muted);
    font-size: var(--text-sm);
    line-height: 1.3;
}
</style>
