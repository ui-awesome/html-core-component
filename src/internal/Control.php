<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\internal;

use LogicException;
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\helper\Attributes;

use function preg_match;
use function sprintf;
use function strip_tags;
use function trim;

/**
 * Renders the links and buttons of the components, and rejects the ones that break HTML or cannot be announced.
 */
final class Control
{
    /**
     * Regular expression for the elements that a link or a button cannot contain.
     *
     * @see https://html.spec.whatwg.org/multipage/dom.html#interactive-content
     */
    private const string INTERACTIVE_PATTERN = '/<(?:'
        . '(?:button|details|embed|iframe|label|select|textarea)(?=[\s\/>])'
        . '|a(?=\s)[^>]*\shref\b'
        . '|input(?=[\s\/>])(?![^>]*\stype=["\']?hidden\b)'
        . '|[a-z][^>]*\stabindex\s*='
        . ')/i';
    /**
     * Regular expression for the attributes that name a control without text.
     */
    private const string NAME_PATTERN = '/\s(?:alt|aria-label|aria-labelledby|title)="[^"]*[^"\s]/i';

    /**
     * Renders a link or a button.
     *
     * @param Inline $tag Tag of the control.
     * @param array $attributes Attributes of the control.
     * @param string $content Markup that names the control.
     * @param string $icon Markup of a decorative icon, which names nothing.
     *
     * @throws LogicException if the control contains another interactive element, or if nothing names it.
     *
     * @return string Rendered control.
     *
     * @phpstan-param mixed[] $attributes
     */
    public static function render(Inline $tag, array $attributes, string $content, string $icon = ''): string
    {
        $children = "{$icon}{$content}";

        if (preg_match(self::INTERACTIVE_PATTERN, $children) === 1) {
            throw new LogicException(
                Message::CONTROL_HAS_INTERACTIVE_CONTENT->getMessage($tag->value),
            );
        }

        // The icon is hidden from assistive technology, so its text and attributes do not count.
        if (
            trim(strip_tags($content)) === ''
            && preg_match(self::NAME_PATTERN, sprintf('%s%s', Attributes::render($attributes), $content)) !== 1
        ) {
            throw new LogicException(
                Message::CONTROL_HAS_NO_NAME->getMessage($tag->value),
            );
        }

        return Html::inline(
            $tag,
            $children,
            $attributes,
            encode: false,
        );
    }
}
