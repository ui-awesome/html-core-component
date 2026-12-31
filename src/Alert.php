<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use Override;
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\mixin\HasIcon;
use uiawesome\html\core\component\part\AlertPart;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline};
use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\HasContent;
use uiawesome\html\form\Button;

/**
 * Renders an alert: a brief, important message that assistive technology announces as soon as it appears.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/alert/
 *
 * @extends BaseComponent<AlertPart>
 */
final class Alert extends BaseComponent implements ContentInterface
{
    use HasContent;
    use HasIcon;

    /**
     * Text of the close button, or `null` when the alert has none.
     */
    private string|null $closeLabel = null;

    /**
     * Adds a button that dismisses the alert.
     *
     * The button names the alert in `aria-controls`. Removing it is the task of a script, or of the hook that the theme
     * sets on {@see AlertPart::CLOSE}.
     *
     * @param string|null $label Text of the button, in the language of the page; `null` removes the button.
     *
     * @return static New instance with the button.
     */
    public function dismissible(string|null $label): static
    {
        $new = clone $this;
        $new->closeLabel = $label;

        return $new;
    }

    /**
     * Returns the alert with its role.
     *
     * @return static Alert with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return $this->role('alert');
    }

    /**
     * Returns the part of the main element.
     *
     * @return AlertPart Part of the main element.
     */
    #[Override]
    protected function rootPart(): AlertPart
    {
        return AlertPart::ROOT;
    }

    /**
     * Renders the alert.
     *
     * @return string Rendered alert, or an empty string without a message.
     */
    #[Override]
    protected function run(): string
    {
        if ($this->getContent() === '') {
            return '';
        }

        $attributes = $this->attributes;
        $close = '';

        if ($this->closeLabel !== null) {
            $attributes = $this->rootAttributes(AlertPart::DISMISSIBLE);
            $attributes['id'] = $id = $this->controlledId($attributes, 'alert');

            $label = self::wrap(
                Inline::SPAN,
                $this->attributesOf([AlertPart::CLOSE_LABEL]),
                Html::content($this->closeLabel),
            );

            $close = $this->renderPart(
                Button::tag()
                    ->type('button')
                    ->addAriaAttribute('controls', $id)
                    ->content(new Markup($label)),
                AlertPart::CLOSE,
            );
        }

        return Html::element(
            Block::DIV,
            Html::lines(
                $this->renderIcon(AlertPart::ICON, $this->icon),
                self::wrap(
                    Block::DIV,
                    $this->attributesOf([AlertPart::BODY]),
                    $this->getContent(),
                ),
                $close,
            ),
            $attributes,
            encode: false,
        );
    }
}
