import type { Component } from 'vue';
import type { WidgetType } from '@/types';
import ClockSettingsForm from '@/widgets/ClockSettingsForm.vue';
import ClockWidget from '@/widgets/ClockWidget.vue';
import TasksWidget from '@/widgets/TasksWidget.vue';
import WeatherSettingsForm from '@/widgets/WeatherSettingsForm.vue';
import WeatherWidget from '@/widgets/WeatherWidget.vue';

type WidgetDefinition = {
    title: string;
    component: Component;
    settingsForm?: Component;
};

export const widgetRegistry: Record<WidgetType, WidgetDefinition> = {
    clock: {
        title: 'widgets.clock.title',
        component: ClockWidget,
        settingsForm: ClockSettingsForm,
    },
    weather: {
        title: 'widgets.weather.title',
        component: WeatherWidget,
        settingsForm: WeatherSettingsForm,
    },
    tasks: {
        title: 'widgets.tasks.title',
        component: TasksWidget,
    },
};
