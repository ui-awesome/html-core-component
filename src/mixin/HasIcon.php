<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\mixin;

use uiawesome\html\core\contracts\RenderableInterface;

/**
 * Provides an immutable API for the decorative icon of a component.
 */
trait HasIcon
{
    /**
     * Text or markup of the icon, `null` when the caller wants none, or `false` when the caller did not say, so the recipe
     * of a theme can.
     */
    protected false|RenderableInterface|string|null $icon = false;

    /**
     * Sets a decorative icon, which assistive technology ignores.
     *
     * @param RenderableInterface|string|null $value Text, which is encoded, or an element such as an `<svg>`; `null`
     * removes the icon, also the one of a theme.
     *
     * @return static New instance with the icon.
     */
    public function icon(RenderableInterface|string|null $value): static
    {
        $new = clone $this;
        $new->icon = $value;

        return $new;
    }
}
