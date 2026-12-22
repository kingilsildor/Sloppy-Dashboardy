import type { Ref } from 'vue';
import { onMounted, onUnmounted, ref, watch } from 'vue';

const MIN_ROW_HEIGHT = 60;

const isTyping = () => document.activeElement instanceof HTMLInputElement;

export function useFittedRowHeight(
    element: Readonly<Ref<HTMLElement | null>>,
    rows: number,
    gap: number,
    getBottomSpace: () => number,
): Ref<number> {
    const rowHeight = ref(MIN_ROW_HEIGHT);

    const update = () => {
        if (!element.value || isTyping()) {
            return;
        }

        const top = element.value.getBoundingClientRect().top + window.scrollY;
        const available = window.innerHeight - top - getBottomSpace();

        rowHeight.value = Math.max(
            MIN_ROW_HEIGHT,
            Math.floor((available - (rows - 1) * gap) / rows),
        );
    };

    onMounted(() => {
        update();
        window.addEventListener('resize', update);
    });
    watch(getBottomSpace, update);
    onUnmounted(() => window.removeEventListener('resize', update));

    return rowHeight;
}
