<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests\support;

use uiawesome\html\core\component\part\{
    AlertPart,
    AlertVariant,
    BreadcrumbPart,
    DropdownPart,
    MenuPart,
    NavBarPart,
    TogglePart,
};
use uiawesome\theme\Theme;
use UnitEnum;

use function str_replace;
use function strtolower;

/**
 * Creates a theme that answers for every part with its own name, so the markup shows which part each element is.
 */
final class NamedTheme
{
    /**
     * Creates the theme.
     *
     * @return Theme Theme that answers `alert-close` for {@see AlertPart::CLOSE}, and so on.
     */
    public static function create(): Theme
    {
        return Theme::compose(
            self::of(AlertPart::class, 'alert'),
            self::of(AlertVariant::class, 'variant'),
            self::of(BreadcrumbPart::class, 'breadcrumb'),
            self::of(DropdownPart::class, 'dropdown'),
            self::of(MenuPart::class, 'menu'),
            self::of(NavBarPart::class, 'navbar'),
            self::of(TogglePart::class, 'toggle'),
        );
    }

    /**
     * Creates the answers for an enum.
     *
     * @phpstan-param class-string<UnitEnum> $parts
     */
    private static function of(string $parts, string $prefix): Theme
    {
        return Theme::of(
            $parts,
            static fn(UnitEnum $part): string => "{$prefix}-" . str_replace('_', '-', strtolower($part->name)),
        );
    }
}
