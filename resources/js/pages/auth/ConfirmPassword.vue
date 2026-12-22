<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store } from '@/routes/password/confirm';

defineOptions({
    layout: {
        title: 'auth.confirm.title',
        description: 'auth.confirm.description',
    },
});
</script>

<template>
    <Form
        v-bind="store.form()"
        v-slot="{ errors, processing }"
        reset-on-error
        class="auth-layout__form"
    >
        <TextField
            name="password"
            type="password"
            :label="$t('common.password')"
            :error="errors.password"
            autocomplete="current-password"
            required
            focus
        />

        <BaseButton type="submit" :loading="processing">
            {{ $t('auth.confirm.submit') }}
        </BaseButton>
    </Form>
</template>
