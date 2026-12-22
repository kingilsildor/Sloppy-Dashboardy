<?php

namespace App\Http\Controllers;

use App\Models\Alarm;
use App\Models\Plant;
use App\Models\Reminder;
use App\Services\WasteCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReminderController extends Controller
{
    public function index(WasteCalendar $wasteCalendar): JsonResponse
    {
        Alarm::ringDue();
        Plant::remindDue();
        $wasteCalendar->remindDue();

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
