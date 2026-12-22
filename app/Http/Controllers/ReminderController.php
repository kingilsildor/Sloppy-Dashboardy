<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReminderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Reminder::upcoming());
    }

    public function snooze(Reminder $reminder): RedirectResponse
    {
        $reminder->snooze();

        return back();
    }

    public function destroy(Reminder $reminder): RedirectResponse
    {
        $reminder->dismiss();

        return back();
    }
}
