import type { Ref } from 'vue';
import { ref, watch } from 'vue';

export const screensaverDelays = ['off', '5', '15', '60'] as const;

export type ScreensaverDelay = (typeof screensaverDelays)[number];

const STORAGE_KEY = 'screensaver-delay';

const storedDelay = screensaverDelays.find(
    (value) => value === localStorage.getItem(STORAGE_KEY),
);

const delay = ref<ScreensaverDelay>(storedDelay ?? '15');

watch(delay, (value) => localStorage.setItem(STORAGE_KEY, value));

export function useScreensaverDelay(): Ref<ScreensaverDelay> {
    return delay;
}
