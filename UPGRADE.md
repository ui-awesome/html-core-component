# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.7.0

### Every project (0.7.0)

1. Update the package:

   ```bash
   composer require ui-awesome/html-core-component:^0.7 --with-all-dependencies
   ```

### Only if the project does one of these (0.7.0)

- **Extends `base\BaseItemList`, or uses `internal\Control` or `internal\ItemParts`.** The two classes are in the root
  namespace of the package. Rename their imports, here in `src` and `tests`:

  ```bash
  find src tests -name '*.php' -exec perl -pi -e 's/uiawesome\\html\\core\\component\\internal\b/uiawesome\\html\\core\\component/g' {} +
  ```

  | Before                                             | After                                     |
  | -------------------------------------------------- | ----------------------------------------- |
  | `uiawesome\html\core\component\internal\Control`   | `uiawesome\html\core\component\Control`   |
  | `uiawesome\html\core\component\internal\ItemParts` | `uiawesome\html\core\component\ItemParts` |

  A namespace inside the braces of a grouped import is not renamed, as in
  `uiawesome\html\core\component\{internal\Control, Menu}`. Rename it by hand:
  `uiawesome\html\core\component\{Control, Menu}`.

## 0.6.0

### Every project (0.6.0)

1. Upgrade PHP to `8.4` or later. A project on PHP `8.3` stays on `0.5.0`.

2. Update the package. `ui-awesome/html-attribute`, `ui-awesome/html-contracts`, `ui-awesome/html-interop` and
   `ui-awesome/html-mixin` are now part of `ui-awesome/html-core`, so remove them from `composer.json` first:

   ```bash
   composer remove --no-update ui-awesome/html-attribute ui-awesome/html-contracts ui-awesome/html-interop ui-awesome/html-mixin
   composer require ui-awesome/html-core-component:^0.6 --with-all-dependencies
   ```

   If `composer.json` lists `ui-awesome/html`, `ui-awesome/html-core` or `ui-awesome/html-helper`, add
   `ui-awesome/html:^0.8`, `ui-awesome/html-core:^0.10` or `ui-awesome/html-helper:^0.9` to the second command.

3. Rename the namespaces in the imports of the project, here in `src` and `tests`:

   ```bash
   find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Core\\Component\\Exception\b/uiawesome\\html\\core\\component\\exception/g; s/UIAwesome\\Html\\Core\\Component\b(?!\\(?:Attribute|Base|Mixin|Values)\b)/uiawesome\\html\\core\\component/g' {} +
   ```

   | Before                                      | After                                       |
   | ------------------------------------------- | ------------------------------------------- |
   | `UIAwesome\Html\Core\Component\*`           | `uiawesome\html\core\component\*`           |
   | `UIAwesome\Html\Core\Component\Exception\*` | `uiawesome\html\core\component\exception\*` |

   The namespaces `Attribute`, `Base`, `Mixin` and `Values` were removed, and the command leaves their imports as they
   are. The cases below have the replacements.

4. Apply the [HTML Core `0.10.0` guide](https://github.com/ui-awesome/html-core/blob/main/UPGRADE.md#0100).

### Only if the project does one of these (0.6.0)

- **Sets the class or the attributes of an inner element**, with setters such as `linkClass()`, `listItemAttributes()`,
  `iconClass()` or `brandClass()`. Use `part()` with a case of `AlertPart`, `BreadcrumbPart`, `DropdownPart`,
  `MenuPart`, `NavBarPart` or `TogglePart`, of `uiawesome\html\core\component\part`. The class of a state adds to the
  class of the element:

  ```php
  // before
  Menu::tag()->linkClass('nav-link')->linkActiveClass('nav-link active')->listItemAttributes(['data-x' => '1']);

  // after
  Menu::tag()
      ->part(MenuPart::LINK, 'nav-link')
      ->part(MenuPart::LINK_ACTIVE, 'active')
      ->part(MenuPart::ITEM, ['data-x' => '1']);
  ```

- **Creates items with `Item::tag()`.** Use the constructor and its named arguments `link`, `active`, `disabled`,
  `visible`, `icon`, `attributes`, `linkAttributes` and `items`:

  ```php
  // before
  Item::tag()->label('Home')->link('/')->active();

  // after
  new Item('Home', '/', active: true);
  ```

- **Applies a theme or a variant.** Use `theme()`:

  | Before                                                                            | After                                                             |
  | --------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
  | `config($config, $context)`, `Values\ComponentName`                               | `theme($theme)`                                                   |
  | `ComponentContext` with a variant                                                 | `theme($theme, AlertVariant::DANGER)`, or a case of your own enum |
  | `Values\ComponentState::DISMISSIBLE`                                              | `Alert::dismissible('Close')`                                     |
  | `Values\ToggleVariant::MENU`, `Values\ToggleVariant::MENU_DROPDOWN`               | `NavBarPart::TOGGLE`, `MenuPart::TOGGLE`                          |
  | `Values\DropdownVariant`, `Values\NavBarVariant`, `ToggleVariant::SELECTOR_THEME` | A case of your own enum, passed to `theme()`                      |
  | `menuDefaultDefinitions()`, `dropdownDefaultDefinitions()`                        | Remove it; the components inside take the theme                   |

- **Calls one of these setters.** They were removed:

  | Before                                                                                         | After                                                |
  | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------- |
  | `label($markup, false)`                                                                        | `new Item(new Markup($markup))`                      |
  | `Item::divider()`                                                                              | `Hr::tag()` among the items                          |
  | `Item::separator()`                                                                            | `Breadcrumb::separator()`, which encodes text        |
  | `Breadcrumb::ariaLabel()`                                                                      | `addAriaAttribute('label', 'Path')`                  |
  | `iconContent()`, `iconFilePath()`, `iconTag()`                                                 | `icon()`, or the `icon` argument of `Item`           |
  | `Dropdown::toggle()`, `Dropdown::toggleLabel()`                                                | `content()` and `DropdownPart::TOGGLE`               |
  | `Alert::toggle()`                                                                              | `dismissible('Close')` and `AlertPart::CLOSE`        |
  | `brandText()`, `brandImage()`, `brandLink()`                                                   | `NavBar::brand($brand, $link)`                       |
  | `brandToggle()`                                                                                | `NavBar::toggle('Menu')`                             |
  | `Menu::type('nav')`                                                                            | `Menu::nav('Main')`                                  |
  | `Menu::listDropdownItemClass()`                                                                | `MenuPart::ITEM_DROPDOWN`                            |
  | `Toggle::dataValue()`                                                                          | `Toggle::controls()`                                 |
  | `Toggle::link()`                                                                               | Remove it; a toggle is a `<button>`                  |
  | `Toggle::toggleContent()`                                                                      | `Toggle::icon()`                                     |
  | `activateItems(false)`                                                                         | Remove the call to `currentPath()`                   |
  | `ariaCurrent()`, `linkAriaCurrent()`, `listItemAriaCurrent()`                                  | Remove it, or set `linkAttributes` of the item       |
  | `prefix()`, `suffix()`, `prefixItems()`, `suffixItems()`, `container()`                        | `content()`, `icon()` or markup around the component |
  | `firstItemClass()`, `lastItemClass()`, `firstLinkClass()`, `lastLinkClass()`                   | `:first-child` and `:last-child` in the stylesheet   |
  | `template()`, `templateItem()`, `linkTag()`, `listItemTag()`, `listType()`, `linkContainer*()` | Remove it; the elements are fixed                    |
  | `begin()`, `end()`                                                                             | `content()`, with elements or a `Markup`             |

- **Extends a class of `Base`, a component, or uses a trait of `Attribute` or `Mixin`.** They were removed, and the
  components are final. Configure a component with `part()` and `theme()`, and return it from your own class.
- **Implements `ToggleInterface`.** It was removed. Use `Toggle`.
- **Uses the icons of `ui-awesome/html-svg`.** Add it to your `composer.json`; this package no longer installs it:

  ```bash
  composer require ui-awesome/html-svg:^0.9
  ```

- **Has a link or a button without a name, or with another link or button inside.** It throws `LogicException`. Add text
  or an `aria-label` attribute, and move the inner link or button out of it. Text inside an element with
  `aria-hidden="true"` names nothing.
- **Styles, scripts or tests the rendered markup.** Review these changes:
  - `Menu` renders its `<ul>` without a `<div>` around it, and its attributes go to the `<ul>`.
  - A dropdown in a menu is the `<li>`, without a `<div>` inside.
  - The item with the current path has `aria-current="page"`, also in a breadcrumb, where it is a link.
  - A disabled link has `role="link"` and `aria-disabled="true"`, and no `href`.
  - Dividers are inside an `<li>`. Icons and separators are in a `<span aria-hidden="true">`.
  - An alert, a breadcrumb or a dropdown has an `id` only when a button refers to it. Set `id()` to select it.
  - Links and buttons have no line breaks around their content.
- **Renders a `NavBar` that collapses.** Call `toggle('Menu')`. Without it there is no element around the menu to hide.

## 0.5.0

### Only if the project does one of these (0.5.0)

- **Sets with `NavBar::menuDefaultDefinitions()` or `Menu::dropdownDefaultDefinitions()` a value that the menu or
  dropdown inside sets too.** The value of the inner component wins. Remove it there to take the one of the parent.
- **Calls `hasOwnLinkTag()`.** It returns `true` only after `linkTag()` is called.
- **Passes an empty string to `listType()` or `listItemTag()`.** It throws `InvalidArgumentException`. Pass `false` to
  leave the element out.
- **Compares exception texts.** They use single quotes instead of backticks.

## 0.3.0

### Only if the project does one of these (0.3.0)

- **Uses `addDefaultProvider()`, `addThemeProvider()`, `DefaultsProviderInterface` or `ThemeProviderInterface`.** They
  were removed. Apply a `Config`, before the setters that must win over it:

  ```php
  echo Alert::tag()
      ->config($config, new ComponentContext('alert', variant: 'danger'))
      ->id('checkout-alert')
      ->content('Watch out!')
      ->render();
  ```

- **Uses the `Bootstrap5` or `Flowbite` cookbooks of `UIAwesome\Html\Core\Component\Cookbook`.** They were removed. Use
  a theme package, or your own `ThemeInterface`.
- **Styles or scripts a `Dropdown`.** The `<div>` between the container and the list was removed, and its `id`, classes
  and other attributes are on the container:

  ```html
  <!-- before -->
  <div class="dropdown">
    <button class="dropdown-toggle" type="button">Menu</button>
    <div id="user-menu">
      <ul class="dropdown-menu"></ul>
    </div>
  </div>

  <!-- after -->
  <div class="dropdown" id="user-menu">
    <button class="dropdown-toggle" type="button">Menu</button>
    <ul class="dropdown-menu"></ul>
  </div>
  ```

- **Calls `containerTag(false)` on a `Dropdown` that has an `id` or classes.** Move them to the element around it.
- **Expects an `href` on a link rendered with another tag**, such as `Menu::linkActiveTag('span')`. Set it with
  `linkAttributes()`.
- **Passes the `$override` argument to `firstItemClass()`, `firstLinkClass()`, `lastItemClass()`, `lastLinkClass()`,
  `linkActiveClass()`, `linkDisabledClass()`, `listItemActiveClass()` or `listItemDisabledClass()`.** Remove it, and
  include every class that must stay. The value replaces the base classes:

  ```php
  Menu::tag()->linkClass('nav-link')->linkActiveClass('nav-link active');
  ```

## 0.2.0

### Every project (0.2.0)

1. Upgrade PHP to `8.3` or later, then update the package:

   ```bash
   composer require ui-awesome/html-core-component:^0.2 --with-all-dependencies
   ```

2. Replace `widget()` with `tag()`, as in `Menu::tag()`.

3. Replace the tag names passed as a string with enum cases, such as `Block::NAV` or `Inline::SPAN`.

### Only if the project does one of these (0.2.0)

- **Uses the Bootstrap 5 or Flowbite component packages.** Import the components from `UIAwesome\Html\Core\Component`.
- **Extends an abstract component.** Extend the class of `UIAwesome\Html\Core\Component\Base`, such as `BaseAlert` for
  `AbstractAlert`, and rename `loadDefaultDefinitions()` to `loadDefault()`.
- **Writes the keys of a definition with parentheses, such as `'role()'`.** Write `'role'`.
- **Uses the traits of `UIAwesome\Html\Core\Component\Concern`.** Import them from `UIAwesome\Html\Core\Component\Mixin`
  or `UIAwesome\Html\Core\Component\Attribute`.
- **Imports `UIAwesome\Html\Interop\RenderInterface`.** Use `UIAwesome\Html\Contracts\RenderableInterface`.
