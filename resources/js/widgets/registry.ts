import type { Component } from 'vue';
import type { WidgetType } from '@/types';
import AccidentsWidget from '@/widgets/AccidentsWidget.vue';
import AgendaWidget from '@/widgets/AgendaWidget.vue';
import ClockSettingsForm from '@/widgets/ClockSettingsForm.vue';
import ClockWidget from '@/widgets/ClockWidget.vue';
import FactsWidget from '@/widgets/FactsWidget.vue';
import GoalsWidget from '@/widgets/GoalsWidget.vue';
import MusicWidget from '@/widgets/MusicWidget.vue';
import NewsSettingsForm from '@/widgets/NewsSettingsForm.vue';
import NewsWidget from '@/widgets/NewsWidget.vue';
import PlantsWidget from '@/widgets/PlantsWidget.vue';
import PlexSettingsForm from '@/widgets/PlexSettingsForm.vue';
import PlexWidget from '@/widgets/PlexWidget.vue';
import PointsWidget from '@/widgets/PointsWidget.vue';
import QuoteWidget from '@/widgets/QuoteWidget.vue';
import RecipeWidget from '@/widgets/RecipeWidget.vue';
import RoomsWidget from '@/widgets/RoomsWidget.vue';
import ServerWidget from '@/widgets/ServerWidget.vue';
import SkillsWidget from '@/widgets/SkillsWidget.vue';
import TasksWidget from '@/widgets/TasksWidget.vue';
import TimersWidget from '@/widgets/TimersWidget.vue';
import ScopeSettingsForm from '@/widgets/ScopeSettingsForm.vue';
import TodosWidget from '@/widgets/TodosWidget.vue';
import TransitSettingsForm from '@/widgets/TransitSettingsForm.vue';
import TransitWidget from '@/widgets/TransitWidget.vue';
import WasteWidget from '@/widgets/WasteWidget.vue';
import WeatherSettingsForm from '@/widgets/WeatherSettingsForm.vue';
import WeatherWidget from '@/widgets/WeatherWidget.vue';

type WidgetDefinition = {
    title: string;
    component: Component;
    settingsForm?: Component;
    onlyChoosesProfile?: boolean;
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
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
    agenda: {
        title: 'widgets.agenda.title',
        component: AgendaWidget,
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
    server: {
        title: 'widgets.server.title',
        component: ServerWidget,
    },
    plex: {
        title: 'widgets.plex.title',
        component: PlexWidget,
        settingsForm: PlexSettingsForm,
    },
    transit: {
        title: 'widgets.transit.title',
        component: TransitWidget,
        settingsForm: TransitSettingsForm,
    },
    waste: {
        title: 'widgets.waste.title',
        component: WasteWidget,
    },
    music: {
        title: 'widgets.music.title',
        component: MusicWidget,
    },
    rooms: {
        title: 'widgets.rooms.title',
        component: RoomsWidget,
    },
    todos: {
        title: 'widgets.todos.title',
        component: TodosWidget,
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
    recipe: {
        title: 'widgets.recipe.title',
        component: RecipeWidget,
    },
    accidents: {
        title: 'widgets.accidents.title',
        component: AccidentsWidget,
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
    facts: {
        title: 'widgets.facts.title',
        component: FactsWidget,
    },
    news: {
        title: 'widgets.news.title',
        component: NewsWidget,
        settingsForm: NewsSettingsForm,
    },
    quote: {
        title: 'widgets.quote.title',
        component: QuoteWidget,
    },
    timers: {
        title: 'widgets.timers.title',
        component: TimersWidget,
    },
    plants: {
        title: 'widgets.plants.title',
        component: PlantsWidget,
    },
    points: {
        title: 'widgets.points.title',
        component: PointsWidget,
    },
    goals: {
        title: 'widgets.goals.title',
        component: GoalsWidget,
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
    skills: {
        title: 'widgets.skills.title',
        component: SkillsWidget,
        settingsForm: ScopeSettingsForm,
        onlyChoosesProfile: true,
    },
};
