<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\TaskRequest;
use App\Models\Task;
use App\Services\TaskOverview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public static function missing(): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'error', 'message' => __('This is no longer here. The list has been refreshed.')]);

        return back();
    }

    public function index(TaskOverview $overview): Response
    {
        return Inertia::render('Tasks', [
            'tasks' => $overview->allTasks(),
            'completions' => $overview->recentCompletions(),
            'members' => $overview->members(),
            'rooms' => $overview->rooms(),
            'today' => Task::today()->toDateString(),
        ]);
    }

    public function today(TaskOverview $overview): JsonResponse
    {
        return response()->json([
            'tasks' => $overview->openTasks(),
            'completions' => $overview->completionsOfToday(),
            'members' => $overview->members(),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        Task::create($request->taskAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task saved.')]);

        return back();
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->taskAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task saved.')]);

        return back();
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task deleted.')]);

        return back();
    }
}
