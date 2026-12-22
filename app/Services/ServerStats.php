<?php

namespace App\Services;

class ServerStats
{
    /**
     * @return array{isExample: bool, disks: list<array{name: string, usedGigabytes: int, totalGigabytes: int}>}
     */
    public function summarize(): array
    {
        return [
            'isExample' => true,
            'disks' => $this->disks(),
        ];
    }

    /**
     * @return list<array{name: string, usedGigabytes: int, totalGigabytes: int}>
     */
    private function disks(): array
    {
        return [
            ['name' => 'Systeem', 'usedGigabytes' => 180, 'totalGigabytes' => 500],
            ['name' => 'Media', 'usedGigabytes' => 7300, 'totalGigabytes' => 8000],
            ['name' => 'Back-up', 'usedGigabytes' => 2100, 'totalGigabytes' => 4000],
        ];
    }
}
