<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

final class SafeHtml
{
    public static function display(?string $html): string
    {
        return ContentIcons::replace(self::clean($html));
    }

    public static function clean(?string $html): string
    {
        $config = (new HtmlSanitizerConfig)->withMaxInputLength(1_000_000)->allowSafeElements()
            ->allowRelativeLinks()->allowRelativeMedias()
            ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
            ->allowMediaSchemes(['https', 'http'])
            ->dropElement('script')->dropElement('style')->dropElement('iframe')
            ->dropElement('form')->dropElement('button')->dropElement('input')
            ->dropElement('select')->dropElement('textarea');

        return (new HtmlSanitizer($config))->sanitize($html ?? '');
    }

    public static function url(?string $url, string $fallback = '#'): string
    {
        if (! $url) {
            return $fallback;
        }
        if (preg_match('~^/(?!/)[^\\\\]*$~', $url) || str_starts_with($url, '#')) {
            return $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['https', 'http', 'mailto', 'tel'], true) ? $url : $fallback;
    }

    public static function image(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'media/') || str_starts_with($path, 'uploads/')) {
            return '/storage/'.$path;
        }

        return self::url($path, '') ?: null;
    }

    public static function audio(?string $path): ?string
    {
        if (! $path || str_contains($path, '..') || ! preg_match('~^audio/[a-zA-Z0-9._/-]+$~', $path)) {
            return null;
        }

        return '/storage/'.$path;
    }
}
