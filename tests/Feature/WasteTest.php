<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\User;
use App\Models\WasteAddress;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WasteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-30 12:00', 'Europe/Amsterdam'));
        $this->actingAs(User::factory()->create());
    }

    public function test_the_address_of_the_household_is_checked_and_saved(): void
    {
        Http::fake(['https://www.mijnafvalwijzer.nl/nl/1234AB/5/A/' => Http::response($this->page())]);

        $this->put(route('waste.update'), ['postcode' => '1234 ab', 'house_number' => 5, 'addition' => 'A'])->assertSessionHasNoErrors();
        $this->put(route('waste.update'), ['postcode' => '1234AB', 'house_number' => 5, 'addition' => 'A'])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('waste_addresses', 1);
        $this->get(route('waste.index'))->assertInertia(fn (Assert $page) => $page->component('Waste')->where('address.postcode', '1234AB')->where('address.houseNumber', 5));

        $this->delete(route('waste.destroy'))->assertRedirect();
        $this->assertDatabaseCount('waste_addresses', 0);
    }

    public function test_addresses_without_collection_days_are_not_saved(): void
    {
        Http::fake(['*' => Http::sequence()->push('', 302, ['Location' => '/error'])->push('<html><body></body></html>')->push('', 500)]);
        $address = ['postcode' => '1234AB', 'house_number' => 5, 'addition' => null];

        $this->put(route('waste.update'), [...$address, 'postcode' => '0123AB'])->assertSessionHasErrors('postcode');
        $this->put(route('waste.update'), [...$address, 'addition' => '../x'])->assertSessionHasErrors('addition');
        Http::assertNothingSent();

        foreach (range(1, 3) as $ignored) {
            $this->put(route('waste.update'), $address)->assertSessionHasErrors('postcode');
        }

        $this->assertDatabaseCount('waste_addresses', 0);
    }

    public function test_upcoming_days_are_read_once_a_day_across_the_new_year(): void
    {
        WasteAddress::factory()->create();
        Http::fake(['*' => Http::response($this->page())]);

        $this->getJson(route('waste.collections'))->assertOk()->assertJsonCount(3, 'days')->assertJson([
            'hasAddress' => true,
            'isUnavailable' => false,
            'days' => [
                ['date' => '2026-12-30', 'daysFromToday' => 0, 'types' => [['type' => 'restafval', 'name' => 'Restafval']]],
                ['date' => '2026-12-31', 'daysFromToday' => 1, 'types' => [['type' => 'kerstbomen', 'name' => 'Kerstbomen'], ['type' => 'papier', 'name' => 'Papier en karton']]],
                ['date' => '2027-01-06', 'daysFromToday' => 7, 'types' => [['type' => 'gft', 'name' => 'Gft en etensresten']]],
            ],
        ]);
        $this->withCredentials()->withUnencryptedCookie('locale', 'en')->getJson(route('waste.collections'))->assertJsonPath('days.0.types.0.name', 'Residual waste');
        Http::assertSentCount(1);
    }

    public function test_known_days_stay_when_the_source_is_down_and_the_address_is_not_logged(): void
    {
        WasteAddress::factory()->create();
        $isDown = false;
        Http::fake(function () use (&$isDown) {
            return $isDown ? throw new ConnectionException('Failed for https://www.mijnafvalwijzer.nl/nl/1234AB/5/') : Http::response($this->page());
        });
        $this->getJson(route('waste.collections'))->assertJsonCount(3, 'days');

        $isDown = true;
        $this->travel(25)->hours();
        Log::shouldReceive('warning')->once()->withArgs(fn (string $message, array $context) => ! str_contains(json_encode([$message, $context], JSON_THROW_ON_ERROR), '1234AB'));
        $this->getJson(route('waste.collections'))->assertJsonPath('isUnavailable', false)->assertJsonPath('days.0.date', '2026-12-31');
    }

    public function test_the_reminder_appears_the_evening_before(): void
    {
        WasteAddress::factory()->create();
        Http::fake(['*' => Http::response($this->page())]);

        $this->getJson(route('reminders.index'))->assertJsonCount(0);

        $this->travelTo(CarbonImmutable::parse('2026-12-30 19:00:10', 'Europe/Amsterdam'));
        $this->getJson(route('reminders.index'));
        $this->getJson(route('reminders.index'))
            ->assertJsonCount(1)
            ->assertJsonPath('0.type', 'waste')
            ->assertJsonPath('0.title', 'Kerstbomen, Papier en karton')
            ->assertJsonPath('0.rings', false);

        $this->travelTo(CarbonImmutable::parse('2026-12-31 15:00', 'Europe/Amsterdam'));
        $this->getJson(route('reminders.index'))->assertJsonCount(1);
        $this->travelTo(CarbonImmutable::parse('2027-01-01 00:01', 'Europe/Amsterdam'));
        $this->getJson(route('reminders.index'))->assertJsonCount(0);
    }

    public function test_a_closed_reminder_does_not_return_and_the_morning_still_reminds(): void
    {
        WasteAddress::factory()->create();
        Http::fake(['*' => Http::response($this->page())]);

        $this->travelTo(CarbonImmutable::parse('2026-12-31 07:30', 'Europe/Amsterdam'));
        $this->getJson(route('reminders.index'))->assertJsonCount(1);
        $this->delete(route('reminders.destroy', Reminder::query()->sole()));
        $this->getJson(route('reminders.index'))->assertJsonCount(0);
    }

    public function test_nothing_is_fetched_without_an_address(): void
    {
        Http::fake();
        $this->travelTo(CarbonImmutable::parse('2026-12-30 20:00', 'Europe/Amsterdam'));

        $this->getJson(route('waste.collections'))->assertJson(['hasAddress' => false, 'days' => []]);
        $this->getJson(route('reminders.index'))->assertJsonCount(0);

        Http::assertNothingSent();
    }

    private function page(): string
    {
        $december = $this->collection('woensdag 23 december', 'gft', 'Groente').$this->collection('woensdag 30 december', 'restafval', 'Restafval').$this->collection('donderdag 31 december', 'papier', 'Papier').$this->collection('donderdag 31 december', 'kerstbomen', 'Kerstbomen');
        $january = $this->collection('woensdag 06 januari', 'gft', 'Groente');
        $june = $this->collection('woensdag 09 juni', 'gft', 'Groente');

        return "<html><body><div id=\"jaar-2026\"><div id=\"december-2026\">{$december}</div></div><div id=\"january-2027\">{$january}</div><div id=\"june-2027\">{$june}</div><div id=\"december-2026\">{$december}</div></body></html>";
    }

    private function collection(string $day, string $type, string $name): string
    {
        return "<a href=\"#waste-{$type}\"><p><span class=\"span-line-break\">{$day}</span><br><span class=\"afvaldescr\">{$name}</span></p></a>";
    }
}
