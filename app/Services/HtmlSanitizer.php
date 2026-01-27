<?php

namespace App\Services;

use DOMDocument;
use DOMElement;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'code', 'pre',
        'h1', 'h2', 'h3', 'ul', 'ol', 'li', 'blockquote',
        'a', 'img', 'span', 'div',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'class'],
        'span' => ['style', 'class'],
        'div' => ['style', 'class'],
        'p' => ['style', 'class'],
        'h1' => ['style', 'class'],
        'h2' => ['style', 'class'],
        'h3' => ['style', 'class'],
        'code' => ['class'],
    ];

    private const SAFE_STYLES = [
        'text-align',
        'background-color',
        'color',
        'font-weight',
        'text-decoration',
        'direction',
        'unicode-bidi',
        'margin',
        'padding',
        'width',
        'height',
        'max-width',
        'display',
        'float',
    ];

    public static function sanitize(string $html): string
    {
        if ($html === '') {
            return '';
        }

        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        self::sanitizeNode($document);

        $output = $document->saveHTML() ?: '';
        return trim($output);
    }

    private static function sanitizeNode(DOMDocument|DOMElement $node): void
    {
        if ($node->hasChildNodes()) {
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child instanceof DOMElement) {
                    if (!in_array($child->tagName, self::ALLOWED_TAGS, true)) {
                        $child->parentNode?->removeChild($child);
                        continue;
                    }

                    self::sanitizeAttributes($child);
                }

                if ($child instanceof DOMElement || $child instanceof DOMDocument) {
                    self::sanitizeNode($child);
                }
            }
        }
    }

    private static function sanitizeAttributes(DOMElement $element): void
    {
        $tag = $element->tagName;
        $allowed = self::ALLOWED_ATTRS[$tag] ?? [];

        foreach (iterator_to_array($element->attributes) as $attr) {
            $name = $attr->name;
            if (!in_array($name, $allowed, true)) {
                $element->removeAttribute($name);
                continue;
            }

            if ($tag === 'a' && $name === 'href') {
                $href = trim($attr->value);
                if (!preg_match('/^(https?:|mailto:|tel:|\\/)/i', $href)) {
                    $element->removeAttribute('href');
                }
            }

            if ($tag === 'img' && $name === 'src') {
                $src = trim($attr->value);
                if (!preg_match('/^(https?:|\\/uploads\\/)/i', $src)) {
                    $element->removeAttribute('src');
                }
            }

            if ($name === 'style') {
                $element->setAttribute('style', self::filterStyles($attr->value));
            }
        }

        if ($tag === 'a') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function filterStyles(string $style): string
    {
        $rules = array_filter(array_map('trim', explode(';', $style)));
        $safe = [];
        foreach ($rules as $rule) {
            [$property, $value] = array_map('trim', explode(':', $rule) + ['', '']);
            if ($property === '' || $value === '') {
                continue;
            }
            if (in_array(strtolower($property), self::SAFE_STYLES, true)) {
                $safe[] = $property . ': ' . $value;
            }
        }
        return implode('; ', $safe);
    }
}
