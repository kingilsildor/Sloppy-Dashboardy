import {
    BusFront,
    Ship,
    TrainFront,
    TrainFrontTunnel,
    TramFront,
} from '@lucide/vue';
import type { Component } from 'vue';
import type { TransitMode } from '@/types';

export const transitModeIcons: Record<TransitMode, Component> = {
    bus: BusFront,
    tram: TramFront,
    metro: TrainFrontTunnel,
    train: TrainFront,
    ferry: Ship,
};
