<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineOptions({
    layout: {
        title: 'auth.register.title',
        description: 'auth.register.description',
    },
});

defineProps<{
    passwordRules: string;
}>();
</script>

<template>
    <Form
        v-bind="store.form()"
        v-slot="{ errors, processing }"
        :reset-on-error="['password', 'password_confirmation']"
        class="auth-layout__form"
    >
        <TextField
            name="name"
            :label="$t('common.name')"
            :error="errors.name"
            autocomplete="name"
            required
            focus
        />
        <TextField
            name="email"
            type="email"
            :label="$t('common.email')"
            :error="errors.email"
            autocomplete="username"
            required
        />
        <TextField
            name="password"
            type="password"
            :label="$t('common.password')"
            :error="errors.password"
            :passwordrules="passwordRules"
            autocomplete="new-password"
            required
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
            {{ $t('auth.register.submit') }}
        </BaseButton>
    </Form>

    <p class="auth-layout__links">
        <span>
            {{ $t('auth.register.hasAccount') }}
            <Link :href="login()">{{ $t('auth.login.title') }}</Link>
        </span>
    </p>
</template>
