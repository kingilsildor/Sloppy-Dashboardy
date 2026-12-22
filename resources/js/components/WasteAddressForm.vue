<script setup lang="ts">
import { Form, router } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { destroy, update } from '@/routes/waste';
import type { WasteAddress } from '@/types';

defineProps<{
    address: WasteAddress | null;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const visitOptions = { preserveScroll: true, preserveState: true };

const remove = () =>
    router.delete(destroy.url(), {
        ...visitOptions,
        onSuccess: () => emit('saved'),
    });
</script>

<template>
    <Form
        v-bind="update.form()"
        v-slot="{ errors, processing }"
        :options="visitOptions"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="postcode"
            :label="$t('waste.postcode')"
            :default-value="address?.postcode"
            :error="errors.postcode"
            autocomplete="off"
            autocapitalize="characters"
            maxlength="7"
            required
            :focus="!address"
        />
        <div class="waste-address-form__number">
            <TextField
                name="house_number"
                type="number"
                :label="$t('waste.houseNumber')"
                :default-value="address ? String(address.houseNumber) : ''"
                :error="errors.house_number"
                inputmode="numeric"
                min="1"
                max="99999"
                required
            />
            <TextField
                name="addition"
                :label="$t('waste.addition')"
                :default-value="address?.addition ?? ''"
                :error="errors.addition"
                autocomplete="off"
                maxlength="10"
            />
        </div>
        <p class="waste-address-form__help">{{ $t('waste.addressHelp') }}</p>

        <div class="dialog__actions">
            <BaseButton
                v-if="address"
                variant="secondary"
                :loading="processing"
                @click="remove"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>

<style lang="scss">
.waste-address-form {
    &__number {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 12px;
    }

    &__help {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
