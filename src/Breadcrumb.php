<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use Override;
use uiawesome\html\core\component\base\BaseItemList;
use uiawesome\html\core\component\internal\ItemParts;
use uiawesome\html\core\component\part\BreadcrumbPart;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Lists};

/**
 * Renders a breadcrumb: the links to the pages above the current one, in order.
 *
 * The last item is the current page when it has no link. Otherwise the current page is the item whose link is the
 * current path, or the one marked as active.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/breadcrumb/
 *
 * @extends BaseItemList<BreadcrumbPart>
 */
final class Breadcrumb extends BaseItemList
{
    /**
     * Text or markup between two items, `null` when the caller wants none, or `false` when the caller did not say, so
     * the recipe of a theme can.
     */
    private false|RenderableInterface|string|null $separator = false;

    /**
     * Sets the separator between two items, which assistive technology ignores.
     *
     * @param RenderableInterface|string|null $value Text, which is encoded, or an element; `null` removes it, also the
     * one of a theme.
     *
     * @return static New instance with the separator.
     */
    public function separator(RenderableInterface|string|null $value): static
    {
        $new = clone $this;
        $new->separator = $value;

        return $new;
    }

    /**
     * Indicates whether an item represents the page that is displayed.
     *
     * @param Item $item Item to check.
     * @param bool $isLast Whether it is the last entry of its list.
     *
     * @return bool `true` also for the last item without a link, unless the item says otherwise.
     */
    #[Override]
    protected function isCurrent(Item $item, bool $isLast): bool
    {
        return $isLast && $item->link === null
            ? $item->active ?? true
            : parent::isCurrent($item, $isLast);
    }

    /**
     * Returns the parts of the items.
     *
     * @return ItemParts Parts of the items.
     */
    #[Override]
    protected function itemParts(): ItemParts
    {
        return new ItemParts(
            item: BreadcrumbPart::ITEM,
            itemActive: BreadcrumbPart::ITEM_ACTIVE,
            itemDisabled: BreadcrumbPart::ITEM_DISABLED,
            link: BreadcrumbPart::LINK,
            linkActive: BreadcrumbPart::LINK_ACTIVE,
            linkDisabled: BreadcrumbPart::LINK_DISABLED,
            icon: BreadcrumbPart::ICON,
            label: BreadcrumbPart::LABEL,
            text: BreadcrumbPart::TEXT,
        );
    }

    /**
     * Returns the breadcrumb with the label of its landmark.
     *
     * @return static Breadcrumb with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return $this->addAriaAttribute('label', 'breadcrumb');
    }

    /**
     * Renders the `<li>` of an entry, with the separator from the previous one.
     *
     * @param string $content Markup of the entry.
     * @param int $position Position in its list, from zero.
     * @param array $attributes Attributes of the `<li>`.
     *
     * @return string Rendered `<li>`, or an empty string without content.
     *
     * @phpstan-param mixed[] $attributes
     */
    #[Override]
    protected function renderEntry(string $content, int $position, array $attributes): string
    {
        if ($content !== '' && $position > 0) {
            $content = Html::lines(
                $this->renderIcon(BreadcrumbPart::SEPARATOR, $this->separator),
                $content,
            );
        }

        return parent::renderEntry($content, $position, $attributes);
    }

    /**
     * Returns the part of the main element.
     *
     * @return BreadcrumbPart Part of the main element.
     */
    #[Override]
    protected function rootPart(): BreadcrumbPart
    {
        return BreadcrumbPart::ROOT;
    }

    /**
     * Renders the breadcrumb.
     *
     * @return string Rendered breadcrumb, or an empty string without items.
     */
    #[Override]
    protected function run(): string
    {
        $items = $this->renderItems($this->items);

        if ($items === '') {
            return '';
        }

        return Html::element(
            Block::NAV,
            Html::element(
                Lists::OL,
                $items,
                $this->attributesOf([BreadcrumbPart::LIST]),
                encode: false,
            ),
            $this->attributes,
            encode: false,
        );
    }
}
