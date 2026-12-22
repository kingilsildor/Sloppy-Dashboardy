<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'auth.forgot.title',
        description: 'auth.forgot.description',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <p v-if="status" role="status" class="auth-layout__status">{{ status }}</p>

    <Form
        v-bind="email.form()"
        v-slot="{ errors, processing }"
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

        <BaseButton type="submit" :loading="processing">
            {{ $t('auth.forgot.submit') }}
        </BaseButton>
    </Form>

    <div class="auth-layout__links">
        <Link :href="login()">{{ $t('auth.forgot.back') }}</Link>
    </div>
</template>
