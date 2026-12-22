import {
    Cloud,
    CloudDrizzle,
    CloudFog,
    CloudLightning,
    CloudMoon,
    CloudRain,
    CloudSnow,
    CloudSun,
    Moon,
    Sun,
} from '@lucide/vue';
import type { Component } from 'vue';

type WeatherCondition = {
    label: string;
    icon: Component;
    nightIcon?: Component;
};

const clear = { label: 'clear', icon: Sun, nightIcon: Moon };
const partlyCloudy = {
    label: 'partlyCloudy',
    icon: CloudSun,
    nightIcon: CloudMoon,
};
const cloudy = { label: 'cloudy', icon: Cloud };
const fog = { label: 'fog', icon: CloudFog };
const drizzle = { label: 'drizzle', icon: CloudDrizzle };
const freezingRain = { label: 'freezingRain', icon: CloudRain };
const rain = { label: 'rain', icon: CloudRain };
const showers = { label: 'showers', icon: CloudRain };
const snow = { label: 'snow', icon: CloudSnow };
const thunderstorm = { label: 'thunderstorm', icon: CloudLightning };

const conditionsByCode: Record<number, WeatherCondition> = {
    0: clear,
    1: partlyCloudy,
    2: partlyCloudy,
    3: cloudy,
    45: fog,
    48: fog,
    51: drizzle,
    53: drizzle,
    55: drizzle,
    56: freezingRain,
    57: freezingRain,
    61: rain,
    63: rain,
    65: rain,
    66: freezingRain,
    67: freezingRain,
    71: snow,
    73: snow,
    75: snow,
    77: snow,
    80: showers,
    81: showers,
    82: showers,
    85: snow,
    86: snow,
    95: thunderstorm,
    96: thunderstorm,
    99: thunderstorm,
};

export function getWeatherCondition(code: number, isDay = true) {
    const condition: WeatherCondition = conditionsByCode[code] ?? {
        label: 'unknown',
        icon: Cloud,
    };

    return {
        label: `widgets.weather.conditions.${condition.label}`,
        icon: isDay ? condition.icon : (condition.nightIcon ?? condition.icon),
    };
}
