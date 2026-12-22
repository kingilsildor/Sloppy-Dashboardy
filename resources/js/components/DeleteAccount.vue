<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { DialogClose } from 'reka-ui';
import { useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import TextField from '@/components/TextField.vue';

const passwordField = useTemplateRef('passwordField');
</script>

<template>
    <section class="delete-account">
        <h2>{{ $t('settings.deleteAccount.title') }}</h2>
        <p>{{ $t('settings.deleteAccount.description') }}</p>

        <BaseDialog
            :title="$t('settings.deleteAccount.confirmTitle')"
            :description="$t('settings.deleteAccount.confirmDescription')"
        >
            <template #trigger>
                <BaseButton variant="danger">
                    {{ $t('settings.deleteAccount.submit') }}
                </BaseButton>
            </template>

            <Form
                v-bind="ProfileController.destroy.form()"
                v-slot="{ errors, processing }"
                :options="{ preserveScroll: true }"
                reset-on-error
                class="dialog__form"
                @error="passwordField?.focus()"
            >
                <TextField
                    ref="passwordField"
                    name="password"
                    type="password"
                    :label="$t('common.password')"
                    :error="errors.password"
                    autocomplete="current-password"
                    required
                />

                <div class="dialog__actions">
                    <DialogClose as-child>
                        <BaseButton variant="secondary">
                            {{ $t('common.cancel') }}
                        </BaseButton>
                    </DialogClose>

                    <BaseButton
                        type="submit"
                        variant="danger"
                        :loading="processing"
                    >
                        {{ $t('settings.deleteAccount.submit') }}
                    </BaseButton>
                </div>
            </Form>
        </BaseDialog>
    </section>
</template>

<style lang="scss">
.delete-account {
    display: grid;
    justify-items: start;
    gap: 12px;
    margin-top: 40px;
    padding-top: 32px;
    border-top: 1px solid var(--color-border);
}
</style>
