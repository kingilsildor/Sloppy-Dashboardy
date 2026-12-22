<?php

namespace App\Services;

use App\Exceptions\UnknownWasteAddress;
use App\Exceptions\WasteCalendarUnavailable;
use App\Models\WasteAddress;
use Dom\HTMLDocument;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * @phpstan-type WasteCollection array{date: string, type: string, name: string}
 */
class MijnAfvalwijzer
{
    private const array MONTHS = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];

    /**
     * @return list<WasteCollection>
     *
     * @throws WasteCalendarUnavailable
     */
    public function collections(WasteAddress $address): array
    {
        $path = implode('/', array_map(rawurlencode(...), array_filter([
            $address->postcode,
            (string) $address->house_number,
            (string) $address->addition,
        ])));

        try {
            $response = Http::timeout(8)->withoutRedirecting()->get("https://www.mijnafvalwijzer.nl/nl/{$path}/")->throw();
        } catch (ConnectionException|RequestException $exception) {
            throw new WasteCalendarUnavailable($exception::class);
        }

        if ($response->redirect()) {
            throw new UnknownWasteAddress('The address has no collection days.');
        }

        $collections = $this->parse($response->body());

        if ($collections === []) {
            throw new WasteCalendarUnavailable('The page has no collection days.');
        }

        return $collections;
    }

    /**
     * @return list<WasteCollection>
     */
    private function parse(string $html): array
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $collections = [];

        foreach ($document->querySelectorAll('[id]') as $section) {
            if (! preg_match('/^([a-z]+)-(\d{4})$/', (string) $section->getAttribute('id'), $matches)) {
                continue;
            }

            $month = array_search($matches[1], self::MONTHS, true);

            if ($month === false) {
                continue;
            }

            foreach ($section->querySelectorAll('a[href^="#waste-"]') as $link) {
                $day = (int) preg_replace('/\D+/', '', (string) $link->querySelector('.span-line-break')?->textContent);

                if (! checkdate($month + 1, $day, (int) $matches[2])) {
                    continue;
                }

                $date = sprintf('%s-%02d-%02d', $matches[2], $month + 1, $day);
                $type = Str::after((string) $link->getAttribute('href'), '#waste-');
                $collections["{$date}|{$type}"] = [
                    'date' => $date,
                    'type' => $type,
                    'name' => Str::squish((string) $link->querySelector('.afvaldescr')?->textContent) ?: $type,
                ];
            }
        }

        ksort($collections);

        return array_values($collections);
    }
}
