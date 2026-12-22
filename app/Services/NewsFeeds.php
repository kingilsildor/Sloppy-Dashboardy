<?php

namespace App\Services;

use App\Enums\NewsSource;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use SimpleXMLElement;
use UnexpectedValueException;

/**
 * @phpstan-type NewsItem array{title: string, summary: string, link: string, source: string, publishedAt: string}
 */
class NewsFeeds
{
    private const int FRESH_SECONDS = 10 * 60;

    private const int RETRY_SECONDS = 60;

    private const int FALLBACK_SECONDS = 6 * 60 * 60;

    private const int ITEMS_PER_SOURCE = 15;

    /**
     * @param  list<NewsSource>  $sources
     * @return list<NewsItem>
     */
    public function latest(array $sources): array
    {
        return array_values(collect($sources)
            ->flatMap($this->itemsOf(...))
            ->sortByDesc('publishedAt')
            ->all());
    }

    /**
     * @return list<NewsItem>
     */
    private function itemsOf(NewsSource $source): array
    {
        $key = "news:{$source->value}";

        /** @var list<NewsItem>|null $known */
        $known = Cache::get($key);

        if ($known !== null) {
            return $known;
        }

        try {
            $items = $this->fetch($source);
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            report($exception);

            /** @var list<NewsItem> $fallback */
            $fallback = Cache::get("{$key}:fallback") ?? [];
            Cache::put($key, $fallback, self::RETRY_SECONDS);

            return $fallback;
        }

        Cache::put($key, $items, self::FRESH_SECONDS);
        Cache::put("{$key}:fallback", $items, self::FALLBACK_SECONDS);

        return $items;
    }

    /**
     * @return list<NewsItem>
     *
     * @throws ConnectionException
     * @throws RequestException
     * @throws UnexpectedValueException
     */
    private function fetch(NewsSource $source): array
    {
        $body = Http::timeout(5)->get($source->feed())->throw()->body();
        $feed = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        if ($feed === false) {
            throw new UnexpectedValueException("The news feed of {$source->value} is not valid XML.");
        }

        $items = [];

        foreach ($feed->channel->item ?? [] as $item) {
            $link = trim((string) $item->link);
            $publishedAt = strtotime((string) $item->pubDate);

            if (! str_starts_with($link, 'https://') || $publishedAt === false) {
                continue;
            }

            $items[] = [
                'title' => $this->plainText((string) $item->title),
                'summary' => Str::limit($this->plainText((string) $item->description), 300, preserveWords: true),
                'link' => $link,
                'source' => $source->value,
                'publishedAt' => CarbonImmutable::createFromTimestampUTC($publishedAt)->toIso8601String(),
            ];

            if (count($items) === self::ITEMS_PER_SOURCE) {
                break;
            }
        }

        return $items;
    }

    private function plainText(string $html): string
    {
        return Str::squish(html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5));
    }
}
