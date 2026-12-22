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

export type TodosSettings = {
    shared: boolean;
};

export type WidgetSettings = {
    clock: ClockSettings;
    weather: WeatherSettings;
    tasks: never[];
    todos: TodosSettings;
    quote: never[];
    timers: never[];
    plants: never[];
    points: never[];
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
