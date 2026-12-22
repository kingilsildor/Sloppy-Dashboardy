<?php

namespace App\Enums;

use Illuminate\Contracts\Validation\ValidationRule;

enum WidgetType: string
{
    case Clock = 'clock';
    case Weather = 'weather';
    case Tasks = 'tasks';
    case Todos = 'todos';
    case Quote = 'quote';
    case Timers = 'timers';
    case Plants = 'plants';
    case Points = 'points';
    case Goals = 'goals';
    case Rooms = 'rooms';
    case Recipe = 'recipe';
    case Accidents = 'accidents';
    case Facts = 'facts';
    case News = 'news';
    case Agenda = 'agenda';
    case Waste = 'waste';
    case Music = 'music';
    case Skills = 'skills';
    case Transit = 'transit';
    case Plex = 'plex';
    case Server = 'server';

    /**
     * @return array{w: int, h: int, minW: int, minH: int}
     */
    public function size(): array
    {
        return match ($this) {
            self::Clock => ['w' => 5, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Weather => ['w' => 7, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Tasks => ['w' => 6, 'h' => 3, 'minW' => 4, 'minH' => 3],
            self::Todos => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Quote => ['w' => 4, 'h' => 2, 'minW' => 3, 'minH' => 2],
            self::Timers => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 3],
            self::Plants => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Points => ['w' => 3, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Goals => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Rooms => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Recipe => ['w' => 4, 'h' => 2, 'minW' => 4, 'minH' => 2],
            self::Accidents => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Facts => ['w' => 4, 'h' => 3, 'minW' => 4, 'minH' => 2],
            self::News => ['w' => 5, 'h' => 3, 'minW' => 4, 'minH' => 2],
            self::Agenda => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Waste => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Music => ['w' => 6, 'h' => 4, 'minW' => 4, 'minH' => 3],
            self::Skills => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Server => ['w' => 8, 'h' => 3, 'minW' => 6, 'minH' => 3],
            self::Plex => ['w' => 4, 'h' => 3, 'minW' => 3, 'minH' => 2],
            self::Transit => ['w' => 5, 'h' => 3, 'minW' => 4, 'minH' => 3],
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function defaultSettings(): array
    {
        return match ($this) {
            self::Clock => ['showSeconds' => false],
            self::Weather => ['location' => null],
            self::Transit => ['place' => config('app.home_place'), 'destination' => null],
            self::Plex => ['kinds' => array_column(MediaKind::cases(), 'value')],
            self::News => ['sources' => [NewsSource::Nos->value]],
            self::Quote, self::Timers, self::Plants, self::Points, self::Rooms, self::Recipe, self::Facts, self::Waste, self::Music, self::Server => [],
            self::Tasks, self::Todos, self::Goals, self::Accidents, self::Agenda, self::Skills => ['shared' => false],
        };
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function settingsRules(): array
    {
        return match ($this) {
            self::Clock => [
                'settings' => ['required', 'array:showSeconds'],
                'settings.showSeconds' => ['required', 'boolean'],
            ],
            self::Weather => [
                'settings' => ['required', 'array:location'],
                'settings.location' => ['required', 'array:name,latitude,longitude'],
                'settings.location.name' => ['required', 'string', 'max:255'],
                'settings.location.latitude' => ['required', 'numeric', 'between:-90,90'],
                'settings.location.longitude' => ['required', 'numeric', 'between:-180,180'],
            ],
            self::Transit => [
                'settings' => ['required', 'array:place,destination'],
                'settings.place' => ['required', 'array:name,latitude,longitude'],
                'settings.place.name' => ['required_with:settings.place', 'string', 'max:255'],
                'settings.place.latitude' => ['required_with:settings.place', 'numeric', 'between:-90,90'],
                'settings.place.longitude' => ['required_with:settings.place', 'numeric', 'between:-180,180'],
                'settings.destination' => ['present', 'nullable', 'array:name,latitude,longitude'],
                'settings.destination.name' => ['required_with:settings.destination', 'string', 'max:255'],
                'settings.destination.latitude' => ['required_with:settings.destination', 'numeric', 'between:-90,90'],
                'settings.destination.longitude' => ['required_with:settings.destination', 'numeric', 'between:-180,180'],
            ],
            self::Plex => [
                'settings' => ['required', 'array:kinds'],
                'settings.kinds' => ['required', 'array', 'min:1'],
                'settings.kinds.*' => ['required', 'distinct', 'in:'.implode(',', array_column(MediaKind::cases(), 'value'))],
            ],
            self::News => [
                'settings' => ['required', 'array:sources'],
                'settings.sources' => ['required', 'array', 'min:1'],
                'settings.sources.*' => ['required', 'distinct', 'in:'.implode(',', array_column(NewsSource::cases(), 'value'))],
            ],
            self::Quote, self::Timers, self::Plants, self::Points, self::Rooms, self::Recipe, self::Facts, self::Waste, self::Music, self::Server => [
                'settings' => ['present', 'array', 'size:0'],
            ],
            self::Tasks, self::Todos, self::Goals, self::Accidents, self::Agenda, self::Skills => [
                'settings' => ['required', 'array:shared'],
                'settings.shared' => ['required', 'boolean'],
            ],
        };
    }
}
