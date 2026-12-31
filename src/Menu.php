<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use Override;
use uiawesome\html\core\component\base\BaseItemList;
use uiawesome\html\core\component\internal\ItemParts;
use uiawesome\html\core\component\part\MenuPart;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Lists};

/**
 * Renders a menu: a list of links to the pages of a site, with nested lists and dropdowns.
 *
 * It is the navigation menu of HTML and not the ARIA `menu` role, which belongs to the commands of an application.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/practices/landmark-regions/
 *
 * @extends BaseItemList<MenuPart>
 */
final class Menu extends BaseItemList
{
    /**
     * Label of the navigation landmark, or `null` when the menu renders only the list.
     */
    private string|null $landmark = null;

    /**
     * Puts the list in a `<nav>`, which assistive technology offers as a landmark.
     *
     * Do not use it inside another `<nav>`, such as the one of a {@see NavBar}.
     *
     * @param string|null $label Name of the landmark, different from the others of the page and without the word
     * "navigation"; `null` removes the `<nav>`.
     *
     * @return static New instance with the landmark.
     */
    public function nav(string|null $label): static
    {
        $new = clone $this;
        $new->landmark = $label;

        return $new;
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
            item: MenuPart::ITEM,
            itemActive: MenuPart::ITEM_ACTIVE,
            itemDisabled: MenuPart::ITEM_DISABLED,
            link: MenuPart::LINK,
            linkActive: MenuPart::LINK_ACTIVE,
            linkDisabled: MenuPart::LINK_DISABLED,
            icon: MenuPart::ICON,
            label: MenuPart::LABEL,
            text: MenuPart::TEXT,
            divider: MenuPart::DIVIDER,
            sublist: MenuPart::SUBLIST,
        );
    }

    /**
     * Renders an element that is not an item, where a dropdown is the `<li>` itself.
     *
     * @param RenderableInterface $element Element to render.
     * @param int $position Position in its list, from zero.
     *
     * @return string Rendered `<li>`, or an empty string when the element renders nothing.
     */
    #[Override]
    protected function renderElement(RenderableInterface $element, int $position): string
    {
        return $element instanceof Dropdown
            ? $element->inMenu($this)->render()
            : parent::renderElement($element, $position);
    }

    /**
     * Returns the part of the main element.
     *
     * @return MenuPart Part of the main element.
     */
    #[Override]
    protected function rootPart(): MenuPart
    {
        return MenuPart::ROOT;
    }

    /**
     * Renders the menu.
     *
     * @return string Rendered menu, or an empty string without items.
     */
    #[Override]
    protected function run(): string
    {
        $items = $this->renderItems($this->items);

        if ($items === '') {
            return '';
        }

        $list = Html::element(Lists::UL, $items, $this->attributes, encode: false);

        return $this->landmark === null
            ? $list
            : Html::element(
                Block::NAV,
                $list,
                $this->attributesOf([MenuPart::NAV], ['aria-label' => $this->landmark]),
                encode: false,
            );
    }
}
