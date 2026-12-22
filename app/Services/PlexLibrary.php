<?php

namespace App\Services;

use App\Enums\MediaKind;
use App\Models\Task;

class PlexLibrary
{
    /**
     * @param  list<MediaKind>  $kinds
     * @return array{isExample: bool, items: list<array{id: int, kind: string, title: string, year: int, season: int|null, episode: int|null, addedOn: string}>}
     */
    public function recentlyAdded(array $kinds): array
    {
        $examples = [
            [MediaKind::Series, 'De Laatste Tram', 2026, 2, 4, 0],
            [MediaKind::Movie, 'Nacht boven de Maas', 2026, null, null, 0],
            [MediaKind::Anime, 'Sakura Station', 2025, 1, 12, 1],
            [MediaKind::Movie, 'De Stille Haven', 2024, null, null, 2],
            [MediaKind::Series, 'Kantoor Zuid', 2025, 3, 1, 3],
            [MediaKind::Anime, 'Moonlit Courier', 2026, 1, 6, 4],
            [MediaKind::Movie, 'Zeven Bruggen', 2023, null, null, 5],
            [MediaKind::Series, 'Onder de Kuip', 2026, 1, 8, 6],
            [MediaKind::Anime, 'Paper Lantern Club', 2024, 2, 3, 8],
            [MediaKind::Movie, 'Winterlicht', 2025, null, null, 9],
        ];

        $items = [];

        foreach ($examples as $id => [$kind, $title, $year, $season, $episode, $daysAgo]) {
            if (in_array($kind, $kinds, true)) {
                $items[] = [
                    'id' => $id,
                    'kind' => $kind->value,
                    'title' => $title,
                    'year' => $year,
                    'season' => $season,
                    'episode' => $episode,
                    'addedOn' => Task::today()->subDays($daysAgo)->toDateString(),
                ];
            }
        }

        return ['isExample' => true, 'items' => $items];
    }
}
