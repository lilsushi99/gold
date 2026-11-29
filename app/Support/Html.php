<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

/** Allow-list sanitiser for editor-written rich text (case studies, blog posts). */
class Html
{
    private const TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote', 'a', 'img', 'figure', 'figcaption', 'hr', 'span'];
    private const ATTRS = ['a' => ['href', 'title', 'target', 'rel'], 'img' => ['src', 'alt', 'title', 'width', 'height']];

    /** Plain text with blank lines becomes paragraphs; HTML is filtered through the allow-list. */
    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }
        if (! preg_match('/<\s*(p|ul|ol|h[2-4]|blockquote|figure|div)\b/i', $html)) {
            // Plain-ish text: blank lines become paragraphs, single newlines become <br>; inline tags are kept (then sanitised below).
            $paras = preg_split('/\n{2,}/', str_replace("\r\n", "\n", $html));
            $html = implode('', array_map(fn ($p) => '<p>' . nl2br(trim($p), false) . '</p>', array_filter($paras, fn ($p) => trim($p) !== '')));
        }
        $prev = libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        $root = $doc->getElementById('root');
        if (! $root) {
            return e(strip_tags($html));
        }
        self::walk($root);
        $out = '';
        foreach ($root->childNodes as $c) {
            $out .= $doc->saveHTML($c);
        }

        return $out;
    }

    private static function safeUrl(string $u): bool
    {
        $p = preg_replace('/[\x00-\x20\x7F]+/', '', $u);

        return ! preg_match('/^[a-z][a-z0-9+.\-]*:/i', $p) || preg_match('/^(https?|mailto|tel):/i', $p);
    }

    private static function walk(DOMElement $el): void
    {
        foreach (iterator_to_array($el->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }
            $name = strtolower($child->tagName);
            if (! in_array($name, self::TAGS, true)) {
                if (in_array($name, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'svg', 'math', 'link', 'meta'], true)) {
                    $el->removeChild($child);
                } else {                                         // unwrap unknown harmless tags (div, font...)
                    self::walk($child);
                    while ($child->firstChild) {
                        $el->insertBefore($child->firstChild, $child);
                    }
                    $el->removeChild($child);
                }
                continue;
            }
            foreach (iterator_to_array($child->attributes) as $attr) {
                $n = strtolower($attr->nodeName);
                if (! in_array($n, self::ATTRS[$name] ?? [], true) || (in_array($n, ['href', 'src'], true) && ! self::safeUrl($attr->nodeValue))) {
                    $child->removeAttributeNode($attr);
                }
            }
            if ($name === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
            self::walk($child);
        }
    }
}
