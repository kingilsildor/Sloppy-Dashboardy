import type { WritableComputedRef } from 'vue';
import { computed, reactive } from 'vue';
import type { Profile } from '@/types';

const openScreens = reactive<Record<string, number>>({});

export function useOpenScreen(
    getProfile: () => Profile,
): WritableComputedRef<number> {
    const key = computed(() => String(getProfile().id ?? 'household'));

    return computed({
        get: () => openScreens[key.value] ?? 0,
        set: (screen) => (openScreens[key.value] = screen),
    });
}
