<?php

namespace App\Http\Controllers;

use App\Exceptions\UnknownWasteAddress;
use App\Exceptions\WasteCalendarUnavailable;
use App\Models\WasteAddress;
use App\Services\WasteCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class WasteController extends Controller
{
    public function __construct(private readonly WasteCalendar $calendar) {}

    public function index(): Response
    {
        $address = WasteAddress::ofHousehold();

        return Inertia::render('Waste', [
            'address' => $address ? [
                'postcode' => $address->postcode,
                'houseNumber' => $address->house_number,
                'addition' => $address->addition,
            ] : null,
        ]);
    }

    public function collections(): JsonResponse
    {
        return response()->json($this->calendar->upcoming());
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['postcode' => Str::upper(preg_replace('/\s+/', '', $request->string('postcode')->toString()) ?? '')]);

        $address = (WasteAddress::ofHousehold() ?? new WasteAddress)->fill($request->validate([
            'postcode' => ['required', 'regex:/^[1-9][0-9]{3}[A-Z]{2}$/D'],
            'house_number' => ['required', 'integer', 'between:1,99999'],
            'addition' => ['present', 'nullable', 'string', 'max:10', 'alpha_dash:ascii'],
        ]));

        try {
            $this->calendar->connect($address);
        } catch (UnknownWasteAddress) {
            throw ValidationException::withMessages(['postcode' => __('No collection days are known for this address. Addresses with communal containers have none.')]);
        } catch (WasteCalendarUnavailable) {
            throw ValidationException::withMessages(['postcode' => __('The waste calendar is unavailable right now. Try again later.')]);
        }

        $address->save();
        $this->calendar->forgetReminders();

        return back();
    }

    public function destroy(): RedirectResponse
    {
        WasteAddress::query()->delete();
        $this->calendar->forgetReminders();

        return back();
    }
}
