<?php

namespace App\Http\Controllers;

use App\Services\Scoreboard;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PointController extends Controller
{
    public function index(Scoreboard $scoreboard): Response
    {
        return Inertia::render('Points', ['scores' => $scoreboard->scores()]);
    }

    public function list(Request $request, Scoreboard $scoreboard): JsonResponse
    {
        return response()->json([
            'profile' => Profile::active($request)->summary(),
            'scores' => $scoreboard->scores(),
        ]);
    }
}
