<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Dropdown, Item, Menu, NavBar, Toggle};
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\part\{MenuPart, NavBarPart};
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\theme\{Recipe, Theme};

/**
 * Unit tests for the {@see NavBar} component.
 */
#[Group('navbar')]
final class NavBarTest extends TestCase
{
    public function testBrand(): void
    {
        self::assertSame(
            <<<HTML
            <nav>
            <span>Tea &amp; coffee</span>
            </nav>
            HTML,
            NavBar::tag()
                ->brand('Tea & coffee')
                ->render(),
            'Brand without a link must be text, also when it is alone.',
        );
        self::assertSame(
            <<<HTML
            <nav>
            <a href="/"><img src="/logo.svg" alt="Acme"></a>
            </nav>
            HTML,
            NavBar::tag()
                ->brand('Old', '/old')
                ->brand(new Markup('<img src="/logo.svg" alt="Acme">'), '/')
                ->render(),
            'Brand must accept markup.',
        );
    }

    public function testBrandTheme(): void
    {
        self::assertSame(
            <<<HTML
            <nav class="navbar-root">
            <div class="navbar-container">
            <span class="navbar-brand">Acme</span>
            </div>
            </nav>
            HTML,
            NavBar::tag()
                ->theme(NamedTheme::create())
                ->brand('Acme')
                ->toggle('Menu')
                ->render(),
            'Button and its element must not be rendered without anything to show.',
        );
    }

    public function testCollapseIdOfCaller(): void
    {
        self::assertSame(
            <<<HTML
            <nav id="main">
            <button type="button" aria-controls="links" aria-expanded="false">Menu</button>
            <div id="links">
            Text
            </div>
            </nav>
            HTML,
            NavBar::tag()
                ->id('main')
                ->toggle('Menu')
                ->content('Text')
                ->part(
                    NavBarPart::COLLAPSE,
                    ['id' => 'links'],
                )
                ->render(),
            'Button must refer to the identifier of the caller.',
        );
    }

    public function testMenu(): void
    {
        $navBar = NavBar::tag()
            ->brand('Acme')
            ->menu(
                Menu::tag()
                    ->class('links')
                    ->items(new Item('Home', '/')),
            );

        self::assertSame(
            <<<HTML
            <nav>
            <span>Acme</span>
            <ul class="links wide">
            <li>
            <a href="/">Home</a>
            </li>
            </ul>
            <form role="search"></form>
            </nav>
            HTML,
            $navBar
                ->content(new Markup('<form role="search"></form>'))
                ->part(
                    NavBarPart::MENU,
                    'wide',
                )
                ->render(),
            'Content must come after the menu.',
        );
        self::assertSame(
            <<<HTML
            <nav>
            <span>Acme</span>
            </nav>
            HTML,
            $navBar
                ->menu(null)
                ->render(),
            'Menu must be removed.',
        );
    }

    public function testRenderEmpty(): void
    {
        self::assertSame(
            '',
            NavBar::tag()
                ->toggle('Menu')
                ->render(),
            'Navbar needs a brand, a menu or content.',
        );
    }

    public function testTheme(): void
    {
        self::assertSame(
            <<<HTML
            <nav class="navbar-root" id="main" aria-label="Main">
            <div class="navbar-container">
            <a class="navbar-brand" href="/">Acme</a>
            <button class="navbar-toggle" type="button" aria-controls="main-menu" aria-expanded="false"><span class="navbar-toggle-icon" aria-hidden="true"></span><span class="navbar-toggle-label">Menu &amp; more</span></button>
            <div class="navbar-collapse" id="main-menu">
            <ul class="navbar-menu own">
            <li class="menu-item">
            <a class="menu-link" href="/orders"><span class="menu-label">Orders</span></a>
            </li>
            <li class="menu-item menu-item-dropdown" id="account">
            <button class="menu-toggle" type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul class="dropdown-list" id="account-menu">
            <li class="dropdown-item">
            <a class="dropdown-link" href="/profile"><span class="dropdown-label">Profile</span></a>
            </li>
            </ul>
            </li>
            </ul>
            </div>
            </div>
            </nav>
            HTML,
            NavBar::tag()
                ->id('main')
                ->addAriaAttribute('label', 'Main')
                ->theme(NamedTheme::create())
                ->brand('Acme', '/')
                ->toggle('Menu & more')
                ->menu(
                    Menu::tag()
                        ->class('own')
                        ->items(
                            new Item('Orders', '/orders'),
                            Dropdown::tag()
                                ->id('account')
                                ->content('Account')
                                ->items(new Item('Profile', '/profile')),
                        ),
                )
                ->render(),
            'Theme must reach the menu and its dropdown.',
        );
    }

    public function testThemeOfMenu(): void
    {
        $menu = Menu::tag()
            ->theme(Theme::compose()->with(MenuPart::ROOT, 'own'))
            ->items(new Item('Home', '/'));

        self::assertStringContainsString(
            "<ul class=\"own\">\n<li>\n",
            NavBar::tag()
                ->theme(NamedTheme::create())
                ->menu($menu)
                ->render(),
            'Theme of the menu must win inside it.',
        );
    }

    public function testThemeOfMenuWithoutButton(): void
    {
        self::assertSame(
            <<<HTML
            <nav class="navbar-root" id="main">
            <div class="navbar-container">
            <span class="navbar-brand">Acme</span>
            <ul class="navbar-menu">
            <li class="menu-item">
            <a class="menu-link" href="/orders"><span class="menu-label">Orders</span></a>
            </li>
            </ul>
            Open
            </div>
            </nav>
            HTML,
            NavBar::tag()
                ->theme(NamedTheme::create())
                ->id('main')
                ->brand('Acme')
                ->menu(Menu::tag()->items(new Item('Orders', '/orders')))
                ->content('Open')
                ->part(
                    NavBarPart::COLLAPSE,
                    'own',
                )
                ->render(),
            'Menu that no button can open must not have the element that hides it.',
        );
    }

    public function testThemeWithRecipeForButton(): void
    {
        $theme = Theme::compose()->with(
            NavBarPart::TOGGLE,
            new Recipe(
                Toggle::class,
                [
                    'aria-expanded' => 'true',
                    'class' => 'toggler',
                ],
                static fn(Toggle $toggle): Toggle => $toggle->addDataAttribute(
                    'bs-target',
                    "#{$toggle->controls}",
                ),
            ),
        );

        self::assertStringContainsString(
            '<button class="toggler" type="button" aria-controls="main-menu" aria-expanded="false" '
            . 'data-bs-target="#main-menu">Menu</button>',
            NavBar::tag()
                ->id('main')
                ->theme($theme)
                ->toggle('Menu')
                ->content('Text')
                ->render(),
            'Recipe must read the identifier, and the theme must not change the state.',
        );
    }

    public function testThrowLogicExceptionWhenBrandLinkHasNoName(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('a'),
        );

        NavBar::tag()
            ->brand(new Markup('<img src="/logo.svg" alt="">'), '/')
            ->render();
    }

    public function testToggle(): void
    {
        $navBar = NavBar::tag()->content('Text');

        self::assertMatchesRegularExpression(
            '/^<nav>\n<button type="button" aria-controls="(menu-[0-9a-f]{16})" aria-expanded="false">Menu<\/button>\n'
            . '<div id="\1">\nText\n<\/div>\n<\/nav>$/',
            $navBar
                ->toggle('Menu')
                ->render(),
            'Button must refer to the generated identifier.',
        );
        self::assertSame(
            <<<HTML
            <nav>
            Text
            </nav>
            HTML,
            $navBar
                ->toggle('Menu')
                ->toggle(null)
                ->render(),
            'Button must be removed.',
        );
    }
}
