<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';

defineOptions({
    layout: {
        title: 'settings.security.title',
    },
});

defineProps<{
    passwordRules: string;
}>();
</script>

<template>
    <Form
        v-bind="SecurityController.update.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true }"
        reset-on-success
        reset-on-error
        class="settings-layout__form"
    >
        <TextField
            name="current_password"
            type="password"
            :label="$t('settings.security.current')"
            :error="errors.current_password"
            autocomplete="current-password"
            required
        />
        <TextField
            name="password"
            type="password"
            :label="$t('settings.security.new')"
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
            {{ $t('common.save') }}
        </BaseButton>
    </Form>
</template>
