import type { NewsSource } from '@/types/news';
import type { MediaKind } from '@/types/plex';
import type { TransitPlace } from '@/types/transit';

export type ClockSettings = {
    showSeconds: boolean;
};

export type WeatherLocation = {
    name: string;
    latitude: number;
    longitude: number;
};

export type WeatherSettings = {
    location: WeatherLocation | null;
};

export type NewsSettings = {
    sources: NewsSource[];
};

export type TransitSettings = {
    place: TransitPlace | null;
    destination: TransitPlace | null;
};

export type PlexSettings = {
    kinds: MediaKind[];
};

export type ScopeSettings = {
    shared: boolean;
};

export type WidgetSettings = {
    clock: ClockSettings;
    weather: WeatherSettings;
    tasks: ScopeSettings;
    todos: ScopeSettings;
    quote: never[];
    timers: never[];
    plants: never[];
    points: never[];
    goals: ScopeSettings;
    rooms: never[];
    recipe: never[];
    accidents: ScopeSettings;
    facts: never[];
    news: NewsSettings;
    agenda: ScopeSettings;
    waste: never[];
    music: never[];
    skills: ScopeSettings;
    transit: TransitSettings;
    plex: PlexSettings;
    server: never[];
};

export type WidgetType = keyof WidgetSettings;

export type WidgetPosition = {
    x: number;
    y: number;
    w: number;
    h: number;
};

export type Widget<Type extends WidgetType = WidgetType> = WidgetPosition & {
    id: number;
    type: Type;
    screen: number;
    settings: WidgetSettings[Type];
    minW: number;
    minH: number;
};

export type Forecast = {
    current: {
        temperature: number;
        feelsLike: number;
        windSpeed: number;
        code: number;
        isDay: boolean;
    };
    days: {
        date: string;
        code: number;
        min: number;
        max: number;
        rainChance: number | null;
    }[];
};
