import type { Ref } from 'vue';
import { onMounted, onUnmounted, watch } from 'vue';

const RING_INTERVAL = 1500;
const BEEPS = [0, 0.2, 0.4];

export function useRinging(isRinging: Ref<boolean>): void {
    const audio = new AudioContext();
    let timer: ReturnType<typeof setInterval> | undefined;

    const unlock = () => void audio.resume();

    const beep = (startsAt: number) => {
        const oscillator = audio.createOscillator();
        const volume = audio.createGain();

        oscillator.frequency.value = 880;
        volume.gain.setValueAtTime(0.0001, startsAt);
        volume.gain.exponentialRampToValueAtTime(0.4, startsAt + 0.01);
        volume.gain.exponentialRampToValueAtTime(0.0001, startsAt + 0.15);
        oscillator.connect(volume).connect(audio.destination);
        oscillator.start(startsAt);
        oscillator.stop(startsAt + 0.15);
    };

    const ring = () => {
        if (audio.state === 'running') {
            BEEPS.forEach((offset) => beep(audio.currentTime + offset));
        }
    };

    watch(
        isRinging,
        (rings) => {
            clearInterval(timer);

            if (rings) {
                ring();
                timer = setInterval(ring, RING_INTERVAL);
            }
        },
        { immediate: true },
    );

    onMounted(() => window.addEventListener('pointerdown', unlock, true));
    onUnmounted(() => {
        window.removeEventListener('pointerdown', unlock, true);
        clearInterval(timer);
        void audio.close();
    });
}
