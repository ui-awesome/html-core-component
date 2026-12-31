<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests\provider;

use Closure;
use uiawesome\html\core\component\{Alert, Breadcrumb, Dropdown, Item, Menu, NavBar, Toggle};
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\part\{
    AlertPart,
    AlertVariant,
    BreadcrumbPart,
    DropdownPart,
    MenuPart,
    NavBarPart,
    TogglePart,
};
use uiawesome\html\flow\Hr;
use uiawesome\theme\{Recipe, Theme};
use UnitEnum;

use function array_reduce;
use function array_reverse;
use function array_shift;
use function count;

/**
 * Data provider for {@see \uiawesome\html\core\component\tests\OrderTest} test cases.
 */
final class OrderProvider
{
    /**
     * @return array<string, array{Closure(): list<string>, string}>
     */
    public static function components(): array
    {
        $theme = self::theme();
        $items = [
            new Item('Orders', '/orders'),
            Hr::tag(), new Item('Read only'),
        ];

        return [
            'alert' => [
                self::orders(
                    Alert::tag(),
                    static fn(Alert $alert): Alert => $alert->theme($theme, AlertVariant::DANGER),
                    static fn(Alert $alert): Alert => $alert->content('Card declined'),
                    static fn(Alert $alert): Alert => $alert->dismissible('Close'),
                    static fn(Alert $alert): Alert => $alert->icon('!'),
                    static fn(Alert $alert): Alert => $alert->id('card'),
                    static fn(Alert $alert): Alert => $alert->part(AlertPart::BODY, ['class' => 'own', 'title' => 'Own']),
                    static fn(Alert $alert): Alert => $alert->part(AlertPart::CLOSE, 'own'),
                    static fn(Alert $alert): Alert => $alert->title('Own'),
                ),
                <<<HTML
                <div class="alert danger dismissible" id="card" title="Own" role="alert">
                <span aria-hidden="true">!</span>
                <div class="recipe own" title="Own">
                Card declined
                </div>
                <button class="close own" type="button" aria-controls="card">Close</button>
                </div>
                HTML,
            ],
            'alert without what the theme sets' => [
                self::orders(
                    Alert::tag()->content('Saved'),
                    static fn(Alert $alert): Alert => $alert->theme(
                        $theme,
                        AlertVariant::DANGER,
                    ),
                    static fn(Alert $alert): Alert => $alert->class(null),
                    static fn(Alert $alert): Alert => $alert->icon(null),
                    static fn(Alert $alert): Alert => $alert->part(
                        AlertPart::BODY,
                        [
                            'class' => null,
                            'title' => null,
                        ],
                    ),
                    static fn(Alert $alert): Alert => $alert->part(
                        AlertPart::ROOT,
                        ['title' => null],
                    ),
                ),
                "<div role=\"alert\">\nSaved\n</div>",
            ],
            'breadcrumb' => [
                self::orders(
                    Breadcrumb::tag(),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->theme($theme),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->items(
                        new Item('Home', '/'),
                        new Item('Orders', '/orders'),
                    ),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->currentPath('/orders'),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->separator('/'),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->part(
                        BreadcrumbPart::LINK,
                        'own',
                    ),
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->addAriaAttribute(
                        'label',
                        'Path',
                    ),
                ),
                <<<HTML
                <nav aria-label="Path">
                <ol>
                <li>
                <a class="link own" href="/">Home</a>
                </li>
                <li>
                <span aria-hidden="true">/</span>
                <a class="link own" href="/orders" aria-current="page">Orders</a>
                </li>
                </ol>
                </nav>
                HTML,
            ],
            'dropdown' => [
                self::orders(
                    Dropdown::tag(),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->theme($theme),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->content('Account'),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->items(...$items),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->currentPath('/orders'),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->id('account'),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->class('own'),
                    static fn(Dropdown $dropdown): Dropdown => $dropdown->part(
                        DropdownPart::TOGGLE,
                        ['title' => 'Own'],
                    ),
                ),
                <<<HTML
                <div class="dropdown own" id="account">
                <button class="toggle" type="button" title="Own" aria-controls="account-menu" aria-expanded="false" data-target="#account-menu">Account</button>
                <ul id="account-menu">
                <li>
                <a href="/orders" aria-current="page">Orders</a>
                </li>
                <li>
                <hr>
                </li>
                <li>
                <span class="text">Read only</span>
                </li>
                </ul>
                </div>
                HTML,
            ],
            'menu' => [
                self::orders(
                    Menu::tag(),
                    static fn(Menu $menu): Menu => $menu->theme($theme),
                    static fn(Menu $menu): Menu => $menu->nav('Main'),
                    static fn(Menu $menu): Menu => $menu->items(
                        new Item('Orders', '/orders'),
                        Dropdown::tag()
                            ->id('account')
                            ->content('Account')
                            ->items(new Item('Profile', '/profile')),
                    ),
                    static fn(Menu $menu): Menu => $menu->currentPath('/profile'),
                    static fn(Menu $menu): Menu => $menu->class('own'),
                    static fn(Menu $menu): Menu => $menu->part(
                        MenuPart::TOGGLE,
                        'own',
                    ),
                ),
                <<<HTML
                <nav aria-label="Main">
                <ul class="menu own">
                <li>
                <a href="/orders">Orders</a>
                </li>
                <li id="account">
                <button class="menu-toggle own" type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
                <ul id="account-menu">
                <li>
                <a href="/profile" aria-current="page">Profile</a>
                </li>
                </ul>
                </li>
                </ul>
                </nav>
                HTML,
            ],
            'navbar' => [
                self::orders(
                    NavBar::tag(),
                    static fn(NavBar $navBar): NavBar => $navBar->theme($theme),
                    static fn(NavBar $navBar): NavBar => $navBar->brand(
                        'Acme',
                        '/',
                    ),
                    static fn(NavBar $navBar): NavBar => $navBar->menu(
                        Menu::tag()
                            ->items(new Item('Orders', '/orders')),
                    ),
                    static fn(NavBar $navBar): NavBar => $navBar->toggle('Menu'),
                    static fn(NavBar $navBar): NavBar => $navBar->content('Open'),
                    static fn(NavBar $navBar): NavBar => $navBar->id('site'),
                    static fn(NavBar $navBar): NavBar => $navBar->part(
                        NavBarPart::MENU,
                        'own',
                    ),
                ),
                <<<HTML
                <nav class="navbar" id="site">
                <a href="/">Acme</a>
                <button class="toggle" type="button" aria-controls="site-menu" aria-expanded="false" data-target="#site-menu">Menu</button>
                <div class="collapse" id="site-menu">
                <ul class="own">
                <li>
                <a href="/orders">Orders</a>
                </li>
                </ul>
                Open
                </div>
                </nav>
                HTML,
            ],
            'toggle' => [
                self::orders(
                    Toggle::tag(),
                    static fn(Toggle $toggle): Toggle => $toggle->theme($theme),
                    static fn(Toggle $toggle): Toggle => $toggle->content('Filters'),
                    static fn(Toggle $toggle): Toggle => $toggle->controls('filters'),
                    static fn(Toggle $toggle): Toggle => $toggle->active(),
                    static fn(Toggle $toggle): Toggle => $toggle->icon('+'),
                    static fn(Toggle $toggle): Toggle => $toggle->class('own'),
                    static fn(Toggle $toggle): Toggle => $toggle->part(
                        TogglePart::ACTIVE,
                        'shown',
                    ),
                ),
                <<<HTML
                <button class="toggle own on shown" type="button" aria-controls="filters" aria-expanded="true" data-target="#filters"><span aria-hidden="true">+</span>Filters</button>
                HTML,
            ],
        ];
    }

    /**
     * Returns the markup of a component whose setters run in different orders, each one before and after any other.
     *
     * @param BaseComponent $component Component to configure.
     * @param Closure ...$setters Setters to call.
     *
     * @return Closure Closure that renders the component once for each order.
     *
     * @phpstan-template T of BaseComponent<covariant UnitEnum>
     *
     * @phpstan-param T $component
     * @phpstan-param Closure(T): T ...$setters
     *
     * @phpstan-return Closure(): list<string>
     */
    private static function orders(BaseComponent $component, Closure ...$setters): Closure
    {
        return static function () use ($component, $setters): array {
            $rendered = [];

            foreach ([$setters, array_reverse($setters)] as $order) {
                for ($i = count($order); $i > 0; $i--) {
                    $rendered[] = array_reduce(
                        $order,
                        static fn(BaseComponent $configured, Closure $setter): BaseComponent => $setter($configured),
                        $component,
                    )->render();

                    $order[] = array_shift($order);
                }
            }

            return $rendered;
        };
    }

    /**
     * Returns a theme with attributes, and with recipes that read the component and set what a caller can set too.
     *
     * @return Theme Theme for the components.
     */
    private static function theme(): Theme
    {
        $toggle = new Recipe(
            Toggle::class,
            'toggle',
            static fn(Toggle $toggle): Toggle => $toggle->addDataAttribute(
                'target',
                "#{$toggle->controls}",
            ),
        );

        return Theme::compose()
            ->with(
                AlertPart::CLOSE,
                'close',
            )
            ->with(
                AlertPart::DISMISSIBLE,
                'dismissible',
            )
            ->with(
                AlertPart::ROOT,
                [
                    'class' => 'alert',
                    'title' => 'Theme',
                ],
            )
            ->with(
                AlertVariant::DANGER,
                new Recipe(
                    Alert::class,
                    'danger',
                    static fn(Alert $alert): Alert => $alert
                        ->icon('x')
                        ->title('Recipe')
                        ->part(
                            AlertPart::BODY,
                            [
                                'class' => 'recipe',
                                'title' => 'Recipe',
                            ],
                        ),
                ),
            )
            ->with(
                BreadcrumbPart::LINK,
                'link',
            )
            ->with(
                BreadcrumbPart::ROOT,
                new Recipe(
                    Breadcrumb::class,
                    ['aria-label' => 'Theme'],
                    static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->separator('>'),
                ),
            )
            ->with(
                DropdownPart::ROOT,
                'dropdown',
            )
            ->with(
                DropdownPart::TEXT,
                'text',
            )
            ->with(
                DropdownPart::TOGGLE,
                $toggle,
            )
            ->with(
                MenuPart::ROOT,
                'menu',
            )
            ->with(
                MenuPart::TOGGLE,
                'menu-toggle',
            )
            ->with(
                NavBarPart::COLLAPSE,
                'collapse',
            )
            ->with(
                NavBarPart::ROOT,
                'navbar',
            )
            ->with(
                NavBarPart::TOGGLE,
                $toggle,
            )
            ->with(
                TogglePart::ACTIVE,
                'on',
            )
            ->with(
                TogglePart::ROOT,
                $toggle,
            );
    }
}
