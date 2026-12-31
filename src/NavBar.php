<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use Override;
use uiawesome\html\core\component\base\BaseComponent;
use uiawesome\html\core\component\internal\Control;
use uiawesome\html\core\component\part\NavBarPart;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline};
use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\HasContent;

/**
 * Renders a navbar: the brand, the menu of the site and a button that shows and hides the menu on small screens.
 *
 * The content comes after the menu, such as a search form.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/disclosure/
 *
 * @extends BaseComponent<NavBarPart>
 */
final class NavBar extends BaseComponent implements ContentInterface
{
    use HasContent;

    /**
     * Markup of the brand.
     */
    private string $brand = '';
    /**
     * URL of the brand, or `null` when it is not a link.
     */
    private string|null $brandLink = null;
    /**
     * Menu of the site, or `null` when the navbar has none.
     */
    private Menu|null $menu = null;
    /**
     * Text of the button, or `null` when the navbar has none.
     */
    private string|null $toggleLabel = null;

    /**
     * Sets the brand.
     *
     * @param RenderableInterface|string $content Text, which is encoded, or an element such as an `<img>`.
     * @param string|null $link URL of the link, or `null` for a brand that is not a link.
     *
     * @return static New instance with the brand.
     */
    public function brand(RenderableInterface|string $content, string|null $link = null): static
    {
        $new = clone $this;
        $new->brand = Html::content($content);
        $new->brandLink = $link;

        return $new;
    }

    /**
     * Sets the menu.
     *
     * @param Menu|null $value Menu, which takes the theme of the navbar unless it has its own; `null` removes it.
     *
     * @return static New instance with the menu.
     */
    public function menu(Menu|null $value): static
    {
        $new = clone $this;
        $new->menu = $value;

        return $new;
    }

    /**
     * Adds a button that shows and hides the menu and the content after it.
     *
     * A script, or the hook that the theme sets on {@see NavBarPart::TOGGLE}, switches them and `aria-expanded`. Without
     * a button both are always visible.
     *
     * @param string|null $label Text of the button, in the language of the page; `null` removes the button.
     *
     * @return static New instance with the button.
     */
    public function toggle(string|null $label): static
    {
        $new = clone $this;
        $new->toggleLabel = $label;

        return $new;
    }

    /**
     * Returns the part of the main element.
     *
     * @return NavBarPart Part of the main element.
     */
    #[Override]
    protected function rootPart(): NavBarPart
    {
        return NavBarPart::ROOT;
    }

    /**
     * Renders the navbar.
     *
     * @return string Rendered navbar, or an empty string without a brand, a menu and content.
     */
    #[Override]
    protected function run(): string
    {
        $body = Html::lines(
            $this->menu === null ? '' : $this->renderPart($this->menu, NavBarPart::MENU),
            $this->getContent(),
        );

        if ($this->toggleLabel !== null && $body !== '') {
            $collapse = $this->attributesOf([NavBarPart::COLLAPSE]);

            $collapse['id'] = $id = $this->controlledId($collapse, 'menu');

            $body = Html::lines(
                $this->renderToggle($id, $this->toggleLabel),
                Html::element(
                    Block::DIV,
                    $body,
                    $collapse,
                    encode: false,
                ),
            );
        }

        $content = Html::lines($this->renderBrand(), $body);

        return $content === ''
            ? ''
            : Html::element(
                Block::NAV,
                self::wrap(
                    Block::DIV,
                    $this->attributesOf([NavBarPart::CONTAINER]),
                    $content,
                ),
                $this->attributes,
                encode: false,
            );
    }

    /**
     * @return string Rendered link or `<span>`, or an empty string without a brand.
     */
    private function renderBrand(): string
    {
        return match (true) {
            $this->brand === '' => '',
            $this->brandLink === null => Html::inline(
                Inline::SPAN,
                $this->brand,
                $this->attributesOf([NavBarPart::BRAND]),
                encode: false,
            ),
            default => Control::render(
                Inline::A,
                $this->attributesOf([NavBarPart::BRAND], ['href' => $this->brandLink]),
                $this->brand,
            ),
        };
    }

    /**
     * Renders the button.
     *
     * @param string $id Identifier of the element that the button shows and hides.
     * @param string $label Text of the button.
     *
     * @return string Rendered button.
     */
    private function renderToggle(string $id, string $label): string
    {
        $icon = $this->attributesOf([NavBarPart::TOGGLE_ICON]);
        $label = self::wrap(
            Inline::SPAN,
            $this->attributesOf([NavBarPart::TOGGLE_LABEL]),
            Html::content($label),
        );

        if ($icon !== []) {
            $label = Html::inline(
                Inline::SPAN,
                '',
                [
                    'aria-hidden' => 'true',
                    ...$icon,
                ],
            ) . $label;
        }

        return $this->renderPart(
            Toggle::tag()
                ->controls($id)
                ->content(new Markup($label)),
            NavBarPart::TOGGLE,
        );
    }
}
