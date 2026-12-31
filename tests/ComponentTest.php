<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use Closure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use uiawesome\html\core\component\{Alert, Item, Menu};
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\part\{AlertPart, AlertVariant, MenuPart};
use uiawesome\html\core\component\tests\provider\ComponentProvider;
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\theme\{Recipe, Theme};
use UnitEnum;

/**
 * Unit tests for the parts and themes of {@see BaseComponent}.
 *
 * {@see ComponentProvider} for test case data providers.
 */
#[Group('component')]
final class ComponentTest extends TestCase
{
    /**
     * @phpstan-param BaseComponent<covariant UnitEnum> $component
     */
    #[DataProviderExternal(ComponentProvider::class, 'components')]
    public function testComponentIsIndependentOfItsCopies(BaseComponent $component): void
    {
        $before = $component->render();

        $component
            ->theme(NamedTheme::create())
            ->class('changed')
            ->id('changed')
            ->render();

        self::assertSame(
            $before,
            $component->render(),
            'Original component must not change.',
        );
    }

    public function testPartAcceptsEveryKindOfValue(): void
    {
        self::assertSame(
            <<<HTML
            <div role="alert">
            <div class="danger a b" style='width: 1px;' aria-label="Note" data-id="1">
            Saved
            </div>
            </div>
            HTML,
            Alert::tag()
                ->content('Saved')
                ->part(
                    AlertPart::BODY,
                    [
                        'class' => AlertVariant::DANGER,
                        'style' => ['width' => '1px'],
                    ],
                )
                ->part(
                    AlertPart::BODY,
                    [
                        'aria' => ['label' => 'Note'],
                        'class' => new Markup('a b'),
                        'data' => ['id' => 1],
                    ],
                )
                ->render(),
            'Enums, stringable objects and arrays must be merged.',
        );
    }

    public function testPartAccumulatesClassesAndReplacesOtherAttributes(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a class="a b c" href="/" title="Second">Home</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->items(new Item('Home', '/'))
                ->part(
                    MenuPart::LINK,
                    'a b',
                )
                ->part(
                    MenuPart::LINK,
                    [
                        'class' => [
                            'b',
                            'c',
                        ],
                        'title' => 'First',
                    ],
                )
                ->part(
                    MenuPart::LINK,
                    ['title' => 'Second'],
                )
                ->render(),
            'Calls must add up in order.',
        );
    }

    public function testPartOfMainElement(): void
    {
        self::assertSame(
            <<<HTML
            <div class="a b" title="Note">
            Saved
            </div>
            HTML,
            Alert::tag()
                ->content('Saved')
                ->class('a')
                ->part(
                    AlertPart::ROOT,
                    'b',
                )
                ->part(
                    AlertPart::ROOT,
                    [
                        'role' => null,
                        'title' => 'Note',
                    ],
                )
                ->render(),
            'Main element must accept the same calls as any other part.',
        );
    }

    public function testPartRemovesAttributes(): void
    {
        $theme = Theme::compose()->with(
            MenuPart::LINK,
            [
                'class' => 'link',
                'title' => 'Theme',
            ],
        );

        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/">Home</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->theme($theme)
                ->currentPath('/')
                ->items(new Item('Home', '/'))
                ->part(
                    MenuPart::LINK,
                    [
                        'aria-current' => null,
                        'class' => null,
                        'title' => null,
                    ],
                )
                ->render(),
            'Caller must be able to remove attributes of the theme and of the component.',
        );
    }

    /**
     * @phpstan-param Closure(): array{BaseComponent<covariant UnitEnum>, BaseComponent<covariant UnitEnum>} $change
     */
    #[DataProviderExternal(ComponentProvider::class, 'setters')]
    public function testSetterReturnsNewInstance(Closure $change): void
    {
        [$before, $after] = $change();

        self::assertNotSame(
            $before,
            $after,
            'Setter must not change the component.',
        );
    }

    public function testThemeAddsClassesOfVariantsInOrder(): void
    {
        $theme = Theme::compose()
            ->with(
                AlertPart::ROOT,
                [
                    'class' => 'alert',
                    'title' => 'Alert',
                ],
            )
            ->with(
                AlertVariant::DANGER,
                [
                    'class' => 'danger',
                    'title' => 'Danger',
                ],
            )
            ->with(
                AlertVariant::WARNING,
                'warning',
            );

        self::assertSame(
            <<<HTML
            <div class="alert danger warning" title="Danger" role="alert">
            Saved
            </div>
            HTML,
            Alert::tag()
                ->theme(
                    $theme,
                    AlertVariant::DANGER,
                    AlertVariant::WARNING,
                )
                ->content('Saved')
                ->render(),
            'Own part must come first and then the others.',
        );
    }

    public function testThemeAppliesRecipeOfMainElement(): void
    {
        $theme = Theme::compose()->with(
            AlertVariant::DANGER,
            new Recipe(
                Alert::class,
                'danger',
                static fn(Alert $alert): Alert => $alert
                    ->icon('!')->title('Danger')
                    ->lang('en'),
            ),
        );
        $alert = Alert::tag()
            ->title('Own')
            ->content('Saved')
            ->theme(
                $theme,
                AlertVariant::DANGER,
            );

        self::assertSame(
            <<<HTML
            <div class="danger" title="Own" role="alert" lang="en">
            <span aria-hidden="true">!</span>
            Saved
            </div>
            HTML,
            $alert->render(),
            'Recipe must configure the component without replacing the attributes of the caller.',
        );
        self::assertStringNotContainsString(
            '!',
            $alert
                ->icon(null)
                ->render(),
            'Setters called later must replace what the recipe configures.',
        );
    }

    public function testThemeDoesNotReplaceWhatTheComponentNeeds(): void
    {
        $theme = Theme::compose()
            ->with(
                AlertPart::ROOT,
                ['role' => 'note'],
            )
            ->with(
                AlertPart::ICON,
                ['aria-hidden' => 'false'],
            )
            ->with(
                MenuPart::LINK,
                [
                    'aria-current' => 'step',
                    'href' => '#',
                ],
            );

        self::assertSame(
            <<<HTML
            <div role="alert">
            <span aria-hidden="true">!</span>
            Saved
            </div>
            HTML,
            Alert::tag()
                ->theme($theme)
                ->icon('!')
                ->content('Saved')
                ->render(),
            'Role and hidden icon must be kept.',
        );
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            <a href="/" aria-current="page">Home</a>
            </li>
            </ul>
            HTML,
            Menu::tag()
                ->theme($theme)
                ->currentPath('/')
                ->items(new Item('Home', '/'))
                ->render(),
            'Target and state must be kept.',
        );
    }

    public function testThemeGivesWayToCallerInAnyOrder(): void
    {
        $theme = Theme::compose()
            ->with(
                AlertPart::BODY,
                [
                    'class' => 'body',
                    'title' => 'Theme',
                ],
            )
            ->with(
                AlertPart::ROOT,
                [
                    'class' => 'alert',
                    'data' => ['level' => 1],
                    'title' => 'Theme',
                ],
            );

        $own = [
            'data' => ['level' => 2],
            'title' => 'Own',
        ];

        $expected = <<<HTML
        <div class="alert own" title="Own" role="alert" data-level="2">
        <div class="body own" title="Own" data-level="2">
        Saved
        </div>
        </div>
        HTML;

        self::assertSame(
            $expected,
            Alert::tag()
                ->content('Saved')
                ->class('own')
                ->attributes($own)
                ->part(
                    AlertPart::BODY,
                    [
                        ...$own,
                        'class' => 'own',
                    ],
                )
                ->theme($theme)
                ->render(),
            'Attributes set before the theme must win.',
        );
        self::assertSame(
            $expected,
            Alert::tag()
                ->content('Saved')
                ->theme($theme)
                ->class('own')
                ->part(
                    AlertPart::ROOT,
                    $own,
                )
                ->part(
                    AlertPart::BODY,
                    [
                        ...$own,
                        'class' => 'own',
                    ],
                )
                ->render(),
            'Attributes set after the theme must win.',
        );
    }

    /**
     * @phpstan-param BaseComponent<covariant UnitEnum> $component
     */
    #[DataProviderExternal(ComponentProvider::class, 'components')]
    public function testThemeIsNotRemembered(BaseComponent $component): void
    {
        $theme = NamedTheme::create();

        $first = $component
            ->theme($theme)
            ->render();
        $component
            ->theme(Theme::compose())
            ->render();

        self::assertSame(
            $first,
            $component
                ->theme($theme)
                ->render(),
            'Shared theme must always give the same markup.',
        );
        self::assertStringNotContainsString(
            '-root',
            $component->theme(Theme::compose())->render(),
            'A theme must not reach another component.',
        );
    }

    public function testThrowInvalidArgumentExceptionWhenPartBelongsToAnotherComponent(): void
    {
        $menu = Menu::tag();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::PART_NOT_SUPPORTED->getMessage(AlertPart::class, 'CLOSE', Menu::class),
        );

        // PHPStan reports a direct call, because the parts of every component are typed.
        new ReflectionMethod($menu, 'part')->invoke($menu, AlertPart::CLOSE, 'close');
    }
}
