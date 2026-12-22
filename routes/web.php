<?php

use App\Http\Controllers\AccidentController;
use App\Http\Controllers\ActiveProfileController;
use App\Http\Controllers\AlarmController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\PlexController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SkillPracticeController;
use App\Http\Controllers\TaskCompletionController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimerController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TransitController;
use App\Http\Controllers\WasteController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::put('profile/active', ActiveProfileController::class)->name('profile.activate');

    Route::put('widgets/layout', [WidgetController::class, 'layout'])->name('widgets.layout');
    Route::post('widgets', [WidgetController::class, 'store'])->name('widgets.store');
    Route::patch('widgets/{widget}', [WidgetController::class, 'update'])->whereNumber('widget')->name('widgets.update');
    Route::put('widgets/{widget}/screen', [WidgetController::class, 'move'])->whereNumber('widget')->name('widgets.move');
    Route::delete('widgets/{widget}', [WidgetController::class, 'destroy'])->whereNumber('widget')->name('widgets.destroy');

    Route::get('widgets/{widget}/weather', [WeatherController::class, 'show'])->whereNumber('widget')->name('widgets.weather');
    Route::get('weather/places', [WeatherController::class, 'places'])->middleware('throttle:60,1')->name('weather.places');

    Route::get('widgets/{widget}/transit', [TransitController::class, 'show'])->whereNumber('widget')->name('widgets.transit');
    Route::get('transit/places', [TransitController::class, 'places'])->middleware('throttle:60,1')->name('transit.places');

    Route::get('widgets/{widget}/todos', [TodoController::class, 'widget'])->whereNumber('widget')->name('widgets.todos');
    Route::get('todos', [TodoController::class, 'index'])->name('todos.index');
    Route::post('todos', [TodoController::class, 'store'])->name('todos.store');

    Route::get('timers', [TimerController::class, 'index'])->name('timers.index');
    Route::post('timers', [TimerController::class, 'store'])->name('timers.store');
    Route::post('alarms', [AlarmController::class, 'store'])->name('alarms.store');
    Route::get('plants', [PlantController::class, 'index'])->name('plants.index');
    Route::get('plants/list', [PlantController::class, 'list'])->name('plants.list');
    Route::post('plants', [PlantController::class, 'store'])->name('plants.store');
    Route::get('waste', [WasteController::class, 'index'])->name('waste.index');
    Route::get('waste/collections', [WasteController::class, 'collections'])->name('waste.collections');
    Route::put('waste/address', [WasteController::class, 'update'])->middleware('throttle:20,1')->name('waste.update');
    Route::delete('waste/address', [WasteController::class, 'destroy'])->name('waste.destroy');
    Route::get('points', [PointController::class, 'index'])->name('points.index');
    Route::get('points/list', [PointController::class, 'list'])->name('points.list');
    Route::get('widgets/{widget}/tasks', [TaskController::class, 'widget'])->whereNumber('widget')->name('widgets.tasks');
    Route::get('widgets/{widget}/accidents', [AccidentController::class, 'show'])->whereNumber('widget')->name('widgets.accidents');
    Route::post('widgets/{widget}/accidents', [AccidentController::class, 'store'])->whereNumber('widget')->name('widgets.accidents.store');
    Route::get('widgets/{widget}/agenda', [CalendarController::class, 'widget'])->whereNumber('widget')->name('widgets.agenda');
    Route::get('calendars', [CalendarController::class, 'index'])->name('calendars.index');
    Route::get('calendars/events', [CalendarController::class, 'events'])->name('calendars.events');
    Route::post('calendars', [CalendarController::class, 'store'])->middleware('throttle:20,1')->name('calendars.store');
    Route::get('widgets/{widget}/news', NewsController::class)->whereNumber('widget')->name('widgets.news');
    Route::get('server/stats', ServerController::class)->name('server.stats');
    Route::get('widgets/{widget}/plex', PlexController::class)->whereNumber('widget')->name('widgets.plex');
    Route::get('widgets/{widget}/goals', [GoalController::class, 'widget'])->whereNumber('widget')->name('widgets.goals');
    Route::get('goals', [GoalController::class, 'index'])->name('goals.index');
    Route::post('goals', [GoalController::class, 'store'])->name('goals.store');
    Route::get('widgets/{widget}/skills', [SkillController::class, 'widget'])->whereNumber('widget')->name('widgets.skills');
    Route::get('skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('skills', [SkillController::class, 'store'])->name('skills.store');
    Route::get('recipes', [RecipeController::class, 'index'])->name('recipes.index');
    Route::get('recipes/list', [RecipeController::class, 'list'])->name('recipes.list');
    Route::post('recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('rooms/list', [RoomController::class, 'list'])->name('rooms.list');
    Route::post('rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');

    Route::missing(TaskController::missing(...))->group(function () {
        Route::patch('alarms/{alarm}', [AlarmController::class, 'update'])->whereNumber('alarm')->name('alarms.update');
        Route::delete('alarms/{alarm}', [AlarmController::class, 'destroy'])->whereNumber('alarm')->name('alarms.destroy');
        Route::patch('calendars/{calendar}', [CalendarController::class, 'update'])->whereNumber('calendar')->middleware('throttle:20,1')->name('calendars.update');
        Route::delete('calendars/{calendar}', [CalendarController::class, 'destroy'])->whereNumber('calendar')->name('calendars.destroy');
        Route::patch('plants/{plant}', [PlantController::class, 'update'])->whereNumber('plant')->name('plants.update');
        Route::delete('plants/{plant}', [PlantController::class, 'destroy'])->whereNumber('plant')->name('plants.destroy');
        Route::post('plants/{plant}/water', [PlantController::class, 'water'])->whereNumber('plant')->name('plants.water');
        Route::patch('recipes/{recipe}', [RecipeController::class, 'update'])->whereNumber('recipe')->name('recipes.update');
        Route::delete('recipes/{recipe}', [RecipeController::class, 'destroy'])->whereNumber('recipe')->name('recipes.destroy');
        Route::patch('rooms/{room}', [RoomController::class, 'update'])->whereNumber('room')->name('rooms.update');
        Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->whereNumber('room')->name('rooms.destroy');
        Route::patch('goals/{goal}', [GoalController::class, 'update'])->whereNumber('goal')->name('goals.update');
        Route::delete('goals/{goal}', [GoalController::class, 'destroy'])->whereNumber('goal')->name('goals.destroy');
        Route::patch('skills/{skill}', [SkillController::class, 'update'])->whereNumber('skill')->name('skills.update');
        Route::delete('skills/{skill}', [SkillController::class, 'destroy'])->whereNumber('skill')->name('skills.destroy');
        Route::post('skills/{skill}/practices', [SkillPracticeController::class, 'store'])->whereNumber('skill')->name('skills.practices.store');
        Route::delete('skill-practices/{practice}', [SkillPracticeController::class, 'destroy'])->whereNumber('practice')->name('skills.practices.destroy');
        Route::post('reminders/{reminder}/snooze', [ReminderController::class, 'snooze'])->whereNumber('reminder')->name('reminders.snooze');
        Route::delete('reminders/{reminder}', [ReminderController::class, 'destroy'])->whereNumber('reminder')->name('reminders.destroy');

        Route::patch('todos/{todo}', [TodoController::class, 'update'])->whereNumber('todo')->name('todos.update');
        Route::delete('todos/{todo}', [TodoController::class, 'destroy'])->whereNumber('todo')->name('todos.destroy');

        Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::patch('tasks/{task}', [TaskController::class, 'update'])->whereNumber('task')->name('tasks.update');
        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->whereNumber('task')->name('tasks.destroy');

        Route::post('tasks/{task}/completions', [TaskCompletionController::class, 'store'])->whereNumber('task')->name('tasks.completions.store');
        Route::delete('task-completions/{completion}', [TaskCompletionController::class, 'destroy'])->whereNumber('completion')->name('tasks.completions.destroy');
    });
});

require __DIR__.'/settings.php';
