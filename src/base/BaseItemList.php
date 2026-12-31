<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\base;

use uiawesome\html\core\component\internal\{Control, ItemParts};
use uiawesome\html\core\component\Item;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Inline, Lists};
use uiawesome\html\flow\Hr;
use UnitEnum;

use function array_filter;
use function array_values;
use function count;

/**
 * Provides the base implementation for components that render a list of links.
 *
 * Every entry is an `<li>`. An {@see Item} becomes a link, and any other element keeps its markup, such as an {@see Hr}
 * that divides the list or a form with a button.
 *
 * @template TPart of UnitEnum
 *
 * @extends BaseComponent<TPart>
 */
abstract class BaseItemList extends BaseComponent
{
    /**
     * Path of the page that is displayed, or `null` when it is unknown.
     */
    protected string|null $currentPath = null;
    /**
     * @var array<Item|RenderableInterface> Entries of the list, in order.
     */
    protected array $items = [];

    /**
     * Returns the parts of the items, as this component names them.
     *
     * @return ItemParts Parts of the items.
     */
    abstract protected function itemParts(): ItemParts;

    /**
     * Sets the path of the page that is displayed, so the item with the same link is marked as current.
     *
     * @param string|null $value Path to compare with the link of every item, or `null` to compare none.
     *
     * @return static New instance with the path.
     */
    public function currentPath(string|null $value): static
    {
        $new = clone $this;

        $new->currentPath = $value;

        return $new;
    }

    /**
     * Sets the entries of the list.
     *
     * @param Item|RenderableInterface ...$values Items, or elements that render their own markup inside the `<li>`.
     *
     * @return static New instance with the entries.
     */
    public function items(Item|RenderableInterface ...$values): static
    {
        $new = clone $this;

        $new->items = $values;

        return $new;
    }

    /**
     * Indicates whether an item represents the page that is displayed.
     *
     * @param Item $item Item to check.
     * @param bool $isLast Whether it is the last entry of its list.
     *
     * @return bool `true` when the item says so, or when its link is the current path.
     */
    protected function isCurrent(Item $item, bool $isLast): bool
    {
        return $item->active ?? ($item->link !== null && $item->link === $this->currentPath);
    }

    /**
     * Renders an element that is not an item.
     *
     * @param RenderableInterface $element Element to render.
     * @param int $position Position in its list, from zero.
     *
     * @return string Rendered `<li>`, or an empty string when the element renders nothing.
     */
    protected function renderElement(RenderableInterface $element, int $position): string
    {
        $parts = $this->itemParts();

        $content = match (true) {
            $element instanceof BaseComponent => $element->inherit($this->theme, $element->rootPart())->render(),
            $element instanceof Hr && $parts->divider !== null => $this->renderPart($element, $parts->divider),
            default => $element->render(),
        };

        return $this->renderEntry($content, $position, $this->attributesOf([$parts->item]));
    }

    /**
     * Renders the `<li>` of an entry.
     *
     * @param string $content Markup of the entry.
     * @param int $position Position in its list, from zero.
     * @param array $attributes Attributes of the `<li>`.
     *
     * @return string Rendered `<li>`, or an empty string without content.
     *
     * @phpstan-param mixed[] $attributes
     */
    protected function renderEntry(string $content, int $position, array $attributes): string
    {
        return $content === '' ? '' : Html::element(Lists::LI, $content, $attributes, encode: false);
    }

    /**
     * Renders entries, without the invisible ones.
     *
     * @param array $entries Entries to render.
     *
     * @return string Rendered `<li>` elements, or an empty string when there are none.
     *
     * @phpstan-param array<Item|RenderableInterface> $entries
     */
    protected function renderItems(array $entries): string
    {
        $entries = array_values(
            array_filter(
                $entries,
                static fn(Item|RenderableInterface $entry): bool => $entry instanceof Item === false || $entry->visible,
            ),
        );
        $last = count($entries) - 1;
        $lines = [];

        foreach ($entries as $position => $entry) {
            $lines[] = $entry instanceof Item
                ? $this->renderItem($entry, $position, $position === $last)
                : $this->renderElement($entry, $position);
        }

        return Html::lines(...$lines);
    }

    /**
     * Renders an item with its nested items.
     *
     * The current page is announced by the link or, in an item without one, by the `<li>`. A disabled link has no `href`,
     * as the HTML and ARIA specifications recommend.
     *
     * @param Item $item Item to render.
     * @param int $position Position in its list, from zero.
     * @param bool $isLast Whether it is the last entry of its list.
     *
     * @return string Rendered `<li>`.
     *
     * @see https://www.w3.org/TR/html-aria/#docconformance-attr
     */
    private function renderItem(Item $item, int $position, bool $isLast): string
    {
        $parts = $this->itemParts();

        $itemParts = [$parts->item];
        $linkParts = [$parts->link];
        $current = [];
        $target = ['href' => $item->link];

        if ($item->disabled) {
            $itemParts[] = $parts->itemDisabled;
            $linkParts[] = $parts->linkDisabled;
            $target = ['aria-disabled' => 'true', 'role' => 'link'];
        } elseif ($this->isCurrent($item, $isLast)) {
            $itemParts[] = $parts->itemActive;
            $linkParts[] = $parts->linkActive;
            $current = ['aria-current' => 'page'];
        }

        $icon = $this->renderIcon($parts->icon, $item->icon);
        $label = self::wrap(Inline::SPAN, $this->attributesOf([$parts->label]), Html::content($item->label));

        if ($item->link !== null || $item->disabled) {
            $content = Control::render(
                Inline::A,
                $this->attributesOf($linkParts, [...$target, ...$current], $item->linkAttributes),
                $label,
                $icon,
            );
            $current = [];
        } else {
            $content = self::wrap(Inline::SPAN, $this->attributesOf([$parts->text]), "{$icon}{$label}");
        }

        $sublist = $this->renderItems($item->items);

        if ($sublist !== '') {
            $sublist = Html::element(
                Lists::UL,
                $sublist,
                $this->attributesOf($parts->sublist === null ? [] : [$parts->sublist]),
                encode: false,
            );
        }

        return $this->renderEntry(
            Html::lines($content, $sublist),
            $position,
            $this->attributesOf($itemParts, $current, $item->attributes),
        );
    }
}
