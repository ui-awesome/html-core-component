<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Dropdown, Item, Menu};
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\part\{DropdownPart, MenuPart};
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Hr;
use uiawesome\theme\Theme;

/**
 * Unit tests for the {@see Menu} component and its {@see Item} entries.
 */
#[Group('menu')]
final class MenuTest extends TestCase
{
    public function testActive(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/">Home</a>
            </li>
            <li>
            <a href="/orders" aria-current="page">Orders</a>
            </li>
            <li aria-current="page">
            Archive
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->currentPath('/')
                ->items(
                    new Item('Home', '/', active: false),
                    new Item('Orders', '/orders', active: true),
                    new Item('Archive', active: true),
                )
                ->render(),
            'Choice of the item must win over the path.',
        );
    }

    public function testCurrentPath(): void
    {
        $menu = Menu::tag()
            ->currentPath('/orders')
            ->items(
                new Item('Orders', '/orders'),
                new Item('Home', '/'),
                new Item('Text'),
            );

        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/orders" aria-current="page">Orders</a>
            </li>
            <li>
            <a href="/">Home</a>
            </li>
            <li>
            Text
            </li>
            </ul>
            HTML,
            $menu->render(),
            'Only the link to the path must be current.',
        );
        self::assertStringNotContainsString(
            'aria-current',
            $menu
                ->currentPath(null)
                ->render(),
            'No item is current when the path is unknown.',
        );
    }

    public function testDisabled(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a role="link" aria-disabled="true">Reports</a>
            </li>
            <li>
            <a role="link" aria-disabled="true">Soon</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->currentPath('/reports')
                ->items(
                    new Item('Reports', '/reports', disabled: true),
                    new Item('Soon', disabled: true),
                )
                ->render(),
            'Disabled link must not lead anywhere, and must not be the current page.',
        );
    }

    public function testDropdown(): void
    {
        $dropdown = Dropdown::tag()
            ->id('account')
            ->content('Account')
            ->items(new Item('Profile', '/profile'));

        self::assertSame(
            <<<HTML
            <ul>
            <li id="account">
            <button type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul id="account-menu">
            <li>
            <a href="/profile" aria-current="page">Profile</a>
            </li>
            </ul>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->currentPath('/profile')
                ->items($dropdown)
                ->render(),
            'Dropdown must be the list item and take the path of the menu.',
        );
        self::assertStringNotContainsString(
            'aria-current',
            Menu::tag()
                ->currentPath('/profile')
                ->items($dropdown->currentPath('/'))
                ->render(),
            'Path of the dropdown must win.',
        );
        self::assertSame(
            '',
            Menu::tag()
                ->items($dropdown->items())
                ->render(),
            'Dropdown without items must not leave a list item.',
        );
    }

    public function testDropdownTheme(): void
    {
        self::assertSame(
            <<<HTML
            <ul class="menu-root">
            <li class="menu-item menu-item-dropdown item own" id="account" data-item="1">
            <button class="menu-toggle menu-own dropdown-own" type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul class="dropdown-list" id="account-menu">
            <li class="dropdown-item">
            <a class="dropdown-link" href="/profile"><span class="dropdown-label">Profile</span></a>
            </li>
            </ul>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->theme(NamedTheme::create())
                ->part(
                    MenuPart::ITEM,
                    [
                        'class' => 'item',
                        'data-item' => '1',
                    ],
                )
                ->part(
                    MenuPart::TOGGLE,
                    'menu-own',
                )
                ->items(
                    Dropdown::tag()
                        ->id('account')
                        ->class('own')
                        ->part(
                            DropdownPart::TOGGLE,
                            'dropdown-own',
                        )
                        ->content('Account')
                        ->items(new Item('Profile', '/profile')),
                )
                ->render(),
            'Menu must theme the item and the button, and the dropdown its list.',
        );
    }

    public function testDropdownThemeOfItsOwn(): void
    {
        $theme = Theme::compose()
            ->with(
                DropdownPart::LIST,
                'own-list',
            )
            ->with(
                MenuPart::TOGGLE,
                'own-toggle',
            );

        self::assertSame(
            <<<HTML
            <ul class="menu-root">
            <li class="menu-item menu-item-dropdown" id="account">
            <button class="own-toggle" type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul class="own-list" id="account-menu">
            <li>
            <a href="/profile">Profile</a>
            </li>
            </ul>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->theme(NamedTheme::create())
                ->items(
                    Dropdown::tag()
                        ->id('account')
                        ->theme($theme)
                        ->content('Account')
                        ->items(new Item('Profile', '/profile')),
                )
                ->render(),
            'Theme of the dropdown must win inside it.',
        );
    }

    public function testElements(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <hr>
            </li>
            <li>
            <form action="/logout"></form>
            </li>
            <li>
            0
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->items(
                    Hr::tag(),
                    new Markup(''),
                    new Markup('<form action="/logout"></form>'),
                    new Markup('0'),
                )
                ->render(),
            'Every element must be inside a list item, except the ones that render nothing.',
        );
    }

    public function testIcon(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/"><span aria-hidden="true"><svg></svg></span>Home</a>
            </li>
            <li>
            <span aria-hidden="true">&lt;</span>Back
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->items(
                    new Item('Home', '/', icon: new Markup('<svg></svg>')),
                    new Item('Back', icon: '<'),
                )
                ->render(),
            'Icon must be hidden from assistive technology.',
        );
    }

    public function testItemAttributes(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li class="all first" id="home">
            <a class="link first-link" href="/" aria-current="true" data-turbo="false">Home</a>
            </li>
            <li class="all">
            <a class="link" href="/orders">Orders</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->currentPath('/')
                ->part(
                    MenuPart::ITEM,
                    'all',
                )
                ->part(
                    MenuPart::LINK,
                    'link',
                )
                ->items(
                    new Item(
                        'Home',
                        '/',
                        attributes: [
                            'class' => 'first',
                            'id' => 'home',
                        ],
                        linkAttributes: [
                            'aria' => ['current' => 'true'],
                            'class' => 'first-link',
                            'data' => ['turbo' => false],
                        ],
                    ),
                    new Item('Orders', '/orders'),
                )
                ->render(),
            'Attributes of an item must win over the ones of the menu.',
        );
    }

    public function testItemsReplacesEntriesAndIgnoresKeys(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/">Home</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->items(new Item('Old', '/old'))
                ->items(...['home' => new Item('Home', '/')])
                ->render(),
            'Last call must win.',
        );
    }

    public function testLabelIsEncodedUnlessItIsAnElement(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/?a=1&amp;b=2">Tea &amp; coffee</a>
            </li>
            <li>
            <a href=""><b>Bold</b></a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->items(
                    new Item('Tea & coffee', '/?a=1&b=2'),
                    new Item(new Markup('<b>Bold</b>'), ''),
                )
                ->render(),
            'Text must be encoded and markup must be kept.',
        );
    }

    public function testNav(): void
    {
        $menu = Menu::tag()
            ->class('links')
            ->items(new Item('Home', '/'));

        self::assertSame(
            <<<HTML
            <nav class="landmark" aria-label="Footer">
            <ul class="links">
            <li>
            <a href="/">Home</a>
            </li>
            </ul>
            </nav>
            HTML,
            $menu
                ->nav('Footer')
                ->part(
                    MenuPart::NAV,
                    'landmark',
                )
                ->render(),
            'Landmark must be named, and the attributes of the menu belong to the list.',
        );
        self::assertSame(
            $menu->render(),
            $menu
                ->nav('Footer')
                ->nav(null)
                ->render(),
            'Landmark must be removed.',
        );
    }

    public function testNestedItems(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            Catalog
            <ul>
            <li>
            <a href="/chairs" aria-current="page">Chairs</a>
            <ul>
            <li>
            <a href="/chairs/oak">Oak</a>
            </li>
            </ul>
            </li>
            </ul>
            </li>
            <li>
            Empty
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->currentPath('/chairs')
                ->items(
                    new Item(
                        'Catalog',
                        items: [
                            new Item('Hidden', '/hidden', visible: false),
                            new Item('Chairs', '/chairs', items: [new Item('Oak', '/chairs/oak')]),
                        ],
                    ),
                    new Item('Empty', items: [new Item('Hidden', '/hidden', visible: false)]),
                )
                ->render(),
            'Nested list must be inside its item, and must not be empty.',
        );
    }

    public function testRenderEmpty(): void
    {
        self::assertSame(
            '',
            Menu::tag()
                ->nav('Main')
                ->render(),
            'Menu needs items.',
        );
        self::assertSame(
            '',
            Menu::tag()
                ->items(new Item('Hidden', '/', visible: false))
                ->render(),
            'Menu needs visible items.',
        );
    }

    public function testTheme(): void
    {
        self::assertSame(
            <<<HTML
            <nav class="menu-nav" aria-label="Main">
            <ul class="menu-root">
            <li class="menu-item">
            <a class="menu-link" href="/"><span class="menu-icon" aria-hidden="true">H</span><span class="menu-label">Home</span></a>
            </li>
            <li class="menu-item menu-item-active">
            <a class="menu-link menu-link-active" href="/orders" aria-current="page"><span class="menu-label">Orders</span></a>
            </li>
            <li class="menu-item menu-item-disabled">
            <a class="menu-link menu-link-disabled" role="link" aria-disabled="true"><span class="menu-label">Reports</span></a>
            </li>
            <li class="menu-item">
            <hr class="menu-divider">
            </li>
            <li class="menu-item">
            <span class="menu-text"><span class="menu-label">Catalog</span></span>
            <ul class="menu-sublist">
            <li class="menu-item">
            <a class="menu-link" href="/chairs"><span class="menu-label">Chairs</span></a>
            </li>
            </ul>
            </li>
            </ul>
            </nav>
            HTML,
            Menu::tag()
                ->nav('Main')
                ->theme(NamedTheme::create())
                ->currentPath('/orders')
                ->items(
                    new Item('Home', '/', icon: 'H'),
                    new Item('Orders', '/orders'),
                    new Item('Reports', '/reports', disabled: true),
                    Hr::tag(),
                    new Item('Catalog', items: [new Item('Chairs', '/chairs')]),
                )
                ->render(),
            'Parts must be themed.',
        );
    }

    public function testThemeOfItemWithoutLink(): void
    {
        $menu = Menu::tag()->items(
            new Item('Read only', icon: 'R'),
            new Item('Off', disabled: true),
        );

        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <span class="text own"><span aria-hidden="true">R</span>Read only</span>
            </li>
            <li>
            <a role="link" aria-disabled="true">Off</a>
            </li>
            </ul>
            HTML,
            $menu
                ->theme(Theme::compose()->with(MenuPart::TEXT, 'text'))
                ->part(
                    MenuPart::TEXT,
                    'own',
                )
                ->render(),
            'Text must have its own part, and a disabled link must not.',
        );
        self::assertStringContainsString(
            "<li>\n<span aria-hidden=\"true\">R</span>Read only\n</li>",
            $menu->render(),
            'Text must have no element of its own without an answer.',
        );
    }

    public function testThrowLogicExceptionWhenLabelIsInteractive(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_INTERACTIVE_CONTENT->getMessage('a'),
        );

        Menu::tag()->items(new Item(new Markup('<button type="button">Save</button>'), '/save'))->render();
    }

    public function testThrowLogicExceptionWhenLinkHasNoName(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('a'),
        );

        Menu::tag()->items(new Item('', '/', icon: 'H'))->render();
    }
}
