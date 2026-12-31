<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of a navbar, for which a theme answers.
 */
enum NavBarPart
{
    /**
     * `<a>` of the brand, or `<span>` when the brand has no link.
     */
    case BRAND;

    /**
     * `<div>` around the menu and the content after it, which the button shows and hides. It is not rendered without a
     * button, because nothing could open it.
     */
    case COLLAPSE;

    /**
     * `<div>` around everything in the navbar. It is not rendered without an answer.
     */
    case CONTAINER;

    /**
     * `<ul>` of the menu, in place of {@see MenuPart::ROOT}.
     */
    case MENU;

    /**
     * `<nav>` of the navbar, which the attributes of the component configure.
     */
    case ROOT;

    /**
     * `<button>` that shows and hides {@see NavBarPart::COLLAPSE}.
     */
    case TOGGLE;

    /**
     * `<span>` that a stylesheet turns into an icon, hidden from assistive technology. It is not rendered without an
     * answer.
     */
    case TOGGLE_ICON;

    /**
     * `<span>` around the text of the button, for a theme that shows an icon and hides the text visually.
     */
    case TOGGLE_LABEL;
}
