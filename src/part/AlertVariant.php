<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\part;

/**
 * Names what an alert means. Pass a case to `theme()` to add its answer to {@see AlertPart::ROOT}.
 */
enum AlertVariant: string
{
    /**
     * An error, or a consequence that cannot be undone.
     */
    case DANGER = 'danger';

    /**
     * Neutral information.
     */
    case INFO = 'info';

    /**
     * An action that finished as expected.
     */
    case SUCCESS = 'success';

    /**
     * Something that needs attention before it becomes an error.
     */
    case WARNING = 'warning';
}
