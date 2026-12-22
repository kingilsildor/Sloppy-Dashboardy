<script setup lang="ts">
import { Form, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import BaseButton from '@/components/BaseButton.vue';
import DeleteAccount from '@/components/DeleteAccount.vue';
import TextField from '@/components/TextField.vue';

defineOptions({
    layout: {
        title: 'settings.profile.title',
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Form
        v-bind="ProfileController.update.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true }"
        class="settings-layout__form"
    >
        <TextField
            name="name"
            :label="$t('common.name')"
            :default-value="user.name"
            :error="errors.name"
            autocomplete="name"
            required
        />
        <TextField
            name="email"
            type="email"
            :label="$t('common.email')"
            :default-value="user.email"
            :error="errors.email"
            autocomplete="username"
            required
        />

        <BaseButton type="submit" :loading="processing">
            {{ $t('common.save') }}
        </BaseButton>
    </Form>

    <DeleteAccount />
</template>
