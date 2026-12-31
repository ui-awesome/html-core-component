<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\core\component\Alert;
use uiawesome\html\core\component\part\{AlertPart, AlertVariant};
use uiawesome\html\core\component\tests\support\NamedTheme;
use uiawesome\html\core\Markup;
use uiawesome\html\form\Button;
use uiawesome\theme\{Recipe, Theme};

/**
 * Unit tests for the {@see Alert} component.
 */
#[Group('alert')]
final class AlertTest extends TestCase
{
    public function testBody(): void
    {
        self::assertSame(
            <<<HTML
            <div role="alert">
            <div class="body">
            Saved
            </div>
            </div>
            HTML,
            Alert::tag()
                ->content('Saved')
                ->part(AlertPart::BODY, 'body')
                ->render(),
            'Message must get its own element only when the part has attributes.',
        );
    }

    public function testDismissible(): void
    {
        $alert = Alert::tag()
            ->id('saved')
            ->content('Saved')
            ->dismissible('Close & hide');

        self::assertSame(
            <<<HTML
            <div id="saved" role="alert">
            Saved
            <button type="button" aria-controls="saved">Close &amp; hide</button>
            </div>
            HTML,
            $alert->render(),
            'Button must have text and name the alert.',
        );
        self::assertSame(
            <<<HTML
            <div id="saved" role="alert">
            Saved
            </div>
            HTML,
            $alert->dismissible(null)->render(),
            'Button must be removed.',
        );
    }

    public function testDismissibleGeneratesIdForButton(): void
    {
        $html = Alert::tag()
            ->content('Saved')
            ->dismissible('Close')
            ->render();

        self::assertMatchesRegularExpression(
            '/^<div id="(alert-[0-9a-f]{16})" role="alert">.*aria-controls="\1"/s',
            $html,
            'Button must refer to the generated identifier.',
        );
    }

    public function testIcon(): void
    {
        self::assertSame(
            <<<HTML
            <div role="alert">
            <span aria-hidden="true"><svg></svg></span>
            Saved
            </div>
            HTML,
            Alert::tag()
                ->content('Saved')
                ->icon(new Markup('<svg></svg>'))
                ->render(),
            'Icon must be hidden from assistive technology.',
        );
    }

    public function testRender(): void
    {
        self::assertSame(
            <<<HTML
            <div role="alert">
            Tea &amp; <b>coffee</b>
            </div>
            HTML,
            Alert::tag()
                ->content('Tea & ')
                ->content(new Markup('<b>coffee</b>'))
                ->render(),
            'Text must be encoded and markup must be kept.',
        );
    }

    public function testRenderEmpty(): void
    {
        self::assertSame(
            '',
            Alert::tag()
                ->dismissible('Close')
                ->render(),
                'Alert needs a message.',
            );
    }

    public function testRole(): void
    {
        self::assertSame(
            <<<HTML
            <div role="status">
            Saved
            </div>
            HTML,
            Alert::tag()
                ->role(Role::STATUS)
                ->content('Saved')
                ->render(),
            'Caller must be able to lower the urgency.',
        );
    }

    public function testTheme(): void
    {
        self::assertSame(
            <<<HTML
            <div class="alert-root variant-danger alert-dismissible" id="declined" role="alert">
            <span class="alert-icon" aria-hidden="true">!</span>
            <div class="alert-body">
            Card declined
            </div>
            <button class="alert-close" type="button" aria-controls="declined"><span class="alert-close-label">Close</span></button>
            </div>
            HTML,
            Alert::tag()
                ->id('declined')
                ->theme(NamedTheme::create(), AlertVariant::DANGER)
                ->icon('!')
                ->content('Card declined')
                ->dismissible('Close')
                ->render(),
            'Parts must be themed.',
        );
    }

    public function testThemeWithRecipeForButton(): void
    {
        $theme = Theme::compose()->with(
            AlertPart::CLOSE,
            new Recipe(
                Button::class,
                [
                    'class' => 'close',
                    'type' => 'submit',
                ],
                static fn(Button $button): Button => $button
                    ->content(new Markup('<svg></svg>'))
                    ->title('Hide'),
            ),
        );

        self::assertSame(
            <<<HTML
            <div id="saved" role="alert">
            Saved
            <button class="close own" type="button" title="Hide" aria-controls="saved" data-id="1">Close<svg></svg></button>
            </div>
            HTML,
            Alert::tag()
                ->id('saved')
                ->theme($theme)
                ->content('Saved')
                ->dismissible('Close')
                ->part(
                    AlertPart::CLOSE,
                    [
                        'class' => 'own',
                        'data' => ['id' => 1],
                    ],
                )
                ->render(),
            'Recipe must run, and the theme must not change the type of the button.',
        );
    }
}
