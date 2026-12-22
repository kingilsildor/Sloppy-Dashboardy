<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

defineProps<{
    title: string;
}>();

const page = usePage();

const sections = [
    { title: 'settings.profile.title', url: editProfile.url() },
    { title: 'settings.security.title', url: editSecurity.url() },
    { title: 'settings.appearance.title', url: editAppearance.url() },
];

const isCurrent = (url: string) => page.url.split('?')[0] === url;
</script>

<template>
    <Head :title="$t(title)" />

    <div class="settings-layout">
        <h1>{{ $t('settings.title') }}</h1>

        <nav class="settings-layout__nav" :aria-label="$t('settings.title')">
            <Link
                v-for="section in sections"
                :key="section.url"
                :href="section.url"
                class="settings-layout__link"
                :class="{ 'is-active': isCurrent(section.url) }"
                :aria-current="isCurrent(section.url) ? 'page' : undefined"
            >
                {{ $t(section.title) }}
            </Link>
        </nav>

        <div class="settings-layout__panel">
            <h2>{{ $t(title) }}</h2>

            <slot />
        </div>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.settings-layout {
    display: grid;
    gap: 24px;
    max-width: 640px;

    &__nav {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    &__link {
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        color: var(--color-text-muted);
        font-weight: 500;
        text-decoration: none;

        @include mixins.focus-ring;

        @include mixins.hover {
            color: var(--color-text);
        }

        &.is-active {
            background: var(--color-surface);
            color: var(--color-text);
        }
    }

    &__panel {
        display: grid;
        gap: 24px;
        padding: 24px;
        border-radius: var(--radius-md);
        background: var(--color-surface);

        @include mixins.from-tablet {
            padding: 32px;
        }
    }

    &__form {
        display: grid;
        justify-items: start;
        gap: 20px;

        > .text-field {
            width: 100%;
        }
    }
}
</style>
