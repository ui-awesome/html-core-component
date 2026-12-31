<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests\provider;

use Closure;
use uiawesome\html\core\component\{Alert, Breadcrumb, Dropdown, Item, Menu, NavBar, Toggle};
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\part\AlertPart;
use uiawesome\html\flow\Hr;
use uiawesome\theme\Theme;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\component\tests\ComponentTest} and
 * {@see \uiawesome\html\core\component\tests\MarkupTest} test cases.
 */
final class ComponentProvider
{
    /**
     * @phpstan-return array<string, array{BaseComponent<covariant UnitEnum>}>
     */
    public static function components(): array
    {
        $entries = [
            new Item('Home', '/', icon: 'H'),
            new Item('Orders', '/orders', active: true),
            new Item('Reports', '/reports', disabled: true),
            Hr::tag(),
            new Item('Catalog', items: [new Item('Chairs', '/chairs')]),
        ];

        $dropdown = Dropdown::tag()
            ->id('account')
            ->content('Account')
            ->items(...$entries);
        $menu = Menu::tag()->items(...[...$entries, $dropdown]);

        return [
            'alert' => [
                Alert::tag()
                    ->id('saved')
                    ->icon('!')
                    ->content('Saved')
                    ->dismissible('Close'),
            ],
            'breadcrumb' => [
                Breadcrumb::tag()
                    ->separator('/')
                    ->items(...$entries),
            ],
            'dropdown' => [$dropdown],
            'menu' => [$menu->nav('Main')],
            'navbar' => [
                NavBar::tag()
                    ->id('main')
                    ->brand('Acme', '/')
                    ->toggle('Menu')
                    ->menu($menu),
            ],
            'toggle' => [
                Toggle::tag()
                    ->icon('x')
                    ->content('Mute')
                    ->active(),
            ],
        ];
    }

    /**
     * @phpstan-return array<
     *   string,
     *   array{Closure(): array{BaseComponent<covariant UnitEnum>, BaseComponent<covariant UnitEnum>}},
     * >
     */
    public static function setters(): array
    {
        $alert = Alert::tag();
        $breadcrumb = Breadcrumb::tag();
        $dropdown = Dropdown::tag();
        $menu = Menu::tag();
        $navBar = NavBar::tag();
        $toggle = Toggle::tag();

        return [
            'Alert::dismissible()' => [
                static fn(): array => [
                    $alert,
                    $alert->dismissible('Close'),
                ],
            ],
            'Alert::icon()' => [
                static fn(): array => [
                    $alert,
                    $alert->icon('!'),
                ],
            ],
            'Alert::part()' => [
                static fn(): array => [
                    $alert,
                    $alert->part(AlertPart::BODY, 'body'),
                ],
            ],
            'Alert::theme()' => [
                static fn(): array => [
                    $alert,
                    $alert->theme(Theme::compose()),
                ],
            ],
            'Breadcrumb::separator()' => [
                static fn(): array => [
                    $breadcrumb,
                    $breadcrumb->separator('/'),
                ],
            ],
            'Dropdown::inMenu()' => [
                static fn(): array => [
                    $dropdown,
                    $dropdown->inMenu($menu),
                ],
            ],
            'Menu::currentPath()' => [
                static fn(): array => [
                    $menu,
                    $menu->currentPath('/'),
                ],
            ],
            'Menu::items()' => [
                static fn(): array => [
                    $menu,
                    $menu->items(new Item('Home')),
                ],
            ],
            'Menu::nav()' => [
                static fn(): array => [
                    $menu,
                    $menu->nav('Main'),
                ],
            ],
            'NavBar::brand()' => [
                static fn(): array => [
                    $navBar,
                    $navBar->brand('Acme'),
                ],
            ],
            'NavBar::menu()' => [
                static fn(): array => [
                    $navBar,
                    $navBar->menu($menu),
                ],
            ],
            'NavBar::toggle()' => [
                static fn(): array => [
                    $navBar,
                    $navBar->toggle('Menu'),
                ],
            ],
            'Toggle::active()' => [
                static fn(): array => [
                    $toggle,
                    $toggle->active(),
                ],
            ],
            'Toggle::controls()' => [
                static fn(): array => [
                    $toggle,
                    $toggle->controls('id'),
                ],
            ],
        ];
    }
}
