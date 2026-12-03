<?php

namespace App\Support;

use DOMDocument;
use DOMNode;
use DOMXPath;

final class ContentIcons
{
    private const PATTERN = '~(\p{Extended_Pictographic}[\x{FE0E}\x{FE0F}]?[\x{1F3FB}-\x{1F3FF}]?(?:\x{200D}\p{Extended_Pictographic}[\x{FE0E}\x{FE0F}]?[\x{1F3FB}-\x{1F3FF}]?)*|[✓✔✅])~u';

    private const EMOJI = [
        '🙏' => 'hand-raised', '❤' => 'heart', '🎵' => 'musical-note', '🔥' => 'fire',
        '👁' => 'eye', '🎯' => 'viewfinder-circle', '🎓' => 'academic-cap', '📡' => 'signal',
        '📧' => 'envelope', '📱' => 'device-phone-mobile', '▶' => 'play-circle', '📘' => 'book-open',
        '📖' => 'book-open', '📚' => 'book-open', '📷' => 'camera', '🐦' => 'paper-airplane',
        '✈' => 'paper-airplane', '🏦' => 'building-library', '💳' => 'credit-card', '🌐' => 'globe-alt',
        '🌍' => 'globe-alt', '🎥' => 'video-camera', '🎙' => 'microphone', '📅' => 'calendar-days',
        '✓' => 'check-circle', '✔' => 'check-circle', '✅' => 'check-circle', '🕊' => 'paper-airplane',
        '💧' => 'heart', '🌱' => 'arrow-trending-up', '📍' => 'map-pin', '💻' => 'computer-desktop',
        '🔁' => 'arrow-path', '💡' => 'light-bulb', '🤝' => 'user-group', '👥' => 'user-group',
        '💬' => 'chat-bubble-left-right', '📞' => 'phone', '👉' => 'arrow-right', '⏰' => 'clock',
    ];

    private const ALIASES = [
        'book' => 'book-open', 'people' => 'user-group', 'sun' => 'sun', 'user' => 'user',
        'calendar' => 'calendar-days', 'play' => 'play-circle', 'file' => 'document-text',
        'globe' => 'globe-alt', 'star' => 'star', 'bag' => 'shopping-bag', 'cart' => 'shopping-cart',
        'truck' => 'truck', 'arrow' => 'arrow-up-right',
        'chevron-left' => 'chevron-left', 'chevron-right' => 'chevron-right',
    ];

    /** Render only trusted, installed Heroicons geometry, shared by Blade and CMS content. */
    public static function paths(string $name): string
    {
        $name = self::ALIASES[$name] ?? $name;
        if (! in_array($name, [...array_values(self::EMOJI), ...array_values(self::ALIASES)], true)) {
            $name = 'star';
        }
        static $paths = [];
        if (! isset($paths[$name])) {
            $svg = file_get_contents(__DIR__.'/../../vendor/blade-ui-kit/blade-heroicons/resources/svg/o-'.$name.'.svg');
            $paths[$name] = trim(preg_replace('~^<svg\b[^>]*>|</svg>\s*$~', '', $svg));
        }

        return $paths[$name];
    }

    /** Replace decorative emoji in already-sanitized HTML, preserving attributes and code samples. */
    public static function replace(string $html): string
    {
        if (! preg_match(self::PATTERN, $html)) {
            return $html;
        }
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><html><body><div id="content-icons-root">'.$html.'</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $document->getElementById('content-icons-root');
        $xpath = new DOMXPath($document);
        $nodes = iterator_to_array($xpath->query('.//text()[not(ancestor::code or ancestor::pre or ancestor::script or ancestor::style or ancestor::svg)]', $root));

        foreach ($nodes as $node) {
            if (! preg_match(self::PATTERN, $node->nodeValue)) {
                continue;
            }
            $fragment = $document->createDocumentFragment();
            foreach (preg_split(self::PATTERN, $node->nodeValue, -1, PREG_SPLIT_DELIM_CAPTURE) as $part) {
                $key = preg_replace('~[\x{FE0E}\x{FE0F}\x{1F3FB}-\x{1F3FF}]~u', '', $part);
                if (! preg_match(self::PATTERN, $part) || in_array($key, ['©', '®', '™'], true)) {
                    $fragment->appendChild($document->createTextNode($part));

                    continue;
                }
                $name = self::EMOJI[$key] ?? 'book-open';
                $svg = '<svg xmlns="http://www.w3.org/2000/svg" class="icon content-icon" data-content-icon="'.$name.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false">'.self::paths($name).'</svg>';
                $icon = $document->createDocumentFragment();
                $icon->appendXML($svg);
                $fragment->appendChild($icon);
            }
            $node->parentNode->replaceChild($fragment, $node);
        }

        return implode('', array_map(fn (DOMNode $child): string => $document->saveHTML($child), iterator_to_array($root->childNodes)));
    }
}
