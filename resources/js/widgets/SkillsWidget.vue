<script setup lang="ts">
import { computed, ref, useTemplateRef, watch } from 'vue';
import SkillItem from '@/components/SkillItem.vue';
import SkillPracticeDialog from '@/components/SkillPracticeDialog.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index } from '@/routes/skills';
import { skills } from '@/routes/widgets';
import type { Skill, SkillOverview, Widget } from '@/types';

const ITEM_HEIGHT = 65;

const props = defineProps<{
    widget: Widget<'skills'>;
}>();

const { data, hasFailed, start } = usePolledJson<SkillOverview>(
    skills.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const list = useTemplateRef('list');
const { height } = useElementSize(list);
const practicedSkill = ref<Skill | null>(null);

const visibleSkills = computed(
    () =>
        data.value?.skills.slice(0, Math.floor(height.value / ITEM_HEIGHT)) ??
        [],
);
const hiddenCount = computed(
    () => (data.value?.skills.length ?? 0) - visibleSkills.value.length,
);
</script>

<template>
    <div class="skills-widget">
        <WidgetHeader
            :href="index.url()"
            :title="
                data?.profile.name
                    ? $t('widgets.skills.personalTitle', {
                          name: data.profile.name,
                      })
                    : $t('widgets.skills.title')
            "
            :link-text="
                hiddenCount > 0
                    ? $t('widgets.skills.more', hiddenCount)
                    : $t('widgets.skills.all')
            "
        />

        <p v-if="hasFailed" class="skills-widget__message">
            {{ $t('widgets.skills.failed') }}
        </p>

        <p v-else-if="!data" class="skills-widget__message">
            {{ $t('widgets.skills.loading') }}
        </p>

        <p v-else-if="data.skills.length === 0" class="skills-widget__message">
            {{ $t('skills.empty') }}
        </p>

        <ul v-else ref="list" class="skills-widget__list">
            <li v-for="skill in visibleSkills" :key="skill.id">
                <SkillItem :skill="skill" @practice="practicedSkill = skill" />
            </li>
        </ul>

        <SkillPracticeDialog
            v-if="practicedSkill && data"
            :skill="practicedSkill"
            :members="data.members"
            @close="practicedSkill = null"
            @practiced="start"
        />
    </div>
</template>

<style lang="scss">
.skills-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        margin: auto;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__list {
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }
}
</style>
