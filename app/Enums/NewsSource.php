<?php

namespace App\Enums;

enum NewsSource: string
{
    case Nos = 'nos';
    case Nu = 'nu';
    case Tweakers = 'tweakers';
    case Bbc = 'bbc';

    public function feed(): string
    {
        return match ($this) {
            self::Nos => 'https://feeds.nos.nl/nosnieuwsalgemeen',
            self::Nu => 'https://www.nu.nl/rss/Algemeen',
            self::Tweakers => 'https://tweakers.net/feeds/nieuws.xml',
            self::Bbc => 'https://feeds.bbci.co.uk/news/rss.xml',
        };
    }
}
