<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    private Widget $widget;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->widget = Widget::factory()->for($user)->create(['type' => 'news', 'settings' => ['sources' => ['nos', 'bbc']]]);
        $this->actingAs($user);
    }

    public function test_headlines_of_the_chosen_sources_are_merged_and_cached(): void
    {
        Http::fake([
            'feeds.nos.nl/*' => Http::response($this->feed('Oud nieuws', 'Tue, 22 Dec 2026 10:00:00 +0100')),
            'feeds.bbci.co.uk/*' => Http::response($this->feed('Q&amp;A | News', 'Tue, 22 Dec 2026 11:00:00 GMT')),
        ]);

        $this->getJson(route('widgets.news', $this->widget))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.title', 'Q&A | News')
            ->assertJsonPath('0.source', 'bbc')
            ->assertJsonPath('1.publishedAt', '2026-12-22T09:00:00+00:00')
            ->assertJsonPath('1.summary', 'Eerste alinea. Tweede alinea.');
        $this->getJson(route('widgets.news', $this->widget))->assertOk();

        Http::assertSentCount(2);
    }

    public function test_one_broken_source_does_not_hide_the_others(): void
    {
        Http::fake([
            'feeds.nos.nl/*' => Http::response($this->feed('Nieuws', 'Tue, 22 Dec 2026 10:00:00 +0100')),
            'feeds.bbci.co.uk/*' => Http::response('<rss><channel>'),
        ]);

        $this->getJson(route('widgets.news', $this->widget))->assertOk()->assertJsonCount(1);
    }

    public function test_the_last_headlines_stay_when_the_sources_are_down(): void
    {
        $feed = $this->feed('Nieuws', 'Tue, 22 Dec 2026 10:00:00 +0100');
        Http::fakeSequence()->push($feed)->push($feed)->whenEmpty(Http::response('', 500));

        $this->getJson(route('widgets.news', $this->widget))->assertOk();
        $this->travel(20)->minutes();
        $this->getJson(route('widgets.news', $this->widget))->assertOk()->assertJsonCount(2);
        $this->travel(7)->hours();
        $this->getJson(route('widgets.news', $this->widget))->assertServiceUnavailable();
    }

    public function test_unsafe_links_are_skipped(): void
    {
        Http::fake(['*' => Http::response(str_replace('https://example.com', 'javascript:alert(1)', $this->feed('Nieuws', 'Tue, 22 Dec 2026 10:00:00 +0100')))]);

        $this->getJson(route('widgets.news', $this->widget))->assertServiceUnavailable();
    }

    public function test_only_known_sources_can_be_chosen(): void
    {
        $this->patch(route('widgets.update', $this->widget), ['settings' => ['sources' => ['nu', 'tweakers']]])->assertSessionHasNoErrors();
        $this->patch(route('widgets.update', $this->widget), ['settings' => ['sources' => ['https://example.com']]])->assertSessionHasErrors('settings.sources.0');
        $this->patch(route('widgets.update', $this->widget), ['settings' => ['sources' => []]])->assertSessionHasErrors('settings.sources');

        $this->assertSame(['sources' => ['nu', 'tweakers']], $this->widget->refresh()->settings);
    }

    private function feed(string $title, string $publishedAt): string
    {
        return <<<XML
            <?xml version="1.0" encoding="UTF-8"?>
            <rss version="2.0"><channel><title>Feed</title><item>
                <title>{$title}</title>
                <link>https://example.com</link>
                <description><![CDATA[<p>Eerste alinea.</p><p>Tweede alinea.</p>]]></description>
                <pubDate>{$publishedAt}</pubDate>
            </item></channel></rss>
            XML;
    }
}
