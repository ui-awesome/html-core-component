<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\part\TogglePart;
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\component\Toggle;
use uiawesome\html\core\Markup;

/**
 * Unit tests for the {@see Toggle} component.
 */
#[Group('toggle')]
final class ToggleTest extends TestCase
{
    public function testActive(): void
    {
        $toggle = Toggle::tag()
            ->content('Mute')
            ->active();

        self::assertSame(
            '<button type="button" aria-pressed="true">Mute</button>',
            $toggle->render(),
            'Pressed state must be announced.',
        );
        self::assertSame(
            '<button type="button" aria-pressed="false">Mute</button>',
            $toggle
                ->active(false)
                ->render(),
            'Released state must be announced.',
        );
    }

    public function testControls(): void
    {
        self::assertSame(
            '<button type="button" aria-controls="filters" aria-expanded="false">Filters</button>',
            Toggle::tag()
                ->content('Filters')
                ->controls('filters')
                ->render(),
            'Expanded state must replace the pressed state.',
        );
    }

    public function testControlsKeepsStateInAnyOrder(): void
    {
        $expected = '<button type="button" aria-controls="filters" aria-expanded="true">Filters</button>';

        self::assertSame(
            $expected,
            Toggle::tag()
                ->content('Filters')
                ->active()
                ->controls('filters')
                ->render(),
            'State set before must be kept.',
        );
        self::assertSame(
            $expected,
            Toggle::tag()
                ->content('Filters')
                ->controls('filters')
                ->active()
                ->render(),
            'State set after must be used.',
        );
    }

    public function testDisabled(): void
    {
        self::assertSame(
            '<button type="button" disabled aria-pressed="false">Mute</button>',
            Toggle::tag()
                ->content('Mute')
                ->disabled(true)
                ->render(),
            "'disabled' must be rendered.",
        );
    }

    public function testIcon(): void
    {
        $toggle = Toggle::tag()
            ->addAriaAttribute('label', 'Dark mode')
            ->icon(new Markup('<svg></svg>'));

        self::assertSame(
            '<button type="button" aria-pressed="false" aria-label="Dark mode">'
            . '<span aria-hidden="true"><svg></svg></span></button>',
            $toggle->render(),
            'Icon must be hidden from assistive technology.',
        );
        self::assertSame(
            '<button type="button" aria-pressed="false" aria-label="Dark mode">Dark</button>',
            $toggle
                ->icon(null)
                ->content('Dark')
                ->render(),
            'Icon must be removed.',
        );
    }

    public function testRender(): void
    {
        self::assertSame(
            '<button type="button" aria-pressed="false">Mute &amp; hide</button>',
            Toggle::tag()
                ->content('Mute & hide')
                ->render(),
            'Toggle must be a button that is off.',
        );
    }

    public function testTheme(): void
    {
        $toggle = Toggle::tag()
            ->theme(NamedTheme::create())
            ->content('Mute')
            ->icon('x');

        self::assertSame(
            '<button class="toggle-root" type="button" aria-pressed="false">'
            . '<span class="toggle-icon" aria-hidden="true">x</span>Mute</button>',
            $toggle->render(),
            'Parts must be themed.',
        );
        self::assertSame(
            '<button class="toggle-root toggle-active own" type="button" aria-pressed="true">'
            . '<span class="toggle-icon" aria-hidden="true">x</span>Mute</button>',
            $toggle
                ->active()
                ->part(
                    TogglePart::ACTIVE,
                    'own',
                )
                ->render(),
            'State must add its part.',
        );
    }

    public function testThrowLogicExceptionWhenIconHasNoLabel(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('button'),
        );

        Toggle::tag()->icon('x')->render();
    }
}
