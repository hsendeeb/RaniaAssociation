<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class LessonHtmlSanitizer
{
    private static ?HtmlSanitizer $sanitizer = null;

    /**
     * Sanitize rich-text lesson HTML using a strict element and scheme allow-list.
     */
    public static function clean(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        if (trim($html) === '') {
            return $html;
        }

        return self::sanitizer()->sanitize($html);
    }

    private static function sanitizer(): HtmlSanitizer
    {
        if (self::$sanitizer !== null) {
            return self::$sanitizer;
        }

        $textAttrs = ['dir', 'lang'];

        $config = (new HtmlSanitizerConfig)
            ->defaultAction(HtmlSanitizerAction::Drop)
            ->allowLinkSchemes(['http', 'https', 'mailto'])
            ->allowRelativeLinks(false)
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeMedias(true)
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->allowElement('p', $textAttrs)
            ->allowElement('br')
            ->allowElement('hr')
            ->allowElement('h1', $textAttrs)
            ->allowElement('h2', $textAttrs)
            ->allowElement('h3', $textAttrs)
            ->allowElement('h4', $textAttrs)
            ->allowElement('h5', $textAttrs)
            ->allowElement('h6', $textAttrs)
            ->allowElement('strong', $textAttrs)
            ->allowElement('b', $textAttrs)
            ->allowElement('em', $textAttrs)
            ->allowElement('i', $textAttrs)
            ->allowElement('u', $textAttrs)
            ->allowElement('s', $textAttrs)
            ->allowElement('del', $textAttrs)
            ->allowElement('sub')
            ->allowElement('sup')
            ->allowElement('blockquote', $textAttrs)
            ->allowElement('pre', $textAttrs)
            ->allowElement('code', $textAttrs)
            ->allowElement('ul', $textAttrs)
            ->allowElement('ol', [...$textAttrs, 'start'])
            ->allowElement('li', $textAttrs)
            ->allowElement('div', $textAttrs)
            ->allowElement('span', $textAttrs)
            ->allowElement('figure', $textAttrs)
            ->allowElement('figcaption', $textAttrs)
            ->allowElement('table', $textAttrs)
            ->allowElement('thead')
            ->allowElement('tbody')
            ->allowElement('tfoot')
            ->allowElement('tr')
            ->allowElement('th', [...$textAttrs, 'colspan', 'rowspan'])
            ->allowElement('td', [...$textAttrs, 'colspan', 'rowspan'])
            ->allowElement('a', [...$textAttrs, 'href', 'title', 'target'])
            ->allowElement('img', ['src', 'alt', 'title', 'width', 'height'])
            ->withMaxInputLength(200_000);

        return self::$sanitizer = new HtmlSanitizer($config);
    }
}
