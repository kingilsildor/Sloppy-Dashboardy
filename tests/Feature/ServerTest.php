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

    public function test_guests_cannot_see_the_server(): void
    {
        $this->getJson(route('server.stats'))->assertUnauthorized();
    }
}
