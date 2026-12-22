<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Exceptions\CalendarUnavailable;
use App\Models\Calendar;
use App\Services\Agenda;
use App\Services\GoogleCalendar;
use App\Support\Profile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    public function __construct(private readonly Agenda $agenda) {}

    public function index(): Response
    {
        return Inertia::render('Calendars', [
            'calendars' => Calendar::query()->with('user')->orderBy('name')->get()->map(fn (Calendar $calendar) => [
                'id' => $calendar->id,
                'name' => $calendar->name,
                'profile' => $calendar->profile()->summary(),
            ]),
            'profiles' => Profile::all()->map(fn (Profile $profile) => $profile->summary()),
        ]);
    }

    public function events(): JsonResponse
    {
        return response()->json($this->agenda->upcoming(Calendar::query()->orderBy('id')->get()));
    }

    public function widget(Request $request, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Agenda)->findOrFail($widget);
        $calendars = Calendar::query()
            ->when(
                ! $widget->settings['shared'] && $widget->user_id !== null,
                fn (Builder $query) => $query->where(
                    fn (Builder $query) => $query->whereNull('user_id')->orWhere('user_id', $widget->user_id),
                ),
            )
            ->orderBy('id')
            ->get();

        return response()->json($this->agenda->upcoming($calendars));
    }

    public function store(Request $request): RedirectResponse
    {
        $calendar = $this->validated($request, 'required');
        $this->connect($calendar['url']);
        Calendar::create($calendar);

        return back();
    }

    public function update(Request $request, Calendar $calendar): RedirectResponse
    {
        $changes = array_filter(
            $this->validated($request, 'nullable'),
            fn (mixed $value, string $field) => $field !== 'url' || $value !== null,
            ARRAY_FILTER_USE_BOTH,
        );

        if (isset($changes['url'])) {
            $this->connect($changes['url']);
        }

        $calendar->update($changes);

        return back();
    }

    public function destroy(Calendar $calendar): RedirectResponse
    {
        $calendar->delete();

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, string $urlPresence): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'user_id' => ['present', 'nullable', 'integer', 'exists:users,id'],
            'url' => [$urlPresence, 'string', 'max:500', 'regex:'.GoogleCalendar::URL_PATTERN],
        ], ['url.regex' => __('This is not an iCal address of Google Calendar.')]);
    }

    private function connect(string $url): void
    {
        try {
            $this->agenda->connect($url);
        } catch (CalendarUnavailable) {
            throw ValidationException::withMessages(['url' => __('Google does not return a calendar for this address. Check whether you copied all of it.')]);
        }
    }
}
