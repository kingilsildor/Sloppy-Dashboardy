<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'auth.login.title',
        description: 'auth.login.description',
    },
});

defineProps<{
    status?: string;
    canRegister: boolean;
    canResetPassword: boolean;
}>();
</script>

<template>
    <p v-if="status" role="status" class="auth-layout__status">{{ status }}</p>

    <Form
        v-bind="store.form()"
        v-slot="{ errors, processing }"
        :reset-on-success="['password']"
        :reset-on-error="['password']"
        class="auth-layout__form"
    >
        <TextField
            name="email"
            type="email"
            :label="$t('common.email')"
            :error="errors.email"
            autocomplete="username"
            required
            focus
        />
        <TextField
            name="password"
            type="password"
            :label="$t('common.password')"
            :error="errors.password"
            autocomplete="current-password"
            required
        />

        <label class="auth-layout__remember">
            <input
                type="checkbox"
                name="remember"
                class="auth-layout__checkbox"
            />
            {{ $t('auth.login.remember') }}
        </label>

        <BaseButton type="submit" :loading="processing">
            {{ $t('auth.login.submit') }}
        </BaseButton>
    </Form>

    <div class="auth-layout__links">
        <Link v-if="canResetPassword" :href="request()">
            {{ $t('auth.login.forgot') }}
        </Link>
        <p v-if="canRegister">
            {{ $t('auth.login.noAccount') }}
            <Link :href="register()">{{ $t('auth.register.title') }}</Link>
        </p>
    </div>
</template>
