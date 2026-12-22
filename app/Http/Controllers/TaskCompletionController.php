<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\TaskCompletionRequest;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TaskCompletionController extends Controller
{
    public function store(TaskCompletionRequest $request, Task $task): RedirectResponse
    {
        $performer = User::query()->findOrFail($request->integer('user_id'));

        Inertia::flash('toast', $task->complete($performer, $request->string('due_on')->toString())
            ? ['type' => 'success', 'message' => __('Done by :name, +:points points.', ['name' => $performer->name, 'points' => $task->weight->points()])]
            : ['type' => 'error', 'message' => __('This task was already updated. Check whether it still needs doing.')]);

        return back();
    }

    public function destroy(TaskCompletion $completion): RedirectResponse
    {
        Inertia::flash('toast', $completion->undo()
            ? ['type' => 'success', 'message' => __('The task is open again.')]
            : ['type' => 'error', 'message' => __('Only the last time a task was done can be undone.')]);

        return back();
    }
}
