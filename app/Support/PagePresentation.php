<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

final class PagePresentation
{
    /**
     * Derive a layout from the current CMS HTML without changing stored content.
     *
     * @return array{hero: ?string, body: string, navigation: array<int, array{id: string, title: string, label: string}>, preview: array<int, string>, previewLabel: string}
     */
    public static function make(?string $html): array
    {
        $safe = SafeHtml::clean($html);
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><html><body><div id="presentation-root">'.$safe.'</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xpath = new DOMXPath($document);
        $root = $document->getElementById('presentation-root');
        $sections = iterator_to_array($xpath->query('.//section[not(ancestor::section)]', $root));
        $result = ['hero' => null, 'body' => $safe, 'navigation' => [], 'preview' => [], 'previewLabel' => ''];
        $first = $sections[0] ?? null;
        $heading = $first ? $xpath->query('.//h1 | .//h2', $first)->item(0) : null;

        if (! $heading) {
            return $result;
        }

        $title = $document->createElement('h1');
        foreach ($heading->attributes as $attribute) {
            $title->setAttribute($attribute->name, $attribute->value);
        }
        while ($heading->firstChild) {
            $title->appendChild($heading->firstChild);
        }
        $heading->parentNode->replaceChild($title, $heading);
        self::label($title);
        $result['hero'] = $document->saveHTML($first);
        $first->parentNode->removeChild($first);

        foreach (array_slice($sections, 1) as $index => $section) {
            $heading = $section->getElementsByTagName('h2')->item(0);
            if (! $heading) {
                continue;
            }
            $label = self::label($heading);
            $type = self::type($label);
            self::addClass($section, 'story-section story-'.$type);
            $inner = self::children($section)[0] ?? $section;
            self::addClass($inner, 'story-section-inner');
            if (! $heading->hasAttribute('id')) {
                $id = 'isi-bagian-'.($index + 1);
                while ($document->getElementById($id)) {
                    $id .= '-isi';
                }
                $heading->setAttribute('id', $id);
            }
            if ($label !== '') {
                $result['navigation'][] = ['id' => $heading->getAttribute('id'), 'title' => self::text($heading), 'label' => $label];
            }

            foreach (iterator_to_array($section->getElementsByTagName('div')) as $group) {
                $children = self::children($group);
                $cards = array_filter($children, fn (DOMElement $child): bool => $child->getElementsByTagName('h3')->length === 1 && $child->getElementsByTagName('h2')->length === 0);
                if (count($cards) < 2 || count($cards) !== count($children)) {
                    continue;
                }
                self::addClass($group, 'story-card-grid story-columns-'.min(4, count($cards)));
                foreach ($cards as $card) {
                    self::addClass($card, 'story-card');
                    $marker = self::children($card)[0] ?? null;
                    if ($marker?->tagName === 'div' && $marker->getElementsByTagName('h3')->length === 0 && mb_strlen(self::text($marker)) < 8) {
                        self::addClass($marker, 'story-marker');
                    }
                }
                if (! $result['preview'] && ! in_array($type, ['overview', 'steps'])) {
                    $result['preview'] = array_map(fn (DOMElement $card): string => self::text($card->getElementsByTagName('h3')->item(0)), array_values($cards));
                    $result['previewLabel'] = $label;
                }
            }

            foreach ($xpath->query('.//div[not(*)] | .//p', $section) as $node) {
                if (preg_match('/^["“]/u', self::text($node))) {
                    self::addClass($node, 'story-quote');
                }
            }
            foreach ($xpath->query('.//div[span[1]]', $section) as $item) {
                $span = $item->getElementsByTagName('span')->item(0);
                if ($span && preg_match('/^\d+$/', self::text($span))) {
                    self::addClass($item, 'story-agenda-item');
                }
            }
            foreach ($section->getElementsByTagName('table') as $table) {
                self::addClass($table, 'story-curriculum');
                $labels = array_map(fn (DOMNode $cell): string => self::text($cell), iterator_to_array($table->getElementsByTagName('th')));
                foreach ($table->getElementsByTagName('tr') as $row) {
                    foreach ($row->getElementsByTagName('td') as $column => $cell) {
                        $cell->setAttribute('data-label', $labels[$column] ?? '');
                    }
                }
            }
            if ($type === 'gallery') {
                foreach ($xpath->query('.//div[count(div) = 4]', $section) as $gallery) {
                    self::addClass($gallery, 'story-gathering-grid');
                }
            }
        }

        $result['body'] = implode('', array_map(fn (DOMNode $child): string => $document->saveHTML($child), iterator_to_array($root->childNodes)));

        return $result;
    }

    private static function label(DOMElement $heading): string
    {
        $node = $heading->previousSibling;
        while ($node && ! $node instanceof DOMElement) {
            $node = $node->previousSibling;
        }
        if ($node instanceof DOMElement && $node->tagName === 'div' && $node->childElementCount === 0) {
            self::addClass($node, 'story-kicker');

            return self::text($node);
        }

        return '';
    }

    private static function type(string $label): string
    {
        foreach (['program' => 'choices', 'format pelaksanaan' => 'formats', 'struktur pembelajaran' => 'curriculum', 'kerangka' => 'pillars', 'proses' => 'steps', 'cara kerja' => 'steps', 'fungsi' => 'renewal', 'pola pipa' => 'agenda', 'galeri' => 'gallery', 'arsip' => 'episodes', 'siaran' => 'broadcast', 'fondasi' => 'foundation', 'struktur pelayanan' => 'team', 'perjalanan' => 'history', 'hubungi' => 'channels', 'donasi' => 'donation', 'kemitraan' => 'partners', 'volunteer' => 'volunteer', 'tentang' => 'overview'] as $keyword => $type) {
            if (str_contains(mb_strtolower($label), $keyword)) {
                return $type;
            }
        }

        return $label === '' ? 'invitation' : 'content';
    }

    /** @return array<int, DOMElement> */
    private static function children(DOMElement $element): array
    {
        return array_values(array_filter(iterator_to_array($element->childNodes), fn (DOMNode $child): bool => $child instanceof DOMElement));
    }

    private static function text(DOMNode $node): string
    {
        return trim(preg_replace('/\s+/u', ' ', $node->textContent));
    }

    private static function addClass(DOMElement $element, string $class): void
    {
        $element->setAttribute('class', trim($element->getAttribute('class').' '.$class));
    }
}
