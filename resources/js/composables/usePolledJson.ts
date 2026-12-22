import type { Ref, ShallowRef } from 'vue';
import { onUnmounted, ref, shallowRef } from 'vue';
import { getJson } from '@/http';

const RETRY_DELAY = 60_000;

export type UsePolledJsonReturn<Data> = {
    data: ShallowRef<Data | null>;
    hasFailed: Ref<boolean>;
    start: () => Promise<void>;
};

export function usePolledJson<Data>(
    url: string,
    refreshDelay: number,
): UsePolledJsonReturn<Data> {
    const data = shallowRef<Data | null>(null);
    const hasFailed = ref(false);
    let timer: ReturnType<typeof setTimeout> | undefined;
    let latestRequest = 0;

    const start = async () => {
        const request = ++latestRequest;
        clearTimeout(timer);

        const result = await getJson<Data>(url).catch(() => null);

        if (request !== latestRequest) {
            return;
        }

        data.value = result;
        hasFailed.value = result === null;
        timer = setTimeout(
            () => void start(),
            result === null ? RETRY_DELAY : refreshDelay,
        );
    };

    onUnmounted(() => {
        latestRequest++;
        clearTimeout(timer);
    });

    return { data, hasFailed, start };
}
