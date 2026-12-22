<script setup lang="ts">
import { computed, onMounted, onUnmounted } from 'vue';
import ClockFace from '@/components/ClockFace.vue';
import { useIdle } from '@/composables/useIdle';
import { useNow } from '@/composables/useNow';
import { useScreensaverDelay } from '@/composables/useScreensaverDelay';

const MINUTE = 60_000;
const OFFSETS = [
    [0, 0],
    [4, -5],
    [-4, 5],
    [-4, -5],
    [4, 5],
];

const selectedDelay = useScreensaverDelay();
const delay = computed(() =>
    selectedDelay.value === 'off' ? null : Number(selectedDelay.value) * MINUTE,
);
const { isIdle, wake } = useIdle(delay);

const now = useNow();
const shift = computed(() => {
    const minute = Math.floor(now.value.getTime() / MINUTE);
    const [x, y] = OFFSETS[minute % OFFSETS.length];

    return `translate(${x}%, ${y}%)`;
});

const wakeWithKeyboard = (event: KeyboardEvent) => {
    if (isIdle.value) {
        event.preventDefault();
        event.stopPropagation();
        wake();
    }
};

onMounted(() => window.addEventListener('keydown', wakeWithKeyboard, true));
onUnmounted(() =>
    window.removeEventListener('keydown', wakeWithKeyboard, true),
);
</script>

<template>
    <Teleport to="body">
        <div
            v-if="isIdle"
            class="screen-saver"
            role="button"
            :aria-label="$t('screensaver.wake')"
            @pointerdown.stop
            @click.stop="wake"
        >
            <div class="screen-saver__clock" :style="{ transform: shift }">
                <ClockFace />
            </div>
        </div>
    </Teleport>
</template>

<style lang="scss">
.screen-saver {
    --color-text: #edf3ef;
    --color-text-muted: #a3b1a9;

    position: fixed;
    inset: 0;
    z-index: 100;
    background: #000000;
    color: var(--color-text);
    cursor: none;
    pointer-events: auto;
    user-select: none;

    &__clock {
        height: 100%;
        container: widget / size;
    }
}
</style>
