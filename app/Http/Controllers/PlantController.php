<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PlantController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Plants', [
            'plants' => $this->plants(),
            'today' => Task::today()->toDateString(),
        ]);
    }

    public function list(): JsonResponse
    {
        return response()->json($this->plants());
    }

    public function store(Request $request): RedirectResponse
    {
        Plant::create($request->validate($this->rules()));

        return back();
    }

    public function update(Request $request, Plant $plant): RedirectResponse
    {
        $plant->update($request->validate($this->rules()));
        Plant::dismissRemindersWhenDone();

        return back();
    }

    public function destroy(Plant $plant): RedirectResponse
    {
        $plant->delete();
        Plant::dismissRemindersWhenDone();

        return back();
    }

    public function water(Plant $plant): RedirectResponse
    {
        $plant->water();

        return back();
    }

    /**
     * @return array<string, list<string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'interval_days' => ['required', 'integer', 'between:1,365'],
            'due_on' => ['required', 'date_format:Y-m-d'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function plants(): array
    {
        return array_values(Plant::query()->orderBy('due_on')->orderBy('name')->get()->map(fn (Plant $plant) => [
            'id' => $plant->id,
            'name' => $plant->name,
            'intervalDays' => $plant->interval_days,
            'dueOn' => $plant->due_on->toDateString(),
            'daysUntilDue' => $plant->daysUntilDue(),
        ])->all());
    }
}
