<?php

namespace App\Http\Controllers;

use App\Enums\NewsSource;
use App\Enums\WidgetType;
use App\Services\NewsFeeds;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __invoke(Request $request, NewsFeeds $feeds, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::News)->findOrFail($widget);

        $sources = array_values(array_filter(
            NewsSource::cases(),
            fn (NewsSource $source) => in_array($source->value, $widget->settings['sources'], true),
        ));
        $items = $feeds->latest($sources);

        abort_if($items === [], 503);

        return response()->json($items);
    }
}
