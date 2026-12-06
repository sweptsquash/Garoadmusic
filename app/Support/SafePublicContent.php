<?php

declare(strict_types=1);

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

final class SafePublicContent
{
    /** @var list<string> */
    private const EMBED_HOSTS = [
        'bandcamp.com',
        'soundcloud.com',
        'youtube.com',
        'youtube-nocookie.com',
    ];

    public static function html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        return self::sanitizer()->sanitize($html);
    }

    public static function httpUrl(mixed $url): ?string
    {
        return self::url($url, ['http', 'https'], null);
    }

    public static function embedUrl(mixed $url): ?string
    {
        return self::url($url, ['https'], self::EMBED_HOSTS);
    }

    /**
     * @return list<array{name: string, url: string}>
     */
    public static function links(mixed $links): array
    {
        if (! is_array($links)) {
            return [];
        }

        $safe = [];

        foreach ($links as $link) {
            if (! is_array($link)) {
                continue;
            }

            $url = self::httpUrl($link['url'] ?? null);
            $name = is_string($link['name'] ?? null) ? trim(strip_tags($link['name'])) : '';

            if ($url === null || $name === '') {
                continue;
            }

            $safe[] = [
                'name' => $name,
                'url' => $url,
            ];
        }

        return $safe;
    }

    private static function sanitizer(): HtmlSanitizer
    {
        static $sanitizer = null;

        if (! $sanitizer instanceof HtmlSanitizer) {
            $sanitizer = new HtmlSanitizer(
                (new HtmlSanitizerConfig)
                    ->allowSafeElements()
                    ->allowRelativeLinks()
                    ->allowRelativeMedias()
                    ->allowLinkSchemes(['http', 'https', 'mailto'])
                    ->withMaxInputLength(200_000),
            );
        }

        return $sanitizer;
    }

    /**
     * @param  list<string>  $schemes
     * @param  list<string>|null  $hosts
     */
    private static function url(mixed $url, array $schemes, ?array $hosts): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $url = trim($url);

        if ($url === '' || preg_match('/[\s<>"\'\\\\]/', $url) !== 0) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts)) {
            return null;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($scheme === '' || $host === '' || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        if (preg_match('/\A[a-z0-9.-]+\z/', $host) !== 1) {
            return null;
        }

        if (! in_array($scheme, $schemes, true)) {
            return null;
        }

        if ($hosts !== null && ! self::hostAllowed($host, $hosts)) {
            return null;
        }

        if ($hosts !== null) {
            $port = $parts['port'] ?? null;

            if ($port !== null && $port !== 443) {
                return null;
            }
        }

        return $url;
    }

    /**
     * @param  list<string>  $hosts
     */
    private static function hostAllowed(string $host, array $hosts): bool
    {
        foreach ($hosts as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                return true;
            }
        }

        return false;
    }
}
