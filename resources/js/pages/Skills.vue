<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { computed, ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import IconButton from '@/components/IconButton.vue';
import SkillForm from '@/components/SkillForm.vue';
import SkillItem from '@/components/SkillItem.vue';
import SkillPracticeDialog from '@/components/SkillPracticeDialog.vue';
import SkillPracticeItem from '@/components/SkillPracticeItem.vue';
import { useProfileName } from '@/composables/useProfileName';
import { destroy } from '@/routes/skills';
import type { Profile, Skill, SkillOverview } from '@/types';

const props = defineProps<{
    overviews: SkillOverview[];
}>();

usePoll(60_000);

const getProfileName = useProfileName();
const getKey = (profile: Profile) => String(profile.id ?? 'household');

const selectedKey = ref(getKey(props.overviews[0].profile));
const isAdding = ref(false);
const practicedSkill = ref<Skill | null>(null);
const editedSkill = ref<Skill | null>(null);
const removedSkill = ref<Skill | null>(null);
const isRemoving = ref(false);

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

const confirmRemoval = () => {
    removedSkill.value = editedSkill.value;
    editedSkill.value = null;
};

const removeSkill = (skill: Skill) =>
    router.delete(destroy.url(skill.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isRemoving.value = true),
        onFinish: () => {
            isRemoving.value = false;
            removedSkill.value = null;
        },
    });
</script>

<template>
    <Head :title="$t('skills.title')" />

    <h1 class="visually-hidden">{{ $t('skills.title') }}</h1>

    <Teleport to="#app-header-actions" defer>
        <BaseButton @click="isAdding = true">{{ $t('skills.add') }}</BaseButton>
    </Teleport>

    <div class="skills-page">
        <ChoiceGroup
            v-model="selectedKey"
            name="profile"
            :legend="$t('skills.whose')"
            :options="options"
            class="skills-page__profiles"
        />

        <section class="skills-page__panel">
            <h2>{{ $t('skills.title') }}</h2>

            <p v-if="overview.skills.length === 0" class="skills-page__empty">
                {{ $t('skills.empty') }}
            </p>

            <ul v-else class="skills-page__list">
                <li
                    v-for="skill in overview.skills"
                    :key="skill.id"
                    class="skills-page__row"
                >
                    <SkillItem
                        :skill="skill"
                        with-total
                        @practice="practicedSkill = skill"
                    />
                    <IconButton
                        :label="$t('skills.editSkill', { skill: skill.name })"
                        @click="editedSkill = skill"
                    >
                        <Pencil :size="20" />
                    </IconButton>
                </li>
            </ul>
        </section>

        <section class="skills-page__panel">
            <h2>{{ $t('skills.recent') }}</h2>

            <p
                v-if="overview.practices.length === 0"
                class="skills-page__empty"
            >
                {{ $t('skills.noPractices') }}
            </p>

            <ul v-else class="skills-page__list">
                <li v-for="practice in overview.practices" :key="practice.id">
                    <SkillPracticeItem :practice="practice" />
                </li>
            </ul>
        </section>

        <SkillPracticeDialog
            v-if="practicedSkill"
            :skill="practicedSkill"
            :members="overview.members"
            @close="practicedSkill = null"
        />

        <BaseDialog
            v-model:open="isAdding"
            :title="$t('skills.add')"
            :description="getProfileName(overview.profile)"
        >
            <SkillForm :profile="overview.profile" @saved="isAdding = false" />
        </BaseDialog>

        <BaseDialog
            v-if="editedSkill"
            :open="true"
            :title="$t('skills.edit')"
            @update:open="editedSkill = null"
        >
            <SkillForm
                :profile="overview.profile"
                :skill="editedSkill"
                @saved="editedSkill = null"
                @remove="confirmRemoval"
            />
        </BaseDialog>

        <BaseDialog
            v-if="removedSkill"
            :open="true"
            :title="$t('skills.removeTitle', { skill: removedSkill.name })"
            :description="$t('skills.removeDescription')"
            @update:open="removedSkill = null"
        >
            <div class="dialog__actions">
                <BaseButton variant="secondary" @click="removedSkill = null">
                    {{ $t('common.cancel') }}
                </BaseButton>
                <BaseButton
                    variant="danger"
                    :loading="isRemoving"
                    @click="removeSkill(removedSkill)"
                >
                    {{ $t('common.delete') }}
                </BaseButton>
            </div>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.skills-page {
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
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__row {
        display: flex;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }
}
</style>
