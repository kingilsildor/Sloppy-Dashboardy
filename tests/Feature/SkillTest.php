<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\SkillPractice;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SkillTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create(['name' => 'Anna']);
        $this->actingAs($this->user);
    }

    public function test_skills_can_be_added_renamed_and_removed(): void
    {
        $this->post(route('skills.store'), ['name' => 'Gitaar', 'user_id' => $this->user->id])->assertSessionHasNoErrors();
        $skill = Skill::query()->sole();
        $this->assertSame('Gitaar', $this->overviewOf($this->user)['skills'][0]['name']);
        $this->assertSame([], $this->overviewOf(null)['skills']);

        $this->patch(route('skills.update', $skill), ['name' => 'Basgitaar', 'user_id' => null])->assertSessionHasNoErrors();
        $this->assertSame('Basgitaar', $skill->refresh()->name);
        $this->assertSame($this->user->id, $skill->user_id);

        $skill->practice($this->user, 30);
        $this->delete(route('skills.destroy', $skill))->assertRedirect();
        $this->assertModelMissing($skill);
        $this->assertDatabaseEmpty('skill_practices');
    }

    #[DataProvider('levels')]
    public function test_every_level_takes_an_hour_longer(int $minutes, int $level, int $reached, int $needed): void
    {
        $this->addSkill($this->user)->practice($this->user, $minutes);

        $skill = $this->overviewOf($this->user)['skills'][0];

        $this->assertSame([$minutes, $level, $reached, $needed], [$skill['minutes'], $skill['level'], $skill['minutesReached'], $skill['minutesNeeded']]);
    }

    /**
     * @return array<string, array{int, int, int, int}>
     */
    public static function levels(): array
    {
        return [
            'start' => [0, 1, 0, 60],
            'just before level 2' => [59, 1, 59, 60],
            'level 2' => [60, 2, 0, 120],
            'just before level 3' => [179, 2, 119, 120],
            'level 3' => [180, 3, 0, 180],
            'level 10' => [2700, 10, 0, 600],
        ];
    }

    public function test_a_skill_without_practice_starts_at_level_one(): void
    {
        $this->addSkill($this->user);

        $skill = $this->overviewOf($this->user)['skills'][0];

        $this->assertSame([0, 1], [$skill['minutes'], $skill['level']]);
    }

    public function test_a_practice_counts_until_it_is_undone(): void
    {
        $skill = $this->addSkill($this->user);
        $this->practice($skill, ['minutes' => 45])->assertSessionHasNoErrors();
        $this->travel(1)->hours();
        $this->practice($skill, ['minutes' => 15]);

        $overview = $this->overviewOf($this->user);
        $this->assertSame(2, $overview['skills'][0]['level']);
        $this->assertSame([15, 45], array_column($overview['practices'], 'minutes'));
        $this->assertSame('2026-12-23T13:00:00+00:00', $overview['practices'][0]['practicedAt']);

        $this->delete(route('skills.practices.destroy', $overview['practices'][1]['id']))->assertRedirect();

        $overview = $this->overviewOf($this->user);
        $this->assertSame([15, 1], [$overview['skills'][0]['minutes'], $overview['skills'][0]['level']]);
        $this->assertCount(1, $overview['practices']);
    }

    public function test_a_personal_skill_is_always_practiced_by_its_owner(): void
    {
        $owner = User::factory()->create(['name' => 'Bram']);

        $this->practice($this->addSkill($owner), ['minutes' => 30, 'user_id' => $this->user->id])->assertSessionHasNoErrors();

        $this->assertSame([$owner->id, 'Bram'], array_values(SkillPractice::query()->sole()->only(['user_id', 'user_name'])));
    }

    public function test_a_household_skill_asks_who_practiced(): void
    {
        $performer = User::factory()->create(['name' => 'Bram']);
        $skill = $this->addSkill(null);

        $this->practice($skill, ['minutes' => 30])->assertSessionHasErrors('user_id');
        $this->practice($skill, ['minutes' => 30, 'user_id' => 999])->assertSessionHasErrors('user_id');
        $this->practice($skill, ['minutes' => 30, 'user_id' => $performer->id])->assertSessionHasNoErrors();

        $this->assertSame('Bram', $this->overviewOf(null)['practices'][0]['performer']);
    }

    public function test_household_practice_stays_when_an_account_is_removed(): void
    {
        $performer = User::factory()->create(['name' => 'Bram']);
        $this->addSkill($performer);
        $this->addSkill(null)->practice($performer, 60);

        $performer->delete();

        $overview = $this->overviewOf(null);
        $this->assertSame(2, $overview['skills'][0]['level']);
        $this->assertSame('Bram', $overview['practices'][0]['performer']);
        $this->assertDatabaseCount('skills', 1);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->post(route('skills.store'), ['name' => ''])->assertSessionHasErrors(['name', 'user_id']);

        $skill = $this->addSkill($this->user);

        foreach ([null, 0, -5, 1441, 'veel'] as $minutes) {
            $this->practice($skill, ['minutes' => $minutes])->assertSessionHasErrors('minutes');
        }

        $this->assertDatabaseEmpty('skill_practices');
    }

    public function test_the_widget_shows_the_personal_or_the_household_skills(): void
    {
        $this->addSkill($this->user, 'Gitaar');
        $this->addSkill(null, 'Koken');
        $this->post(route('widgets.store'), ['type' => 'skills'])->assertSessionHasNoErrors();
        $widget = Widget::query()->where('type', 'skills')->sole();

        $this->getJson(route('widgets.skills', $widget))
            ->assertJsonPath('skills.0.name', 'Gitaar')
            ->assertJsonPath('skills.0.isShared', false);

        $this->patch(route('widgets.update', $widget), ['settings' => ['shared' => true]])->assertSessionHasNoErrors();
        $this->getJson(route('widgets.skills', $widget))
            ->assertJsonPath('skills.0.name', 'Koken')
            ->assertJsonPath('skills.0.isShared', true)
            ->assertJsonPath('members.0.name', 'Anna');

        $this->actingAs(User::factory()->create())->getJson(route('widgets.skills', $widget))->assertNotFound();
    }

    private function addSkill(?User $user, string $name = 'Gitaar'): Skill
    {
        return Skill::create(['name' => $name, 'user_id' => $user?->id]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return TestResponse<Response>
     */
    private function practice(Skill $skill, array $data): TestResponse
    {
        return $this->post(route('skills.practices.store', $skill), $data);
    }

    /**
     * @return array{skills: list<array{name: string, minutes: int, level: int, minutesReached: int, minutesNeeded: int}>, practices: list<array{id: int, performer: string, minutes: int, practicedAt: string}>}
     */
    private function overviewOf(?User $user): array
    {
        return collect($this->get(route('skills.index'))->inertiaProps('overviews'))
            ->firstOrFail(fn (array $overview) => $overview['profile']['id'] === $user?->id);
    }
}
