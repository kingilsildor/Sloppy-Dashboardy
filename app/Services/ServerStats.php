<?php

namespace App\Services;

class ServerStats
{
    /**
     * @return array{isExample: bool, disks: list<array{name: string, usedGigabytes: int, totalGigabytes: int}>, cores: array{total: int, used: float, simulations: float}, monthlyCosts: list<array{key: string, cents: int}>}
     */
    public function summarize(): array
    {
        return [
            'isExample' => true,
            'disks' => $this->disks(),
            'cores' => $this->cores(),
            'monthlyCosts' => $this->monthlyCosts(),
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

    /**
     * @return array{total: int, used: float, simulations: float}
     */
    private function cores(): array
    {
        return ['total' => 16, 'used' => 11.5, 'simulations' => 8.0];
    }

    /**
     * @return list<array{key: string, cents: int}>
     */
    private function monthlyCosts(): array
    {
        return [
            ['key' => 'electricity', 'cents' => 2850],
            ['key' => 'backup', 'cents' => 600],
            ['key' => 'domain', 'cents' => 125],
        ];
    }
}
