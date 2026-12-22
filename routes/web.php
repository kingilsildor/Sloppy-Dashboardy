<?php

use App\Http\Controllers\ActiveProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskCompletionController;
use App\Http\Controllers\TaskController;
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
    Route::delete('widgets/{widget}', [WidgetController::class, 'destroy'])->whereNumber('widget')->name('widgets.destroy');

    Route::get('widgets/{widget}/weather', [WeatherController::class, 'show'])->whereNumber('widget')->name('widgets.weather');
    Route::get('weather/places', [WeatherController::class, 'places'])->middleware('throttle:60,1')->name('weather.places');

    Route::missing(TaskController::missing(...))->group(function () {
        Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('tasks/today', [TaskController::class, 'today'])->name('tasks.today');
        Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::patch('tasks/{task}', [TaskController::class, 'update'])->whereNumber('task')->name('tasks.update');
        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->whereNumber('task')->name('tasks.destroy');

        Route::post('tasks/{task}/completions', [TaskCompletionController::class, 'store'])->whereNumber('task')->name('tasks.completions.store');
        Route::delete('task-completions/{completion}', [TaskCompletionController::class, 'destroy'])->whereNumber('completion')->name('tasks.completions.destroy');
    });
});

require __DIR__.'/settings.php';
