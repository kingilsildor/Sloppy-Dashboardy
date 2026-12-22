<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Task;
use App\Services\TaskOverview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class RoomController extends Controller
{
    public function index(TaskOverview $overview): Response
    {
        return Inertia::render('Rooms', [
            'rooms' => $overview->rooms(),
            'tasks' => $overview->allTasks(),
            'members' => $overview->members(),
            'today' => Task::today()->toDateString(),
        ]);
    }

    public function list(TaskOverview $overview): JsonResponse
    {
        return response()->json($overview->rooms());
    }

    public function store(Request $request): RedirectResponse
    {
        Room::create($this->validated($request));

        return back();
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $room->update($this->validated($request, $room));

        return back();
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique(Room::class)->ignore($room)],
        ]);
    }
}
