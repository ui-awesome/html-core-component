# Components

Every component starts with `tag()`, returns a new instance from each setter and renders when it is echoed. All of them
have the setters of the global HTML attributes, such as `id()`, `class()`, `title()` or `addAriaAttribute()`, which
configure the main element. The order of the calls does not matter.

| Setter                      | Effect                                                                                    |
| --------------------------- | ----------------------------------------------------------------------------------------- |
| `part($part, $attributes)`  | Adds classes (a string) or attributes (an array) to one part of the component.            |
| `theme($theme, ...$parts)`  | Applies a theme to the component and to the ones inside it. Extra parts are its variants. |
| `content()`                 | Adds text, which is encoded, or elements.                                                 |
| `currentPath($path)`        | In the lists of links, marks the item with the same link as the current page.             |
| `items(Item or element...)` | In the lists of links, sets the entries.                                                  |

## Alert

| Setter                | Effect                                                                |
| --------------------- | --------------------------------------------------------------------- |
| `dismissible($label)` | Adds a button that dismisses the alert, named in the page's language. |
| `icon($icon)`         | Adds a decorative icon before the message.                            |
| `role('status')`      | Announces the message when the user is idle, instead of interrupting. |

`AlertVariant` names what the alert means: `DANGER`, `INFO`, `SUCCESS` and `WARNING`. Pass one to `theme()`. A theme can
have more variants in an enum of its own.

An alert without a message renders nothing. Screen readers announce alerts that appear after the page has loaded, so do
not rely on the role for a message that is already there.

## Breadcrumb

`separator($separator)` puts text or an element between the items, hidden from assistive technology. Leave it out when
the stylesheet draws it.

The current page is the last item when it has no link. An item whose link is the `currentPath()` is the current page
too, and `new Item(..., active: true)` chooses it directly. Translate the label of the landmark with
`addAriaAttribute('label', '...')`.

## Dropdown

`content()` is what the button shows. The button controls the list by its `id`, which comes from the `id()` of the
dropdown (`account` gives `account-menu`) or is random. Name a button that shows only an icon:

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{Dropdown, Item};
use uiawesome\html\core\component\part\DropdownPart;
use uiawesome\html\core\Markup;

echo Dropdown::tag()
    ->id('order-1042')
    ->content(new Markup('<svg viewBox="0 0 16 16"><path d="M2 8h12"/></svg>'))
    ->part(DropdownPart::TOGGLE, ['aria-label' => 'Actions of order 1042'])
    ->items(new Item('Track', '/orders/1042/track'), new Item('Return', '/orders/1042/return'));
```

```html
<div id="order-1042">
<button type="button" aria-controls="order-1042-menu" aria-expanded="false" aria-label="Actions of order 1042"><svg viewBox="0 0 16 16"><path d="M2 8h12"/></svg></button>
<ul id="order-1042-menu">
<li>
<a href="/orders/1042/track">Track</a>
</li>
<li>
<a href="/orders/1042/return">Return</a>
</li>
</ul>
</div>
```

The markup is a list of links and not the ARIA `menu` role, which promises arrow keys that links do not have.

## Item

`Item` is the data of an entry of a breadcrumb, a dropdown or a menu.

| Argument         | Meaning                                                                                    |
| ---------------- | ------------------------------------------------------------------------------------------ |
| `label`          | Text, an element, or trusted markup in a `Markup` of `ui-awesome/html-core`.               |
| `link`           | URL of the link. Without it, the item is only text.                                        |
| `active`         | Whether it is the current page. By default, the link is compared with the `currentPath()`. |
| `disabled`       | Whether the link is unavailable. It loses its `href`, because a link with one still works. |
| `visible`        | Whether it is rendered.                                                                    |
| `icon`           | Decorative icon before the label.                                                          |
| `attributes`     | Attributes of the `<li>`.                                                                  |
| `linkAttributes` | Attributes of the link. `['aria-current' => 'true']` marks a choice that is not a page.    |
| `items`          | Items of a nested list.                                                                    |

Entries can also be elements: `Hr` divides the list, and a form with a button suits an action that changes data, such as
signing out.

## Menu

`nav($label)` puts the list in a `<nav>` landmark. Give each landmark of a page a different label. Inside a `NavBar`,
which is a `<nav>` already, leave it out.

A `Dropdown` among the items is the `<li>` itself, with the theme and the path of the menu.

## NavBar

| Setter                 | Effect                                                                  |
| ---------------------- | ----------------------------------------------------------------------- |
| `brand($brand, $link)` | Sets the brand: text, or an element such as an `<img>` with `alt`.      |
| `menu($menu)`          | Sets the menu.                                                          |
| `toggle($label)`       | Adds the button that shows and hides the menu and the content after it. |
| `content($content)`    | Adds content after the menu, such as a search form.                     |

Without `toggle()` there is no button and no element around the menu, so a theme cannot hide what nothing would open.

## Toggle

A toggle is off until `active()`. It announces its state with `aria-pressed` or, after `controls($id)`, with
`aria-expanded`. Its label must not change with the state.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\Toggle;

echo Toggle::tag()->content('Mute')->active(), "\n";
echo Toggle::tag()->content('Filters')->controls('filters');
```

```html
<button type="button" aria-pressed="true">Mute</button>
<button type="button" aria-controls="filters" aria-expanded="false">Filters</button>
```

## Parts

`ROOT` is the main element of each component. A state is added to its part: a link to the current page has the answers
for `LINK` and `LINK_ACTIVE`.

| Enum             | Parts                                                                                                                                       |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| `AlertPart`      | `ROOT`, `ICON`, `BODY`, `CLOSE`, `CLOSE_LABEL`; state `DISMISSIBLE`                                                                         |
| `BreadcrumbPart` | `ROOT`, `LIST`, `ITEM`, `LINK`, `TEXT`, `ICON`, `LABEL`, `SEPARATOR`; states `ITEM_ACTIVE`, `ITEM_DISABLED`, `LINK_ACTIVE`, `LINK_DISABLED` |
| `DropdownPart`   | `ROOT`, `TOGGLE`, `LIST`, `SUBLIST`, `ITEM`, `LINK`, `TEXT`, `ICON`, `LABEL`, `DIVIDER`; the same states                                    |
| `MenuPart`       | `NAV`, `ROOT`, `SUBLIST`, `ITEM`, `ITEM_DROPDOWN`, `TOGGLE`, `LINK`, `TEXT`, `ICON`, `LABEL`, `DIVIDER`; the same states                    |
| `NavBarPart`     | `ROOT`, `CONTAINER`, `BRAND`, `TOGGLE`, `TOGGLE_ICON`, `TOGGLE_LABEL`, `COLLAPSE`, `MENU`                                                   |
| `TogglePart`     | `ROOT`, `ICON`; state `ACTIVE`                                                                                                              |

- `TEXT` is the `<span>` around the icon and the label of an item without a link. A disabled item is a `LINK`.
- `AlertPart::BODY`, `CLOSE_LABEL`, every `LABEL` and `TEXT`, `NavBarPart::CONTAINER`, `TOGGLE_ICON` and `TOGGLE_LABEL`
  exist only to be styled. Without attributes, their element is not rendered.
- `NavBarPart::COLLAPSE` is rendered only with the button of `toggle()`.
- A dropdown in a menu has the button of the menu (`MenuPart::TOGGLE`), and its `<li>` has `MenuPart::ITEM` and
  `ITEM_DROPDOWN`. The list inside keeps the parts of the dropdown.
- A menu in a navbar has `NavBarPart::MENU` instead of `MenuPart::ROOT`.
- `CLOSE_LABEL` and `TOGGLE_LABEL` let a theme show an icon and hide the text visually, so the button keeps its name.

### Order

Every element merges the attributes of the theme, those that the component needs and those of the caller. Classes add
up, and the last value of any other attribute wins. A theme cannot change a role, a state or an `href`, and the caller
can change everything.

A component takes its theme when it renders, so the order of the calls does not matter. A recipe sees the component as
the caller left it, and fills only what the caller did not set: `icon()`, `separator()`, an attribute or a part of the
caller always wins, also `null`.

### Hooks for scripts

A theme can answer with the `data-*` attributes of its framework. When a hook needs the identifier of the controlled
element, a recipe reads it from the toggle:

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{NavBar, Toggle};
use uiawesome\html\core\component\part\NavBarPart;
use uiawesome\theme\{Recipe, Theme};

$theme = Theme::compose()->with(
    NavBarPart::TOGGLE,
    new Recipe(
        Toggle::class,
        ['class' => 'navbar-toggler', 'data' => ['bs-toggle' => 'collapse']],
        static fn(Toggle $toggle): Toggle => $toggle->addDataAttribute('bs-target', "#{$toggle->controls}"),
    ),
);

echo NavBar::tag()->id('site')->theme($theme)->toggle('Menu')->content('Open until 18:00');
```

```html
<nav id="site">
<button class="navbar-toggler" type="button" aria-controls="site-menu" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#site-menu">Menu</button>
<div id="site-menu">
Open until 18:00
</div>
</nav>
```

The recipe of `AlertPart::CLOSE` configures a `uiawesome\html\form\Button`.

## Behavior without a framework

The components render markup only. One script hides what a collapsed button controls, switches the buttons and removes
the dismissed alerts. It finds each element by the ID in `aria-controls`, so that element can be anywhere in the page.
Load it after the content, for example with `defer`:

```js
const sync = (button) => {
  document.getElementById(button.getAttribute("aria-controls")).hidden =
    button.getAttribute("aria-expanded") === "false";
};

document.querySelectorAll("button[aria-expanded]").forEach(sync);

document.addEventListener("click", (event) => {
  const button = event.target.closest("button[aria-controls], button[aria-pressed]");

  if (button === null) {
    return;
  }

  if (button.hasAttribute("aria-pressed")) {
    button.setAttribute("aria-pressed", String(button.getAttribute("aria-pressed") !== "true"));
  } else if (button.hasAttribute("aria-expanded")) {
    button.setAttribute("aria-expanded", String(button.getAttribute("aria-expanded") !== "true"));
    sync(button);
  } else {
    const target = document.getElementById(button.getAttribute("aria-controls"));

    // Only the close button of an alert is inside the element that it controls.
    if (target.contains(button)) {
      target.remove();
    }
  }
});
```

[Back to documentation](../README.md#documentation)
