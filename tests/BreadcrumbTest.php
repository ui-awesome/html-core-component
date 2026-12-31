<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Breadcrumb, Item};
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Hr;

/**
 * Unit tests for the {@see Breadcrumb} component.
 */
#[Group('breadcrumb')]
final class BreadcrumbTest extends TestCase
{
    public function testActive(): void
    {
        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol>
            <li>
            <a href="/" aria-current="page">Home</a>
            </li>
            <li>
            Chairs
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->items(new Item('Home', '/', active: true), new Item('Chairs', active: false))
                ->render(),
            'Items must be able to choose the current page.',
        );
    }

    public function testCurrentPath(): void
    {
        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol>
            <li>
            <a href="/">Home</a>
            </li>
            <li>
            <a href="/chairs" aria-current="page">Chairs</a>
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->currentPath('/chairs')
                ->items(new Item('Home', '/'), new Item('Chairs', '/chairs'))
                ->render(),
            'Link to the current page must stay a link and be announced.',
        );
    }

    public function testElementsKeepTheirMarkup(): void
    {
        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol class="breadcrumb-list">
            <li class="breadcrumb-item">
            <b>Home</b>
            </li>
            <li class="breadcrumb-item">
            <hr>
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->theme(NamedTheme::create())
                ->class(null)
                ->items(new Markup('<b>Home</b>'), Hr::tag(), new Markup(''))
                ->render(),
            'Breadcrumb has no part for a divider.',
        );
    }

    public function testLabel(): void
    {
        self::assertSame(
            <<<HTML
            <nav aria-label="Ruta">
            <ol>
            <li aria-current="page">
            Inicio
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->addAriaAttribute('label', 'Ruta')
                ->items(new Item('Inicio'))->render(),
            'Label must be translatable.',
        );
    }

    public function testLinkOfLastItemIsNotCurrentWithoutPath(): void
    {
        self::assertStringNotContainsString(
            'aria-current',
            Breadcrumb::tag()
                ->items(new Item('Home', '/'), new Item('Catalog', '/catalog'))
                ->render(),
            'A link can lead to the parent of the page.',
        );
    }

    public function testRender(): void
    {
        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol>
            <li>
            <a href="/">Home</a>
            </li>
            <li>
            Catalog
            </li>
            <li aria-current="page">
            Chairs
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->items(new Item('Home', '/'), new Item('Catalog'), new Item('Chairs'))
                ->render(),
            'Last item without a link must be the current page.',
        );
    }

    public function testRenderEmpty(): void
    {
        self::assertSame('', Breadcrumb::tag()->render(), 'Breadcrumb needs items.');
        self::assertSame(
            '',
            Breadcrumb::tag()
                ->items(new Item('Home', '/', visible: false))
                ->render(),
            'Breadcrumb needs visible items.',
        );
    }

    public function testSeparator(): void
    {
        $breadcrumb = Breadcrumb::tag()->items(
            new Item('Home', '/'),
            new Item('Chairs'),
            new Markup(''),
        );

        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol>
            <li>
            <a href="/">Home</a>
            </li>
            <li>
            <span aria-hidden="true">&gt;</span>
            Chairs
            </li>
            </ol>
            </nav>
            HTML,
            $breadcrumb
                ->separator('>')
                ->render(),
            'Separator must be encoded and hidden from assistive technology.',
        );
        self::assertStringContainsString(
            '<span aria-hidden="true"><svg></svg></span>',
            $breadcrumb
                ->separator(new Markup('<svg></svg>'))
                ->render(),
            'Separator must accept markup.',
        );
        self::assertStringNotContainsString(
            '<span',
            $breadcrumb
                ->separator('>')
                ->separator(null)
                ->render(),
            'Separator must be removed.',
        );
        self::assertStringNotContainsString(
            '<span',
            $breadcrumb
                ->separator('>')
                ->items(
                    new Item('Hidden', visible: false),
                    new Item('Home'),
                )
                ->render(),
            'First visible item must have no separator.',
        );
    }

    public function testTheme(): void
    {
        self::assertSame(
            <<<HTML
            <nav class="breadcrumb-root" aria-label="breadcrumb">
            <ol class="breadcrumb-list">
            <li class="breadcrumb-item">
            <a class="breadcrumb-link" href="/"><span class="breadcrumb-icon" aria-hidden="true">H</span><span class="breadcrumb-label">Home</span></a>
            </li>
            <li class="breadcrumb-item breadcrumb-item-disabled">
            <span class="breadcrumb-separator" aria-hidden="true">/</span>
            <a class="breadcrumb-link breadcrumb-link-disabled" role="link" aria-disabled="true"><span class="breadcrumb-label">Private</span></a>
            </li>
            <li class="breadcrumb-item breadcrumb-item-active">
            <span class="breadcrumb-separator" aria-hidden="true">/</span>
            <a class="breadcrumb-link breadcrumb-link-active" href="/chairs" aria-current="page"><span class="breadcrumb-label">Chairs</span></a>
            <ul>
            <li class="breadcrumb-item">
            <span class="breadcrumb-text"><span class="breadcrumb-label">Oak</span></span>
            </li>
            <li class="breadcrumb-item">
            <span class="breadcrumb-separator" aria-hidden="true">/</span>
            <a class="breadcrumb-link" href="/pine"><span class="breadcrumb-label">Pine</span></a>
            </li>
            </ul>
            </li>
            </ol>
            </nav>
            HTML,
            Breadcrumb::tag()
                ->theme(NamedTheme::create())
                ->currentPath('/chairs')
                ->separator('/')
                ->items(
                    new Item('Home', '/', icon: 'H'),
                    new Item('Private', '/private', disabled: true),
                    new Item('Chairs', '/chairs', items: [new Item('Oak'), new Item('Pine', '/pine')]),
                )
                ->render(),
            'Parts must be themed.',
        );
    }
}
