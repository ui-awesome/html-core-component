<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of a menu, for which a theme answers.
 */
enum MenuPart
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
     * `<li>` that holds a dropdown, added to {@see MenuPart::ITEM}.
     */
    case ITEM_DROPDOWN;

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
     * `<nav>` around the list of a menu with a landmark.
     */
    case NAV;

    /**
     * `<ul>` of the menu, which the attributes of the component configure. In a navbar, {@see NavBarPart::MENU}
     * replaces it.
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
     * `<button>` of a dropdown in the menu, in place of {@see DropdownPart::TOGGLE}.
     */
    case TOGGLE;
}
