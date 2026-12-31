<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests;

use Closure;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\tests\provider\OrderProvider;

/**
 * Unit tests for the setters of every {@see BaseComponent}, whose result does not depend on the order of the calls.
 *
 * {@see OrderProvider} for test case data providers.
 */
#[Group('component')]
final class OrderTest extends TestCase
{
    /**
     * @param Closure(): list<string> $orders
     */
    #[DataProviderExternal(OrderProvider::class, 'components')]
    public function testSettersGiveSameMarkupInAnyOrder(Closure $orders, string $expected): void
    {
        foreach ($orders() as $markup) {
            self::assertSame(
                $expected,
                $markup,
                'Order of the calls must not matter.',
            );
        }
    }
}
