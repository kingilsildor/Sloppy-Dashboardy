<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlarmRequest;
use App\Models\Alarm;
use Illuminate\Http\RedirectResponse;

class AlarmController extends Controller
{
    public function store(AlarmRequest $request): RedirectResponse
    {
        $request->saveTo(new Alarm);

        return back();
    }

    public function update(AlarmRequest $request, Alarm $alarm): RedirectResponse
    {
        $request->saveTo($alarm);

        return back();
    }

    public function destroy(Alarm $alarm): RedirectResponse
    {
        $alarm->dismissReminders();
        $alarm->delete();

        return back();
    }
}
