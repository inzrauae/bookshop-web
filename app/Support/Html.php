<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Whitelist sanitiser for the admin rich-text editor (Quill).
 * Keeps simple formatting only; removes scripts, styles, event handlers and unsafe links.
 */
class Html
{
    private const ALLOWED = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'blockquote', 'ul', 'ol', 'li', 'a', 'h2', 'h3'];

    private const DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'template', 'noscript', 'link', 'meta', 'head', 'title', 'img', 'video', 'audio', 'canvas'];

    private const ALIGN_CLASS = '/^ql-align-(center|right|justify)$/';

    public static function clean(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return null;
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementsByTagName('div')->item(0);
        if (! $root) {
            return null;
        }
        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        $out = trim($out);

        $visible = preg_replace('/[\s\x{00A0}]+/u', '', html_entity_decode(strip_tags($out), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $visible === '' ? null : $out;
    }

    /** True when the text was written with the rich editor (contains HTML tags). */
    public static function isHtml(?string $text): bool
    {
        return (bool) preg_match('/<(p|br|ul|ol|li|strong|em|b|i|u|s|strike|blockquote|a|h2|h3)[\s>\/]/i', (string) $text);
    }

    /** Rich text → safe HTML; plain text (older entries) → paragraphs. */
    public static function render(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }
        if (self::isHtml($text)) {
            return self::clean($text) ?? '';
        }

        return collect(preg_split("/\R{2,}/", $text))
            ->map(fn ($p) => '<p>' . nl2br(e(trim($p)), false) . '</p>')
            ->implode('');
    }

    /** Plain-text version for meta tags, search snippets and WhatsApp messages. */
    public static function toText(?string $text): string
    {
        $html = self::render($text);
        $html = preg_replace('/<\/(p|li|h2|h3|blockquote)>|<br\s*\/?>/i', ' ', $html);
        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $plain)));
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }
            if (! $child instanceof DOMElement) {
                $node->removeChild($child); // comments, processing instructions, CDATA
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);
                continue;
            }

            self::walk($child);

            if (! in_array($tag, self::ALLOWED, true)) {
                // Unknown wrapper (span, div, font...): keep its content, drop the tag
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            self::cleanAttributes($child, $tag);
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $href = $tag === 'a' ? trim($el->getAttribute('href')) : null;
        $start = $tag === 'ol' ? trim($el->getAttribute('start')) : '';
        $classes = array_values(array_filter(
            preg_split('/\s+/', $el->getAttribute('class')),
            fn ($c) => preg_match(self::ALIGN_CLASS, $c)
        ));

        foreach (iterator_to_array($el->attributes) as $attr) {
            $el->removeAttribute($attr->nodeName);
        }

        if (preg_match('/^[1-9][0-9]{0,3}$/', $start)) {
            $el->setAttribute('start', $start);
        }

        if ($classes && in_array($tag, ['p', 'li', 'h2', 'h3', 'blockquote'], true)) {
            $el->setAttribute('class', implode(' ', $classes));
        }

        if ($tag === 'a' && $href !== null && $href !== '') {
            $isWeb = (bool) preg_match('#^https?://#i', $href);
            $isSafe = $isWeb || preg_match('#^(mailto:|tel:|/(?!/)|\#)#i', $href);
            if ($isSafe) {
                $el->setAttribute('href', $href);
                if ($isWeb) {
                    $el->setAttribute('target', '_blank');
                    $el->setAttribute('rel', 'noopener nofollow');
                }
            }
        }
    }
}
