<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\internal;

use UnitEnum;

/**
 * Names the parts of the items of a list, which each component declares in its own enum.
 */
final readonly class ItemParts
{
    /**
     * Creates the names.
     *
     * @param UnitEnum $item Part of an `<li>`.
     * @param UnitEnum $itemActive Part added to the `<li>` of the current page.
     * @param UnitEnum $itemDisabled Part added to the `<li>` of a disabled item.
     * @param UnitEnum $link Part of a link.
     * @param UnitEnum $linkActive Part added to the link to the current page.
     * @param UnitEnum $linkDisabled Part added to a disabled link.
     * @param UnitEnum $icon Part of the `<span>` around an icon.
     * @param UnitEnum $label Part of the `<span>` around a label.
     * @param UnitEnum $text Part of the `<span>` around an item without a link.
     * @param UnitEnum|null $divider Part of an `<hr>`, or `null` when the list has no dividers.
     * @param UnitEnum|null $sublist Part of a nested `<ul>`, or `null` when the list has no nested items.
     */
    public function __construct(
        public UnitEnum $item,
        public UnitEnum $itemActive,
        public UnitEnum $itemDisabled,
        public UnitEnum $link,
        public UnitEnum $linkActive,
        public UnitEnum $linkDisabled,
        public UnitEnum $icon,
        public UnitEnum $label,
        public UnitEnum $text,
        public UnitEnum|null $divider = null,
        public UnitEnum|null $sublist = null,
    ) {}
}
