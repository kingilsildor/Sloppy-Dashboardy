<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import { useTemplateRef } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store } from '@/routes/todos';
import type { Profile } from '@/types';

const props = defineProps<{
    profile: Profile;
    focus?: boolean;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const field = useTemplateRef('field');
const form = useForm({ title: '', user_id: props.profile.id });

const submit = () =>
    form.post(store.url(), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            form.reset();
            field.value?.focus();
            emit('saved');
        },
    });
</script>

<template>
    <form class="todo-form" @submit.prevent="submit">
        <TextField
            ref="field"
            name="title"
            :label="$t('todos.new')"
            :value="form.title"
            :error="form.errors.title"
            :focus="focus"
            autocomplete="off"
            maxlength="100"
            required
            @input="form.title = $event.target.value"
        />
        <BaseButton
            type="submit"
            class="todo-form__submit"
            :loading="form.processing"
            :aria-label="$t('todos.add')"
        >
            <Plus :size="20" />
        </BaseButton>
    </form>
</template>

<style lang="scss">
.todo-form {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: end;
    gap: 8px;

    &:has([role='alert']) {
        align-items: center;
    }

    &__submit {
        display: grid;
        place-items: center;
        width: 45px;
        padding: 0;
    }
}
</style>
