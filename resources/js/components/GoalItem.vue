<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Check, Trophy } from '@lucide/vue';
import { computed } from 'vue';
import IconButton from '@/components/IconButton.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { update } from '@/routes/goals';
import type { Goal } from '@/types';

const props = defineProps<{
    goal: Goal;
}>();

const emit = defineEmits<{
    changed: [];
}>();

const dateLocale = useDateLocale();

const reachedOn = computed(() =>
    props.goal.reachedAt
        ? new Date(props.goal.reachedAt).toLocaleDateString(dateLocale.value, {
              day: 'numeric',
              month: 'long',
          })
        : null,
);

const toggle = () =>
    router.patch(
        update.url(props.goal.id),
        { is_reached: !props.goal.reachedAt },
        {
            preserveScroll: true,
            preserveState: true,
            showProgress: false,
            onSuccess: () => emit('changed'),
        },
    );
</script>

<template>
    <div class="goal-item" :class="{ 'is-reached': goal.reachedAt }">
        <IconButton
            v-if="goal.targetPoints === null"
            :label="
                $t(goal.reachedAt ? 'goals.reopen' : 'goals.reach', {
                    goal: goal.title,
                })
            "
            @click="toggle"
        >
            <span class="goal-item__check">
                <Check v-if="goal.reachedAt" :size="20" />
            </span>
        </IconButton>
        <span v-else class="goal-item__trophy">
            <Trophy :size="25" aria-hidden="true" />
        </span>

        <div class="goal-item__text">
            <p class="goal-item__title">{{ goal.title }}</p>
            <p v-if="reachedOn" class="goal-item__details">
                {{ $t('goals.reachedOn', { date: reachedOn }) }}
            </p>
            <template v-else-if="goal.targetPoints !== null">
                <progress
                    class="goal-item__progress"
                    :value="goal.points"
                    :max="goal.targetPoints"
                    :aria-label="goal.title"
                />
                <p class="goal-item__details">
                    {{
                        $t('goals.progress', {
                            points: goal.points,
                            target: goal.targetPoints,
                        })
                    }}
                </p>
            </template>
        </div>
    </div>
</template>

<style lang="scss">
.goal-item {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    height: 65px;

    &__check {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        border: 2px solid var(--color-accent);
        border-radius: 50%;
        color: var(--color-accent);
    }

    &__trophy {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 45px;
        color: var(--color-text-muted);

        .is-reached & {
            color: var(--color-accent);
        }
    }

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__title {
        overflow: hidden;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__progress {
        display: block;
        width: 100%;
        height: 6px;
        margin: 4px 0;
        accent-color: var(--color-accent);
    }
}
</style>
