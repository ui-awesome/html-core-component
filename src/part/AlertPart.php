<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names the parts of an alert, for which a theme answers.
 */
enum AlertPart
{
    /**
     * `<div>` around the message. The message has no element of its own without an answer.
     */
    case BODY;

    /**
     * `<button>` that dismisses the alert.
     */
    case CLOSE;

    /**
     * `<span>` around the text of the close button, for a theme that shows an icon and hides the text visually.
     */
    case CLOSE_LABEL;

    /**
     * State of the root element of an alert with a close button, added to {@see AlertPart::ROOT}.
     */
    case DISMISSIBLE;

    /**
     * `<span>` around the icon.
     */
    case ICON;

    /**
     * `<div>` of the alert, which the attributes of the component configure.
     */
    case ROOT;
}
