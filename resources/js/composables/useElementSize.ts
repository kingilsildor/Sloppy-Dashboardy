import type { Ref } from 'vue';
import { onUnmounted, ref, watch } from 'vue';

export type UseElementSizeReturn = {
    width: Ref<number>;
    height: Ref<number>;
};

export function useElementSize(
    element: Readonly<Ref<HTMLElement | null>>,
): UseElementSizeReturn {
    const width = ref(0);
    const height = ref(0);

    const observer = new ResizeObserver(([entry]) => {
        width.value = entry.contentRect.width;
        height.value = entry.contentRect.height;
    });

    watch(
        element,
        (current) => {
            observer.disconnect();

            if (current) {
                observer.observe(current);
            }
        },
        { immediate: true },
    );

    onUnmounted(() => observer.disconnect());

    return { width, height };
}
