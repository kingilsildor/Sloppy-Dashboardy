<script setup lang="ts">
import { Head, usePoll } from '@inertiajs/vue3';
import type { Score } from '@/types';

defineProps<{
    scores: Score[];
}>();

usePoll(60_000);
</script>

<template>
    <Head :title="$t('points.title')" />

    <h1 class="visually-hidden">{{ $t('points.title') }}</h1>

    <div class="points-page">
        <section
            v-for="score in scores"
            :key="score.id"
            class="points-page__panel"
        >
            <h2 class="points-page__name">{{ score.name }}</h2>
            <p class="points-page__week">
                <strong class="points-page__number">{{ score.week }}</strong>
                {{ $t('points.thisWeek') }}
            </p>
            <dl class="points-page__details">
                <dt>{{ $t('points.thisMonth') }}</dt>
                <dd>{{ score.month }}</dd>
                <dt>{{ $t('points.total') }}</dt>
                <dd>{{ score.total }}</dd>
            </dl>
        </section>
    </div>

    <p class="points-page__explanation">{{ $t('points.explanation') }}</p>
</template>

<style lang="scss">
.points-page {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr));
    gap: 16px;

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);
    }

    &__name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__week {
        color: var(--color-text-muted);
    }

    &__number {
        display: block;
        color: var(--color-accent);
        font-size: 3rem;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
    }

    &__details {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 4px 12px;
        margin: 0;

        dd {
            margin: 0;
            font-weight: 600;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
    }

    &__explanation {
        margin-top: 16px;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
