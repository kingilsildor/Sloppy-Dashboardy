<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'auth.reset.title',
        description: 'auth.reset.description',
    },
});

defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();
</script>

<template>
    <Form
        v-bind="update.form()"
        v-slot="{ errors, processing }"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-error="['password', 'password_confirmation']"
        class="auth-layout__form"
    >
        <TextField
            name="email"
            type="email"
            :label="$t('common.email')"
            :default-value="email"
            :error="errors.email"
            autocomplete="username"
            readonly
        />
        <TextField
            name="password"
            type="password"
            :label="$t('common.password')"
            :error="errors.password"
            :passwordrules="passwordRules"
            autocomplete="new-password"
            required
            focus
        />
        <TextField
            name="password_confirmation"
            type="password"
            :label="$t('common.confirmPassword')"
            :error="errors.password_confirmation"
            :passwordrules="passwordRules"
            autocomplete="new-password"
            required
        />

        <BaseButton type="submit" :loading="processing">
            {{ $t('auth.reset.submit') }}
        </BaseButton>
    </Form>
</template>
