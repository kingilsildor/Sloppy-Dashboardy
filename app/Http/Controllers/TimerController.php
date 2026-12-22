<?php

namespace App\Http\Controllers;

use App\Enums\ReminderType;
use App\Models\Reminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TimerController extends Controller
{
    private const int MAX_MINUTES = 1439;

    public function index(): Response
    {
        return Inertia::render('Timers');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['nullable', 'string', 'max:50'],
            'minutes' => ['required', 'integer', 'between:1,'.self::MAX_MINUTES],
        ]);

        Reminder::create([
            'type' => ReminderType::Timer,
            'title' => $request->input('title'),
            'remind_at' => now()->addMinutes($request->integer('minutes')),
        ]);

        return back();
    }
}
