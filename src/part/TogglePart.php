<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of a toggle, for which a theme answers.
 */
enum TogglePart
{
    /**
     * State of the button while it is on, added to {@see TogglePart::ROOT}.
     */
    case ACTIVE;

    /**
     * `<span>` around the icon.
     */
    case ICON;

    /**
     * `<button>` of the toggle, which the attributes of the component configure.
     */
    case ROOT;
}
