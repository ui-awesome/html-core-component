<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use Dom\{Element, HTMLDocument};
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\tests\provider\ComponentProvider;
use uiawesome\html\core\component\tests\support\NamedTheme;
use UnitEnum;

/**
 * Unit tests for the HTML5 and ARIA rules that the markup of every component follows, read by an HTML5 parser.
 *
 * {@see ComponentProvider} for test case data providers.
 */
#[Group('markup')]
final class MarkupTest extends TestCase
{
    /**
     * @phpstan-param BaseComponent<covariant UnitEnum> $component
     */
    #[DataProviderExternal(ComponentProvider::class, 'components')]
    public function testMarkupFollowsSpecification(BaseComponent $component): void
    {
        foreach ([$component, $component->theme(NamedTheme::create())] as $variant) {
            $html = $variant->render();

            $document = HTMLDocument::createFromString("<!DOCTYPE html><html><head></head><body>{$html}</body></html>");

            self::assertSame(
                $html,
                $document->body?->innerHTML,
                'Parser must not have to repair the markup.',
            );
            self::assertCount(
                0,
                $document->querySelectorAll('ul > :not(li), ol > :not(li), :not(ul, ol) > li'),
                'Lists must contain only list items, and list items must be in a list.',
            );
            self::assertCount(
                0,
                $document->querySelectorAll('a a, a button, button a, button button, nav nav'),
                'Links, buttons and landmarks must not be nested.',
            );
            self::assertCount(
                0,
                $document->querySelectorAll('button:not([type="button"]), a[aria-disabled][href]'),
                'Buttons must not submit forms, and disabled links must not lead anywhere.',
            );

            foreach ($document->querySelectorAll('[aria-controls]') as $button) {
                self::assertInstanceOf(
                    Element::class,
                    $document->getElementById((string) $button->getAttribute('aria-controls')),
                    'Controlled element must exist.',
                );
            }
        }
    }
}
