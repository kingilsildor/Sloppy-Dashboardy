import type { Ref } from 'vue';
import { onUnmounted, ref, watch } from 'vue';

const ACTIVITY_EVENTS = ['pointerdown', 'pointermove', 'keydown', 'wheel'];

export type UseIdleReturn = {
    isIdle: Ref<boolean>;
    wake: () => void;
};

export function useIdle(delay: Ref<number | null>): UseIdleReturn {
    const isIdle = ref(false);
    let timer: ReturnType<typeof setTimeout> | undefined;

    const restart = () => {
        clearTimeout(timer);

        if (delay.value !== null && !isIdle.value) {
            timer = setTimeout(() => (isIdle.value = true), delay.value);
        }
    };

    const wake = () => {
        isIdle.value = false;
        restart();
    };

    const options = { capture: true, passive: true };

    ACTIVITY_EVENTS.forEach((event) =>
        window.addEventListener(event, restart, options),
    );
    watch(delay, wake, { immediate: true });

    onUnmounted(() => {
        clearTimeout(timer);
        ACTIVITY_EVENTS.forEach((event) =>
            window.removeEventListener(event, restart, options),
        );
    });

    return { isIdle, wake };
}
