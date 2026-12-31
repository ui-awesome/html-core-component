<?php

declare(strict_types=1);

namespace uiawesome\html\core\component;

use BackedEnum;
use Override;
use uiawesome\html\core\component\base\BaseItemList;
use uiawesome\html\core\component\internal\ItemParts;
use uiawesome\html\core\component\part\{DropdownPart, MenuPart};
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Lists};
use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\HasContent;

/**
 * Renders a dropdown: a button that shows and hides a list of links.
 *
 * The content is what the button shows. The markup follows the disclosure pattern and not the ARIA `menu` role, which
 * promises a keyboard interaction that links do not have. A script switches the list and `aria-expanded`.
 *
 * @see https://www.w3.org/WAI/ARIA/apg/patterns/disclosure/examples/disclosure-navigation/
 *
 * @extends BaseItemList<DropdownPart>
 */
final class Dropdown extends BaseItemList implements ContentInterface
{
    use HasContent;

    /**
     * Tag of the main element.
     */
    private BackedEnum $tag = Block::DIV;
    /**
     * Part of the button.
     */
    private DropdownPart|MenuPart $togglePart = DropdownPart::TOGGLE;

    /**
     * Returns the dropdown as an entry of a menu, where the `<li>` is its main element.
     *
     * @internal {@see Menu} calls it when it renders.
     *
     * @param Menu $menu Menu that contains the dropdown.
     *
     * @return static Dropdown with the theme, the current path and the button of the menu.
     */
    public function inMenu(Menu $menu): static
    {
        $new = clone $this;

        $new->currentPath ??= $menu->currentPath;
        $new->tag = Lists::LI;
        $new->theme ??= $menu->theme;
        $new->togglePart = MenuPart::TOGGLE;

        $new->attributes = $menu->attributesOf(
            [
                MenuPart::ITEM,
                MenuPart::ITEM_DROPDOWN,
            ],
            [],
            $this->removed,
            $this->attributes,
        );
        $new->parts[MenuPart::TOGGLE->name] = [
            ...$menu->parts[MenuPart::TOGGLE->name] ?? [],
            ...$this->parts[DropdownPart::TOGGLE->name] ?? [],
        ];

        return $new;
    }

    /**
     * Returns the parts of the items.
     *
     * @return ItemParts Parts of the items.
     */
    #[Override]
    protected function itemParts(): ItemParts
    {
        return new ItemParts(
            item: DropdownPart::ITEM,
            itemActive: DropdownPart::ITEM_ACTIVE,
            itemDisabled: DropdownPart::ITEM_DISABLED,
            link: DropdownPart::LINK,
            linkActive: DropdownPart::LINK_ACTIVE,
            linkDisabled: DropdownPart::LINK_DISABLED,
            icon: DropdownPart::ICON,
            label: DropdownPart::LABEL,
            text: DropdownPart::TEXT,
            divider: DropdownPart::DIVIDER,
            sublist: DropdownPart::SUBLIST,
        );
    }

    /**
     * Returns the part of the main element.
     *
     * @return DropdownPart Part of the main element.
     */
    #[Override]
    protected function rootPart(): DropdownPart
    {
        return DropdownPart::ROOT;
    }

    /**
     * Renders the dropdown.
     *
     * @return string Rendered dropdown, or an empty string without items.
     */
    #[Override]
    protected function run(): string
    {
        $items = $this->renderItems($this->items);

        if ($items === '') {
            return '';
        }

        $list = $this->attributesOf([DropdownPart::LIST]);

        $list['id'] = $id = $this->controlledId($list, 'menu');

        return Html::element(
            $this->tag,
            Html::lines(
                $this->renderPart(
                    Toggle::tag()
                        ->controls($id)
                        ->content(new Markup($this->getContent())),
                    $this->togglePart,
                ),
                Html::element(
                    Lists::UL,
                    $items,
                    $list,
                    encode:
                    false,
                ),
            ),
            $this->attributes,
            encode: false,
        );
    }
}
