<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use LogicException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\component\internal\Control;
use uiawesome\html\core\component\tests\provider\ControlProvider;
use uiawesome\html\core\interop\Inline;

/**
 * Unit tests for the {@see Control} rules that keep links and buttons valid and named.
 *
 * {@see ControlProvider} for test case data providers.
 */
#[Group('control')]
final class ControlTest extends TestCase
{
    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ControlProvider::class, 'named')]
    public function testRender(string $content, array $attributes, string $expected): void
    {
        self::assertSame(
            $expected,
            Control::render(Inline::A, $attributes, $content),
            'Control must be accepted.',
        );
    }

    public function testRenderPutsIconBeforeContent(): void
    {
        self::assertSame(
            '<button type="button"><svg></svg>Save</button>',
            Control::render(Inline::BUTTON, ['type' => 'button'], 'Save', '<svg></svg>'),
            'Icon must come first.',
        );
    }

    #[DataProviderExternal(ControlProvider::class, 'interactiveContent')]
    public function testThrowLogicExceptionWhenContentIsInteractive(string $content): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_INTERACTIVE_CONTENT->getMessage('button'),
        );

        Control::render(Inline::BUTTON, [], $content);
    }

    public function testThrowLogicExceptionWhenIconIsInteractive(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_INTERACTIVE_CONTENT->getMessage('a'),
        );

        Control::render(Inline::A, [], 'Save', '<button>x</button>');
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ControlProvider::class, 'nameless')]
    public function testThrowLogicExceptionWhenNothingNamesIt(string $content, array $attributes): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('a'),
        );

        Control::render(Inline::A, $attributes, $content);
    }

    public function testThrowLogicExceptionWhenOnlyIconHasText(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::CONTROL_HAS_NO_NAME->getMessage('a'),
        );

        Control::render(Inline::A, [], '', '<span aria-hidden="true">x</span>');
    }
}
