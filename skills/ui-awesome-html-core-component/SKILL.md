---
name: ui-awesome-html-core-component
description: Use when building or theming alerts, breadcrumbs, dropdowns, menus, navbars and toggles with ui-awesome/html-core-component in PHP. Not for Yii widgets, single HTML elements, form fields, or writing the stylesheet or the script of a CSS framework.
license: BSD-3-Clause
---

# Build accessible navigation, alerts and toggles

## Resolve the actual package

Inspect the installed package path, reference and PHP constraint before choosing an API. This checkout requires PHP
^8.4. Compare Composer installed metadata, the lockfile and actual source; modified or path repositories may differ from
a published revision. A skill installation does not install runtime dependencies.

Start with the component in `src/`, its enum in `src/part/` and `src/base/BaseComponent.php`. Guides may be excluded
from Composer archives: use the installed source or the documentation of the matching revision, not an assumed latest
API.

## Package-specific workflow

- Start every component with `tag()` and assign the instance that a setter returns. Build the entries of `Breadcrumb`,
  `Dropdown` and `Menu` with `new Item('Label', '/link', ...)` and named arguments. Use `Hr::tag()` of `ui-awesome/html`
  as a divider, and an element with a form for an action that changes data.

- Pass the path of the request to `currentPath()`. Do not write `aria-current`, `aria-expanded`, `aria-pressed`,
  `aria-controls` or `role="menu"`: the components have the states that they need.

- Style with `theme($theme, ...$variants)` once, on the outer component. Use `part(MenuPart::LINK, 'classes')` for one
  instance. Do not subclass: the components are final.

- In a theme, answer for the enums of `src/part/`. Answer `null` or an empty string for the parts that stay plain. Use a
  recipe only for an icon, or for a hook with the identifier in `Toggle::$controls`.

- Pass text as a string, and markup as an element or in a `uiawesome\html\core\Markup`, which must be trusted. Give a
  `Dropdown` or `Toggle` that shows only an icon an `aria-label`.

- The components render markup only. Dropdowns, navbars and dismissible alerts need the script of a framework, or the
  one of the components guide.

## Intended contracts that look like bugs

Do not "fix" these; they are documented behavior covered by tests.

- The theme applies when the component renders, and the setters, attributes and parts of the caller win in any order.
- A navbar without `toggle()` renders no `COLLAPSE` element.
- A theme cannot replace the role, the state or the `href` that a component needs.
- A link or a button throws `LogicException` when it is rendered without a name or with another one inside.
- A disabled link has no `href`. A dropdown in a menu is the `<li>` itself.
- The last item of a breadcrumb is the current page only when it has no link.
- `BODY`, `LABEL`, `TEXT`, `CLOSE_LABEL`, `CONTAINER`, `TOGGLE_ICON` and `TOGGLE_LABEL` render no element without
  attributes.
- A component without a message, items or content renders an empty string.
- Without an `id()`, the identifier of a controlled element is random and changes in every render.

## Verify the result

Execute focused examples against the inspected package. Assert the markup of a normal case, a disabled or current item
and a case that must fail; do not rely on disabled PHP assertions. Assert exception types rather than the exact
`exception\Message` wording. A rendered `data-*` attribute does not prove a working script: say when no browser ran.
Preserve supported PHP versions and report missing tooling rather than changing constraints. Do not install dependencies
or modify unrelated files without an authorized task.
