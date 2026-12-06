<?php

declare(strict_types=1);

namespace App\Support;

final class SameOriginUrl
{
    public static function resolve(string $candidate, string $appUrl): string
    {
        $candidateParts = parse_url($candidate);
        $appParts = parse_url($appUrl);

        if (! is_array($candidateParts) || ! is_array($appParts)) {
            return $appUrl;
        }

        if (isset($candidateParts['user']) || isset($candidateParts['pass'])) {
            return $appUrl;
        }

        $candidateScheme = strtolower((string) ($candidateParts['scheme'] ?? ''));
        $appScheme = strtolower((string) ($appParts['scheme'] ?? ''));
        $candidateHost = strtolower((string) ($candidateParts['host'] ?? ''));
        $appHost = strtolower((string) ($appParts['host'] ?? ''));

        if ($candidateScheme === '' || $candidateHost === '' || $appHost === '') {
            return $appUrl;
        }

        if ($candidateScheme !== $appScheme || $candidateHost !== $appHost) {
            return $appUrl;
        }

        $candidatePort = $candidateParts['port'] ?? self::defaultPort($candidateScheme);
        $appPort = $appParts['port'] ?? self::defaultPort($appScheme);

        if ($candidatePort !== $appPort) {
            return $appUrl;
        }

        return $candidate;
    }

    private static function defaultPort(string $scheme): int
    {
        return $scheme === 'https' ? 443 : 80;
    }
}
