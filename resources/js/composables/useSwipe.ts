import type { Ref } from 'vue';
import { onMounted, onUnmounted } from 'vue';

const MIN_DISTANCE = 80;

export function useSwipe(
    element: Readonly<Ref<HTMLElement | null>>,
    onSwipe: (direction: 1 | -1) => void,
): void {
    let start: { id: number; x: number; y: number } | null = null;

    const begin = ({
        pointerId,
        pointerType,
        clientX,
        clientY,
    }: PointerEvent) => {
        start =
            pointerType === 'mouse'
                ? null
                : { id: pointerId, x: clientX, y: clientY };
    };

    const end = ({ pointerId, clientX, clientY }: PointerEvent) => {
        if (start?.id !== pointerId) {
            return;
        }

        const distance = clientX - start.x;
        const drift = Math.abs(clientY - start.y);
        start = null;

        if (
            Math.abs(distance) >= MIN_DISTANCE &&
            Math.abs(distance) > drift * 2
        ) {
            onSwipe(distance < 0 ? 1 : -1);
        }
    };

    const cancel = () => (start = null);

    onMounted(() => {
        element.value?.addEventListener('pointerdown', begin);
        window.addEventListener('pointerup', end);
        window.addEventListener('pointercancel', cancel);
    });
    onUnmounted(() => {
        window.removeEventListener('pointerup', end);
        window.removeEventListener('pointercancel', cancel);
    });
}
