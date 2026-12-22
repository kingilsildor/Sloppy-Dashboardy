<?php

namespace App\Http\Controllers;

use App\Services\ServerStats;
use Illuminate\Http\JsonResponse;

class ServerController extends Controller
{
    public function __invoke(ServerStats $stats): JsonResponse
    {
        return response()->json($stats->summarize());
    }
}
