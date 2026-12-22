import type { Ref } from 'vue';
import { onUnmounted, ref } from 'vue';

export function useMediaQuery(query: string): Ref<boolean> {
    const mediaQuery = window.matchMedia(query);
    const matches = ref(mediaQuery.matches);
    const update = () => (matches.value = mediaQuery.matches);

    mediaQuery.addEventListener('change', update);
    onUnmounted(() => mediaQuery.removeEventListener('change', update));

    return matches;
}
