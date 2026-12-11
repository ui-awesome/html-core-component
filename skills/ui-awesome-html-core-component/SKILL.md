---
name: ui-awesome-html-core-component
description: Use when working with alerts, menus and navigation primitives in ui-awesome/html-core-component PHP applications.
license: BSD-3-Clause
---

# Work with alerts, menus and navigation primitives

## Resolve the actual package

Inspect the installed package path, reference and PHP constraint before choosing an API. This checkout currently
requires PHP ^8.3. Compare Composer installed metadata, the lockfile and actual source; modified/path repositories may
differ from a published revision. A skill installation does not install runtime dependencies.

Start with `src/Base/BaseBreadcrumb.php` and only the related source, tests and guide needed for the task. Guides may be
excluded from Composer archives: use the installed source or matching-revision repository documentation, not an assumed
latest API. Do not use this package as a substitute for unrelated Yii widgets, database models or frontend asset
management.

## Package-specific workflow

- Use concrete `Alert`, `Breadcrumb`, `Dropdown`, `NavBar`, `Toggle`, `Item` and `Menu` classes or their actual base
  classes. These produce markup; they do not install Bootstrap, Tailwind or browser interaction code.

- Inspect active-path matching and disabled-link behavior in the selected component before asserting classes or ARIA
  output. Generic renderable items and `Item` instances may follow different paths.

- Use application-scoped Config and semantic ComponentContext for themes. Preserve caller overrides and assign returned
  immutable instances.

- Treat labels and raw markup according to the actual setter. Test encoded labels, active/disabled items, toggles and
  clone reuse; a rendered data attribute does not prove working JavaScript.

## Verify the result

Execute focused examples against the inspected package and its actual dependencies. Assert normal, boundary and negative
cases with explicit failures; do not rely on disabled PHP assertions. Preserve supported PHP versions and report missing
runtime/tooling rather than changing constraints to manufacture a pass. Distinguish syntax, behavior, native skill
activation, browser integration and published distribution. Do not install dependencies or modify unrelated files
without an authorized task. Use the public AI assistance guide for example prompts; maintainer evidence stays private.
