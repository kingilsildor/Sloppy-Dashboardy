import type { Ref } from 'vue';
import { onUnmounted, ref } from 'vue';

export function useNow(): Ref<Date> {
    const now = ref(new Date());
    let timer: ReturnType<typeof setTimeout>;

    const tick = () => {
        now.value = new Date();
        timer = setTimeout(tick, 1000 - now.value.getMilliseconds());
    };

    tick();
    onUnmounted(() => clearTimeout(timer));

    return now;
}
