<?php

namespace App\Support;

class KiwiRobots
{
    /** robots.txt: blocks everything unless the site is explicitly indexable (KIWI_STAGING_NOINDEX=false). */
    public static function text(bool $indexable, ?string $canonical = null): string
    {
        if (! $indexable) {
            return "User-agent: *\nDisallow: /\n";
        }

        return "User-agent: *\nAllow: /\n".($canonical ? 'Sitemap: '.rtrim($canonical, '/')."/sitemap.xml\n" : '');
    }

    public static function response(bool $indexable, ?string $canonical = null)
    {
        return response(self::text($indexable, $canonical), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
