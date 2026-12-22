<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import AchievementList from '@/components/AchievementList.vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import GoalForm from '@/components/GoalForm.vue';
import GoalItem from '@/components/GoalItem.vue';
import IconButton from '@/components/IconButton.vue';
import { useProfileName } from '@/composables/useProfileName';
import { destroy } from '@/routes/goals';
import type { Goal, GoalOverview, Profile } from '@/types';

const props = defineProps<{
    overviews: GoalOverview[];
}>();

usePoll(60_000);

const getProfileName = useProfileName();
const getKey = (profile: Profile) => String(profile.id ?? 'household');

const selectedKey = ref(getKey(props.overviews[0].profile));
const isAdding = ref(false);

const options = computed(() =>
    props.overviews.map(({ profile }) => ({
        value: getKey(profile),
        label: getProfileName(profile),
    })),
);
const overview = computed(
    () =>
        props.overviews.find(
            ({ profile }) => getKey(profile) === selectedKey.value,
        ) ?? props.overviews[0],
);

const removeGoal = (goal: Goal) =>
    router.delete(destroy.url(goal.id), {
        preserveScroll: true,
        preserveState: true,
    });
</script>

<template>
    <Head :title="$t('goals.title')" />

    <h1 class="visually-hidden">{{ $t('goals.title') }}</h1>

    <Teleport to="#app-header-actions" defer>
        <BaseButton @click="isAdding = true">{{ $t('goals.add') }}</BaseButton>
    </Teleport>

    <div class="goals-page">
        <ChoiceGroup
            v-model="selectedKey"
            name="profile"
            :legend="$t('goals.whose')"
            :options="options"
            class="goals-page__profiles"
        />

        <section class="goals-page__panel">
            <h2>{{ $t('goals.title') }}</h2>

            <p v-if="overview.goals.length === 0" class="goals-page__empty">
                {{ $t('goals.empty') }}
            </p>

            <ul v-else class="goals-page__list">
                <li
                    v-for="goal in overview.goals"
                    :key="goal.id"
                    class="goals-page__row"
                >
                    <GoalItem :goal="goal" class="goals-page__goal" />
                    <IconButton
                        :label="$t('goals.remove', { goal: goal.title })"
                        @click="removeGoal(goal)"
                    >
                        <Trash2 :size="20" />
                    </IconButton>
                </li>
            </ul>
        </section>

        <section class="goals-page__panel">
            <h2>{{ $t('goals.achievementsTitle') }}</h2>
            <AchievementList :achievements="overview.achievements" />
        </section>

        <BaseDialog
            v-model:open="isAdding"
            :title="$t('goals.add')"
            :description="getProfileName(overview.profile)"
        >
            <GoalForm :profile="overview.profile" @saved="isAdding = false" />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.goals-page {
    display: grid;
    align-items: start;
    gap: 16px;

    @media (min-width: 900px) {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    &__profiles {
        grid-column: 1 / -1;
    }

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        min-width: 0;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);
    }

    &__empty {
        color: var(--color-text-muted);
    }

    &__list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__row {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    &__goal {
        flex-grow: 1;
    }
}
</style>
