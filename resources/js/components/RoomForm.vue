<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store, update } from '@/routes/rooms';
import type { Room } from '@/types';

defineProps<{
    room?: Room;
}>();

const emit = defineEmits<{
    saved: [];
    remove: [];
}>();
</script>

<template>
    <Form
        v-bind="room ? update.form(room.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="name"
            :label="$t('rooms.name')"
            :default-value="room?.name"
            :error="errors.name"
            autocomplete="off"
            maxlength="50"
            required
            :focus="!room"
        />

        <div class="dialog__actions">
            <BaseButton
                v-if="room"
                variant="secondary"
                :loading="processing"
                @click="emit('remove')"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>
