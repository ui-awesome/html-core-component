<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Dropdown, Item, Toggle};
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\part\DropdownPart;
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Hr;
use uiawesome\theme\{Recipe, Theme};

/**
 * Unit tests for the {@see Dropdown} component.
 */
#[Group('dropdown')]
final class DropdownTest extends TestCase
{
    public function testContentWithIconNeedsLabel(): void
    {
        $dropdown = Dropdown::tag()
            ->content(new Markup('<svg></svg>'))
            ->items(new Item('Edit', '/edit'));

        self::assertStringContainsString(
            'aria-label="Actions"><svg></svg></button>',
            $dropdown->part(DropdownPart::TOGGLE, ['aria-label' => 'Actions'])->render(),
            'Button must be named by the caller.',
        );

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('button'),
        );

        $dropdown->render();
    }

    public function testListIdOfCaller(): void
    {
        self::assertSame(
            <<<HTML
            <div id="account">
            <button type="button" aria-controls="links" aria-expanded="false">Account</button>
            <ul id="links">
            <li>
            <a href="/profile">Profile</a>
            </li>
            </ul>
            </div>
            HTML,
            Dropdown::tag()
                ->id('account')
                ->content('Account')
                ->items(new Item('Profile', '/profile'))
                ->part(
                    DropdownPart::LIST,
                    ['id' => 'links'],
                )
                ->render(),
            'Button must refer to the identifier of the caller.',
        );
    }

    public function testRender(): void
    {
        self::assertSame(
            <<<HTML
            <div id="account">
            <button type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul id="account-menu">
            <li>
            <a href="/profile" aria-current="page">Profile</a>
            </li>
            <li>
            <hr>
            </li>
            <li>
            <form action="/logout"></form>
            </li>
            </ul>
            </div>
            HTML,
            Dropdown::tag()
                ->id('account')
                ->content('Account')
                ->currentPath('/profile')
                ->items(
                    new Item('Profile', '/profile'),
                    Hr::tag(),
                    new Markup('<form action="/logout"></form>'),
                )
                ->render(),
            'Button must announce the list and every entry must be a list item.',
        );
    }

    public function testRenderEmpty(): void
    {
        self::assertSame(
            '',
            Dropdown::tag()
                ->content('Account')
                ->render(),
                'Dropdown needs items.',
        );
    }

    public function testRenderGeneratesId(): void
    {
        self::assertMatchesRegularExpression(
            '/^<div>\n<button type="button" aria-controls="(menu-[0-9a-f]{16})" aria-expanded="false">Account<\/button>\n'
            . '<ul id="\1">/',
            Dropdown::tag()
                ->content('Account')
                ->items(new Item('Profile', '/profile'))
                ->render(),
            'Button must refer to the generated identifier.',
        );
    }

    public function testTheme(): void
    {
        self::assertSame(
            <<<HTML
            <div class="dropdown-root" id="account">
            <button class="dropdown-toggle" type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
            <ul class="dropdown-list" id="account-menu">
            <li class="dropdown-item">
            <a class="dropdown-link" href="/profile"><span class="dropdown-icon" aria-hidden="true">P</span><span class="dropdown-label">Profile</span></a>
            </li>
            <li class="dropdown-item dropdown-item-active">
            <a class="dropdown-link dropdown-link-active" href="/orders" aria-current="page"><span class="dropdown-label">Orders</span></a>
            </li>
            <li class="dropdown-item dropdown-item-disabled">
            <a class="dropdown-link dropdown-link-disabled" role="link" aria-disabled="true"><span class="dropdown-label">Invoices</span></a>
            </li>
            <li class="dropdown-item">
            <hr class="dropdown-divider own">
            </li>
            <li class="dropdown-item">
            <span class="dropdown-text"><span class="dropdown-label">More</span></span>
            <ul class="dropdown-sublist">
            <li class="dropdown-item">
            <a class="dropdown-link" href="/help"><span class="dropdown-label">Help</span></a>
            </li>
            </ul>
            </li>
            <li class="dropdown-item">
            <button class="toggle-root" type="button" aria-pressed="false">Compact</button>
            </li>
            <li class="dropdown-item">
            <div class="dropdown-root" id="team">
            <button class="dropdown-toggle" type="button" aria-controls="team-menu" aria-expanded="false">Team</button>
            <ul class="dropdown-list" id="team-menu">
            <li class="dropdown-item">
            <a class="dropdown-link" href="/members"><span class="dropdown-label">Members</span></a>
            </li>
            </ul>
            </div>
            </li>
            </ul>
            </div>
            HTML,
            Dropdown::tag()
                ->id('account')
                ->theme(NamedTheme::create())
                ->content('Account')
                ->items(
                    new Item('Profile', '/profile', icon: 'P'),
                    new Item('Orders', '/orders', active: true),
                    new Item('Invoices', disabled: true),
                    Hr::tag()->class('own'),
                    new Item('More', items: [new Item('Help', '/help')]),
                    Toggle::tag()->content('Compact'),
                    Dropdown::tag()->id('team')->content('Team')->items(new Item('Members', '/members')),
                )
                ->render(),
            'Parts must be themed, also in the components that the list contains.',
        );
    }

    public function testThemeWithRecipeForButton(): void
    {
        $theme = Theme::compose()->with(
            DropdownPart::TOGGLE,
            new Recipe(
                Toggle::class,
                'button',
                static fn(Toggle $toggle): Toggle => $toggle
                    ->addDataAttribute('target', "#{$toggle->controls}")
                    ->icon('v'),
            ),
        );

        self::assertStringContainsString(
            '<button class="button" type="button" aria-controls="account-menu" aria-expanded="false" '
            . 'data-target="#account-menu"><span aria-hidden="true">v</span>Account</button>',
            Dropdown::tag()
                ->id('account')
                ->theme($theme)
                ->content('Account')
                ->items(new Item('Profile', '/profile'))
                ->render(),
            'Recipe must be able to read the identifier of the list.',
        );
    }
}
