<script setup lang="ts">
import { Eye, EyeOff } from '@lucide/vue';
import { computed, onMounted, ref, useId, useTemplateRef } from 'vue';

defineOptions({ inheritAttrs: false });

const props = withDefaults(
    defineProps<{
        name: string;
        label: string;
        type?: 'text' | 'email' | 'password' | 'number' | 'date' | 'time';
        error?: string;
        defaultValue?: string;
        focus?: boolean;
        multiline?: boolean;
    }>(),
    { type: 'text' },
);

const id = useId();
const input = useTemplateRef('input');
const isRevealed = ref(false);
const inputType = computed(() => (isRevealed.value ? 'text' : props.type));

const focusInput = () => input.value?.focus();

onMounted(() => {
    if (props.focus) {
        focusInput();
    }
});

defineExpose({ focus: focusInput });
</script>

<template>
    <div class="text-field">
        <label :for="id" class="text-field__label">{{ label }}</label>

        <div class="text-field__control">
            <textarea
                v-if="multiline"
                :id="id"
                ref="input"
                v-bind="$attrs"
                :defaultValue="defaultValue"
                :name="name"
                :aria-invalid="Boolean(error)"
                :aria-describedby="error ? `${id}-error` : undefined"
                class="text-field__input text-field__input--multiline"
            />
            <input
                v-else
                :id="id"
                ref="input"
                v-bind="$attrs"
                :defaultValue="defaultValue"
                :type="inputType"
                :name="name"
                :aria-invalid="Boolean(error)"
                :aria-describedby="error ? `${id}-error` : undefined"
                class="text-field__input"
                :class="{
                    'text-field__input--with-toggle': type === 'password',
                }"
            />

            <button
                v-if="type === 'password'"
                type="button"
                class="text-field__toggle"
                :aria-label="
                    isRevealed
                        ? $t('common.hidePassword')
                        : $t('common.showPassword')
                "
                @click="isRevealed = !isRevealed"
            >
                <EyeOff v-if="isRevealed" :size="20" />
                <Eye v-else :size="20" />
            </button>
        </div>

        <p
            v-if="error"
            :id="`${id}-error`"
            role="alert"
            class="text-field__error"
        >
            {{ error }}
        </p>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.text-field {
    display: grid;
    gap: 6px;

    &__label {
        font-size: var(--text-sm);
        font-weight: 500;
    }

    &__control {
        position: relative;
    }

    &__input {
        width: 100%;
        height: 45px;
        padding: 0 12px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        background: var(--color-surface);

        @include mixins.focus-ring;

        &[aria-invalid='true'] {
            border-color: var(--color-danger);
        }

        &:read-only {
            color: var(--color-text-muted);
        }

        &--multiline {
            display: block;
            height: 170px;
            padding: 10px 12px;
            font: inherit;
            resize: none;
        }

        &--with-toggle {
            padding-right: 50px;
        }
    }

    &__toggle {
        position: absolute;
        top: 0;
        right: 0;
        display: grid;
        place-items: center;
        width: 45px;
        height: 45px;
        padding: 0;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-text-muted);
        cursor: pointer;

        @include mixins.focus-ring;
    }

    &__error {
        color: var(--color-danger);
        font-size: var(--text-sm);
    }
}
</style>
