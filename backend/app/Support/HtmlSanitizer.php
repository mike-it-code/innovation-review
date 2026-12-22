<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Small allow-list HTML sanitiser for copy written in the admin.
 * HTMLPurifier does not support several HTML5 elements used by the design
 * (figure, figcaption), so this works on PHP's own DOM parser instead.
 */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'h2', 'h3', 'h4', 'h5', 'strong', 'b', 'em', 'i', 'u', 's',
        'small', 'sup', 'sub', 'ul', 'ol', 'li', 'a', 'blockquote', 'figure', 'figcaption',
        'img', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'div', 'span', 'code', 'pre', 'caption',
    ];

    private const DROP_WITH_CHILDREN = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'template', 'noscript'];

    private const ALLOWED_ATTRIBUTES = [
        'class', 'id', 'role', 'aria-label', 'href', 'target', 'rel', 'src', 'alt', 'width', 'height',
        'loading', 'decoding', 'scope', 'colspan', 'rowspan', 'title', 'cite',
    ];

    public static function clean(?string $html): string
    {
        if (! $html) {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="__ir_root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('__ir_root');
        if (! $root) {
            return '';
        }
        self::cleanChildren($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node->nodeType === XML_TEXT_NODE) {
                continue;
            }
            if ($node->nodeType !== XML_ELEMENT_NODE || ! $node instanceof DOMElement) {
                $parent->removeChild($node);
                continue;
            }
            $tag = strtolower($node->tagName);
            if (in_array($tag, self::DROP_WITH_CHILDREN, true)) {
                $parent->removeChild($node);
                continue;
            }
            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unknown wrapper: keep its children, drop the tag itself.
                self::cleanChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }
            self::cleanAttributes($node, $tag);
            self::cleanChildren($node);
        }
    }

    private static function cleanAttributes(DOMElement $element, string $tag): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            $value = trim($attribute->value);
            $allowed = in_array($name, self::ALLOWED_ATTRIBUTES, true);
            if ($name === 'aria-label' && $tag !== 'div') {
                $allowed = false;
            }
            if (! $allowed) {
                $element->removeAttribute($attribute->name);
                continue;
            }
            if (in_array($name, ['href', 'src'], true)) {
                $safe = $value === ''
                    || str_starts_with($value, '/')
                    || str_starts_with($value, '#')
                    || str_starts_with($value, 'http://')
                    || str_starts_with($value, 'https://')
                    || ($name === 'href' && str_starts_with($value, 'mailto:'));
                if (! $safe) {
                    $element->removeAttribute($attribute->name);
                }
            }
            if ($name === 'target') {
                $element->setAttribute('rel', 'noopener');
            }
        }
    }
}
