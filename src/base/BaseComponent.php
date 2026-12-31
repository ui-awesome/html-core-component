<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\base;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\global\HasGlobalAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\component\exception\Message;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\core\mixin\HasParts;
use uiawesome\html\flow\Hr;
use uiawesome\html\form\Button;
use uiawesome\html\helper\{Attributes, Enum, Naming};
use uiawesome\theme\Theme;
use UnitEnum;

use function is_string;

/**
 * Provides the base implementation for components, whose elements are the parts that a {@see Theme} answers for.
 *
 * Every element merges the attributes of the theme, those that the component needs to work, such as roles and states,
 * and those of the caller, in that order, as {@see Attributes::merge()} does. A theme can therefore not break a
 * component, and the caller can change everything.
 *
 * @template TPart of UnitEnum
 */
abstract class BaseComponent extends BaseTag
{
    use HasGlobalAttributes;
    use HasParts;

    /**
     * Returns the part of the main element, which the attributes of the component configure.
     *
     * @return UnitEnum Part of the main element.
     *
     * @phpstan-return TPart
     */
    abstract protected function rootPart(): UnitEnum;

    /**
     * Adds attributes to a part of the component.
     *
     * They win over the theme, whatever the order of the calls. Classes accumulate, any other attribute replaces the
     * one of the theme or of the component, and `null` removes it.
     *
     * Usage example:
     * ```php
     * $menu->part(MenuPart::LINK, 'nav-link')->part(MenuPart::LINK, ['data-turbo' => 'false']);
     * ```
     *
     * @param UnitEnum $part Part to configure, from the enum of this component.
     * @param array|string $attributes HTML attributes, or CSS classes.
     *
     * @throws InvalidArgumentException if the part belongs to another component.
     *
     * @return static New instance with the attributes.
     *
     * @phpstan-param TPart $part
     * @phpstan-param mixed[]|string $attributes
     */
    public function part(UnitEnum $part, array|string $attributes): static
    {
        $root = $this->rootPart();

        if ($part instanceof $root === false) {
            throw new InvalidArgumentException(
                Message::PART_NOT_SUPPORTED->getMessage($part::class, $part->name, static::class),
            );
        }

        $attributes = is_string($attributes) ? ['class' => $attributes] : $attributes;

        if ($part === $root) {
            return $this->attributes($attributes);
        }

        $new = clone $this;

        $new->parts[$part->name][] = $attributes;

        return $new;
    }

    /**
     * Sets the theme of the component and of the components that it contains, except those with a theme of their own.
     *
     * The answers apply when the component renders, so what the caller sets wins, before or after this call.
     *
     * @param Theme $theme Theme that answers for the parts.
     * @param UnitEnum ...$parts Parts that the main element represents besides its own, such as a variant, in order.
     *
     * @return static New instance with the theme.
     */
    #[Override]
    public function theme(Theme $theme, UnitEnum ...$parts): static
    {
        return parent::theme($theme, $this->rootPart(), ...$parts);
    }

    /**
     * Returns the `id` of an element that a button of this component shows and hides.
     *
     * @param array $attributes Attributes of the element.
     * @param string $suffix Text that tells the element from the main one, such as `menu`.
     *
     * @return string Its own `id`, or one based on the `id` of the component, or a random one.
     *
     * @phpstan-param mixed[] $attributes
     */
    protected function controlledId(array $attributes, string $suffix): string
    {
        if (isset($attributes['id'])) {
            return Enum::normalizeStringValue($attributes['id']);
        }

        $id = $this->getAttribute('id');

        return $id === null
            ? Naming::generateId("{$suffix}-")
            : Enum::normalizeStringValue($id) . "-{$suffix}";
    }

    /**
     * Returns this component with the theme of the one that contains it, unless it has its own.
     *
     * @param Theme|null $theme Theme of the component that contains this one.
     * @param UnitEnum $part Part that the main element represents there.
     *
     * @return static Themed component, or the same instance without a theme to apply.
     */
    protected function inherit(Theme|null $theme, UnitEnum $part): static
    {
        return $theme === null || $this->theme !== null ? $this : parent::theme($theme, $part);
    }

    /**
     * Indicates whether a theme can set an attribute, which excludes the ones that the component needs to work.
     *
     * @param string $name Attribute name.
     *
     * @return bool `true` when the component does not have the attribute.
     */
    #[Override]
    protected function isOpenToTheme(string $name): bool
    {
        return isset($this->attributes[$name]) === false;
    }

    /**
     * Renders a decorative icon, hidden from assistive technology.
     *
     * @param UnitEnum $part Part of the element around the icon.
     * @param false|RenderableInterface|string|null $icon Text or markup of the icon; `null` or `false` for none.
     *
     * @return string Rendered icon, or an empty string without one.
     */
    protected function renderIcon(UnitEnum $part, false|RenderableInterface|string|null $icon): string
    {
        return $icon === null || $icon === false
            ? ''
            : Html::inline(Inline::SPAN, Html::content($icon), $this->attributesOf([$part], ['aria-hidden' => 'true']), encode: false);
    }

    /**
     * Renders an element or a component that this one contains, as one of its parts.
     *
     * @param Button|Hr|self $element Element to render.
     * @param UnitEnum $part Part that it represents.
     *
     * @return string Rendered element.
     *
     * @phpstan-param Button|Hr|self<covariant UnitEnum> $element
     */
    protected function renderPart(Button|Hr|self $element, UnitEnum $part): string
    {
        if ($element instanceof self) {
            $element = $element->inherit($this->theme, $part);
        } elseif ($this->theme !== null && $element->theme === null) {
            $element = $element->theme($this->theme, $part);
        }

        foreach ($this->parts[$part->name] ?? [] as $attributes) {
            $element = $element->attributes($attributes);
        }

        return $element->render();
    }

    /**
     * Returns the attributes of the main element in a state.
     *
     * @param UnitEnum $state Part of the state.
     *
     * @return array HTML attributes.
     *
     * @phpstan-param TPart $state
     *
     * @phpstan-return mixed[]
     */
    protected function rootAttributes(UnitEnum $state): array
    {
        $attributes = $this->attributesOf([$state]);

        return Attributes::merge(['class' => $this->getAttribute('class')], $attributes, $this->attributes);
    }
}
