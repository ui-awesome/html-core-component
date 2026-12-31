<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of a breadcrumb, for which a theme answers.
 */
enum BreadcrumbPart
{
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
     * `<ol>` with the items.
     */
    case LIST;

    /**
     * `<nav>` of the breadcrumb, which the attributes of the component configure.
     */
    case ROOT;

    /**
     * `<span>` around the separator between two items.
     */
    case SEPARATOR;

    /**
     * `<span>` around the icon and the label of an item without a link. They have no element of their own without an
     * answer.
     */
    case TEXT;
}
