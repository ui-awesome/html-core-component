<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\exception;

use function sprintf;

/**
 * Defines exception message templates.
 *
 * Use {@see Message::getMessage()} to format the template with `sprintf()` arguments.
 */
enum Message: string
{
    /**
     * Error when a link or a button contains another interactive element.
     */
    case CONTROL_HAS_INTERACTIVE_CONTENT = "The '<%s>' element cannot contain an interactive element, such as a link "
        . 'or a button.';

    /**
     * Error when a link or a button has nothing that names it.
     */
    case CONTROL_HAS_NO_NAME = "The '<%s>' element needs text or an 'aria-label', 'aria-labelledby' or 'title' "
        . 'attribute.';

    /**
     * Error when a part belongs to another component.
     */
    case PART_NOT_SUPPORTED = "'%s::%s' is not a part of '%s'.";

    /**
     * Returns the message with its arguments.
     *
     * @param int|string ...$arguments Values for the placeholders of the template, in order.
     *
     * @return string Formatted message.
     */
    public function getMessage(int|string ...$arguments): string
    {
        return sprintf($this->value, ...$arguments);
    }
}
