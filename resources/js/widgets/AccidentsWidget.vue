<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import { usePolledJson } from '@/composables/usePolledJson';
import { useProfileName } from '@/composables/useProfileName';
import { accidents } from '@/routes/widgets';
import { store } from '@/routes/widgets/accidents';
import type { AccidentCounter, Widget } from '@/types';

const props = defineProps<{
    widget: Widget<'accidents'>;
}>();

const { data, hasFailed, start } = usePolledJson<AccidentCounter>(
    accidents.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const getProfileName = useProfileName();
const isConfirming = ref(false);
const isSaving = ref(false);

const reset = () =>
    router.post(
        store.url(props.widget.id),
        {},
        {
            preserveScroll: true,
            preserveState: true,
            onStart: () => (isSaving.value = true),
            onSuccess: () => void start(),
            onFinish: () => {
                isSaving.value = false;
                isConfirming.value = false;
            },
        },
    );
</script>

<template>
    <div class="accidents-widget">
        <p v-if="hasFailed" class="accidents-widget__message">
            {{ $t('widgets.accidents.failed') }}
        </p>

        <p v-else-if="!data" class="accidents-widget__message">
            {{ $t('widgets.accidents.loading') }}
        </p>

        <template v-else-if="data.days === null">
            <p class="accidents-widget__message">
                {{ $t('widgets.accidents.empty') }}
            </p>
            <BaseButton :loading="isSaving" @click="reset">
                {{ $t('widgets.accidents.start') }}
            </BaseButton>
        </template>

        <template v-else>
            <p class="accidents-widget__counter">
                <strong class="accidents-widget__number">
                    {{ data.days }}
                </strong>
                {{ $t('widgets.accidents.days', data.days) }}
            </p>
            <div class="accidents-widget__footer">
                <p class="accidents-widget__details">
                    <span class="accidents-widget__detail">
                        {{
                            $t('widgets.accidents.record', {
                                record: data.record,
                            })
                        }}
                    </span>
                    <span class="accidents-widget__detail">
                        {{ getProfileName(data.profile) }}
                    </span>
                </p>
                <BaseButton
                    v-if="data.days > 0"
                    variant="secondary"
                    @click="isConfirming = true"
                >
                    {{ $t('widgets.accidents.reset') }}
                </BaseButton>
            </div>
        </template>

        <BaseDialog
            v-model:open="isConfirming"
            :title="$t('widgets.accidents.confirmTitle')"
            :description="$t('widgets.accidents.confirmDescription')"
        >
            <div class="dialog__actions">
                <BaseButton variant="secondary" @click="isConfirming = false">
                    {{ $t('common.cancel') }}
                </BaseButton>
                <BaseButton variant="danger" :loading="isSaving" @click="reset">
                    {{ $t('widgets.accidents.confirm') }}
                </BaseButton>
            </div>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.accidents-widget {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 100%;
    text-align: center;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        color: var(--color-text-muted);
    }

    &__counter {
        margin: auto;
        line-height: 1.3;
    }

    &__number {
        display: block;
        color: var(--color-accent);
        font-size: clamp(2rem, 35cqh, 7rem);
        font-variant-numeric: tabular-nums;
        line-height: 1;
    }

    &__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-height: 45px;
    }

    &__details {
        flex-grow: 1;
        min-width: 0;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        line-height: 1.3;
        text-align: left;
    }

    &__detail {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
