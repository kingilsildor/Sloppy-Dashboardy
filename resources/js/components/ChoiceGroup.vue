<script setup lang="ts" generic="Value extends string">
defineProps<{
    name: string;
    legend: string;
    options: { value: Value; label: string }[];
    required?: boolean;
}>();

const model = defineModel<Value>({ required: true });
</script>

<template>
    <fieldset class="choice-group">
        <legend class="choice-group__legend">{{ legend }}</legend>

        <div class="choice-group__options">
            <label
                v-for="option in options"
                :key="option.value"
                class="choice-group__option"
            >
                <input
                    v-model="model"
                    type="radio"
                    :name="name"
                    :value="option.value"
                    :required="required"
                    class="choice-group__input"
                />
                {{ option.label }}
            </label>
        </div>
    </fieldset>
</template>

<style lang="scss">
.choice-group {
    margin: 0;
    padding: 0;
    border: 0;

    &__legend {
        margin-bottom: 8px;
        padding: 0;
        font-size: var(--text-sm);
        font-weight: 500;
    }

    &__options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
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

        &:has(:focus-visible) {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }
    }

    &__input {
        margin: 0;
        outline: none;
        accent-color: var(--color-accent);
    }
}
</style>
