<?php

namespace App\Http\Controllers;

use App\Support\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActiveProfileController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => ['present', 'nullable', 'integer', Rule::in([$request->user()->id])],
        ]);

        $profile = $request->filled('user_id') ? Profile::of($request->user()) : Profile::household();
        $profile->activate($request);

        return to_route('dashboard');
    }
}
