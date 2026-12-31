<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use LogicException;
use Override;
use uiawesome\html\core\attribute\CanBeDisabled;
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\internal\Control;
use uiawesome\html\core\component\mixin\HasIcon;
use uiawesome\html\core\component\part\TogglePart;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\core\mixin\HasContent;

/**
 * Renders a toggle: a button that is on or off.
 *
 * It announces its state with `aria-pressed` or, when it shows and hides another element, with `aria-expanded`. A
 * script switches the state. The label must not change with it, or both changes are announced at once.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/button/
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/disclosure/
 *
 * @extends BaseComponent<TogglePart>
 */
final class Toggle extends BaseComponent implements ContentInterface
{
    use CanBeDisabled;
    use HasContent;
    use HasIcon;

    /**
     * Identifier of the element that the button shows and hides, or `null` when it only has a state.
     *
     * The recipe of a theme reads it for the hooks of a script, such as `data-bs-target`.
     */
    public private(set) string|null $controls = null;
    /**
     * Whether the button is on.
     */
    private bool $active = false;

    /**
     * Sets the state of the button.
     *
     * @param bool $value Whether the button is on, or the element that it controls is visible.
     *
     * @return static New instance with the state.
     */
    public function active(bool $value = true): static
    {
        $new = $this->addAriaAttribute(
            $this->controls === null ? 'pressed' : 'expanded',
            $value,
        );

        $new->active = $value;

        return $new;
    }

    /**
     * Sets the element that the button shows and hides.
     *
     * @param string $id Identifier of the element.
     *
     * @return static New instance that announces whether the element is visible.
     */
    public function controls(string $id): static
    {
        $new = $this->ariaAttributes(
            [
                'controls' => $id,
                'expanded' => $this->active,
                'pressed' => null,
            ],
        );

        $new->controls = $id;

        return $new;
    }

    /**
     * Returns a button that is off and does not submit a form.
     *
     * @return static Toggle with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return $this
            ->addAttribute('type', 'button')
            ->active(false);
    }

    /**
     * Returns the part of the main element.
     *
     * @return TogglePart Part of the main element.
     */
    #[Override]
    protected function rootPart(): TogglePart
    {
        return TogglePart::ROOT;
    }

    /**
     * Renders the toggle.
     *
     * @throws LogicException if the button contains another interactive element, or if nothing names it.
     *
     * @return string Rendered toggle.
     */
    #[Override]
    protected function run(): string
    {
        return Control::render(
            Inline::BUTTON,
            $this->active ? $this->rootAttributes(TogglePart::ACTIVE) : $this->attributes,
            $this->getContent(),
            $this->renderIcon(TogglePart::ICON, $this->icon),
        );
    }
}
