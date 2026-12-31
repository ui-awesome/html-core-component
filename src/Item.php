<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use uiawesome\html\core\contracts\RenderableInterface;

/**
 * Represents an entry of a {@see Menu}, a {@see Dropdown} or a {@see Breadcrumb}.
 *
 * An item is only data. The component that contains it renders the `<li>`, which is valid only inside a list.
 */
final readonly class Item
{
    /**
     * Creates an item.
     *
     * @param RenderableInterface|string $label Text, which is encoded, or an element that renders markup.
     * @param string|null $link URL of the link, or `null` for an item that is only text.
     * @param bool|null $active Whether it is the page that is displayed, or `null` to compare the link with the current
     * path of the component.
     * @param bool $disabled Whether the link is announced as unavailable and leads nowhere.
     * @param bool $visible Whether the item is rendered.
     * @param RenderableInterface|string|null $icon Decorative icon before the label, as text or as an element.
     * @param array $attributes HTML attributes of the `<li>`.
     * @param array $linkAttributes HTML attributes of the link.
     * @param array $items Items of a nested list.
     *
     * @phpstan-param mixed[] $attributes
     * @phpstan-param mixed[] $linkAttributes
     * @phpstan-param array<self|RenderableInterface> $items
     */
    public function __construct(
        public RenderableInterface|string $label,
        public string|null $link = null,
        public bool|null $active = null,
        public bool $disabled = false,
        public bool $visible = true,
        public RenderableInterface|string|null $icon = null,
        public array $attributes = [],
        public array $linkAttributes = [],
        public array $items = [],
    ) {}
}
