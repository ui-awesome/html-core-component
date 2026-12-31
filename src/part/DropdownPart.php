<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of a dropdown, for which a theme answers.
 */
enum DropdownPart
{
    /**
     * `<hr>` between two items.
     */
    case DIVIDER;

    /**
     * `<span>` around the icon of an item.
     */
    case ICON;

    /**
     * `<li>` of every item.
     */
    case ITEM;

    /**
     * State of the `<li>` of the current page, added to the part `ITEM`.
     */
    case ITEM_ACTIVE;

    /**
     * State of the `<li>` of a disabled item, added to the part `ITEM`.
     */
    case ITEM_DISABLED;

    /**
     * `<span>` around the label of an item. The label has no element of its own without an answer.
     */
    case LABEL;

    /**
     * `<a>` of an item.
     */
    case LINK;

    /**
     * State of the link to the current page, added to the part `LINK`.
     */
    case LINK_ACTIVE;

    /**
     * State of a disabled link, added to the part `LINK`.
     */
    case LINK_DISABLED;

    /**
     * `<ul>` that the button shows and hides.
     */
    case LIST;

    /**
     * `<div>` of the dropdown, which the attributes of the component configure.
     */
    case ROOT;

    /**
     * `<ul>` with the items nested in an item.
     */
    case SUBLIST;

    /**
     * `<span>` around the icon and the label of an item without a link. They have no element of their own without an
     * answer.
     */
    case TEXT;

    /**
     * `<button>` that shows and hides the list. In a menu, {@see MenuPart::TOGGLE} replaces it.
     */
    case TOGGLE;
}
