<script setup lang="ts" generic="Value extends string">
defineProps<{
    legend: string;
    options: { value: Value; label: string }[];
}>();

const model = defineModel<Value[]>({ required: true });
</script>

<template>
    <fieldset class="checkbox-group">
        <legend class="checkbox-group__legend">{{ legend }}</legend>
        <label
            v-for="option in options"
            :key="option.value"
            class="checkbox-group__option"
        >
            <input
                v-model="model"
                type="checkbox"
                :value="option.value"
                class="checkbox-group__input"
            />
            {{ option.label }}
        </label>
    </fieldset>
</template>

<style lang="scss">
.checkbox-group {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin: 0;
    padding: 0;
    border: 0;

    &__legend {
        margin-bottom: 8px;
        padding: 0;
        font-size: var(--text-sm);
        font-weight: 500;
    }

    &__option {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 45px;
        padding: 8px 16px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        cursor: pointer;

        &:has(:checked) {
            border-color: var(--color-accent);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__input {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--color-accent);
    }
}
</style>
