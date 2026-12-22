<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { House } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import { getInitials } from '@/composables/useInitials';
import { activate } from '@/routes/profile';
import type { Profile } from '@/types';

const props = defineProps<{
    profiles: Profile[];
    active: Profile;
}>();

const { t } = useI18n();

const getName = (profile: Profile) => profile.name ?? t('profiles.household');

const switchTo = (profile: Profile) => {
    if (profile.id === props.active.id) {
        return;
    }

    router.put(
        activate.url(),
        { user_id: profile.id },
        { preserveState: false },
    );
};
</script>

<template>
    <div
        class="profile-switcher"
        role="group"
        :aria-label="$t('profiles.label')"
    >
        <button
            v-for="profile in profiles"
            :key="profile.id ?? 'household'"
            type="button"
            class="profile-switcher__option"
            :class="{ 'is-active': profile.id === active.id }"
            :aria-pressed="profile.id === active.id"
            :aria-label="getName(profile)"
            @click="switchTo(profile)"
        >
            <span class="profile-switcher__avatar" aria-hidden="true">
                <House v-if="profile.id === null" :size="20" />
                <template v-else>{{ getInitials(getName(profile)) }}</template>
            </span>
            <span
                v-if="profile.id === active.id"
                class="profile-switcher__name"
            >
                {{ getName(profile) }}
            </span>
        </button>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.profile-switcher {
    display: flex;
    gap: 4px;

    &__option {
        display: flex;
        align-items: center;

        min-width: 45px;
        height: 45px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 25px;
        background: none;
        color: var(--color-text-muted);
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-surface);
        }

        &:active {
            background: var(--color-border);
        }

        &.is-active {
            border-color: var(--color-border);
            background: var(--color-surface);
            color: var(--color-text);
        }
    }

    &__avatar {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 45px;
        font-size: var(--text-sm);
        font-weight: 600;
    }

    &__name {
        max-width: 120px;
        padding-right: 16px;
        overflow: hidden;
        font-size: var(--text-sm);
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;

        @media (max-width: 699px) {
            display: none;
        }
    }
}
</style>
