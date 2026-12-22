<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActiveProfileController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => ['present', 'nullable', 'integer', 'exists:users,id'],
        ]);

        $profile = $request->filled('user_id')
            ? Profile::of(User::query()->findOrFail($request->integer('user_id')))
            : Profile::household();
        $profile->activate($request);

        return to_route('dashboard');
    }
}
