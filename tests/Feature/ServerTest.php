<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServerTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_storage_of_every_disk_is_shown(): void
    {
        $response = $this->actingAs(User::factory()->create())->getJson(route('server.stats'))
            ->assertOk()
            ->assertJsonPath('isExample', true)
            ->assertJsonStructure(['disks' => ['*' => ['name', 'usedGigabytes', 'totalGigabytes']]]);

        foreach ($response->json('disks') as $disk) {
            $this->assertLessThanOrEqual($disk['totalGigabytes'], $disk['usedGigabytes']);
        }
    }

    public function test_the_simulations_are_a_part_of_the_used_cores(): void
    {
        $cores = $this->actingAs(User::factory()->create())->getJson(route('server.stats'))->assertOk()->json('cores');

        $this->assertLessThanOrEqual($cores['total'], $cores['used']);
        $this->assertLessThanOrEqual($cores['used'], $cores['simulations']);
    }

    public function test_the_monthly_costs_are_listed_in_cents(): void
    {
        $costs = $this->actingAs(User::factory()->create())->getJson(route('server.stats'))->assertOk()->json('monthlyCosts');

        $this->assertSame(['electricity', 'backup', 'domain'], array_column($costs, 'key'));
        $this->assertContainsOnlyInt(array_column($costs, 'cents'));
    }

    public function test_guests_cannot_see_the_server(): void
    {
        $this->getJson(route('server.stats'))->assertUnauthorized();
    }
}
