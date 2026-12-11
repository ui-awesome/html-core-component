<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/ui-awesome/html-core-component" target="_blank">
        <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    </a>
    <h1 align="center">Html Core Component</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/html-core-component/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core-component/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/html-core-component" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/html-core-component.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html-core-component/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Fhtml-core-component%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/html-core-component/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core-component/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>Composable, immutable PHP primitives for building UI components: alerts, breadcrumbs, dropdowns, navbars, toggles, and menu items.</strong><br>
    <em>Accessible by default, fluent API, framework-friendly data hooks, and rendering powered by html-core.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-core-component/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-core-component/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

### Installation

```bash
composer require ui-awesome/html-core-component:^0.5
```

### Quick start

This package ships both abstract base classes (for subclassing) and ready-to-use concrete classes (`Alert`,
`Breadcrumb`, `Dropdown`, `NavBar`, `Toggle`, `Item`, `Menu`). The concrete classes can be used directly via `::tag()`
without any subclassing.

The exposed abstractions are:

- `BaseAlert` / `Alert` dismissible alerts with prefix/suffix containers and an optional toggle.
- `BaseBreadcrumb` / `Breadcrumb` accessible breadcrumb navigation with active-path detection.
- `BaseDropdown` / `Dropdown` dropdown menus with toggles, dividers, and active-link wiring.
- `BaseNavBar` / `NavBar` navigation bars with brand, menu, and collapsible toggle.
- `BaseToggle` / `Toggle` button or link toggles with full data-attribute coverage (Bootstrap, Flowbite, Tailwind UI).

#### Custom breadcrumb

```php
use UIAwesome\Html\Core\Component\Base\BaseBreadcrumb;
use UIAwesome\Html\Core\Component\Item;

final class Breadcrumb extends BaseBreadcrumb {}

echo Breadcrumb::tag()
    ->items(
        Item::tag()->label('Home')->link('/'),
        Item::tag()->label('Library')->link('/library'),
        Item::tag()->label('Data')->active(true),
    )
    ->currentPath('/library')
    ->render();
```

#### Custom dropdown

```php
use UIAwesome\Html\Core\Component\Base\BaseDropdown;
use UIAwesome\Html\Core\Component\Item;

final class Dropdown extends BaseDropdown {}

echo Dropdown::tag()
    ->items(
        Item::tag()->label('Profile')->link('/profile'),
        Item::tag()->label('Settings')->link('/settings'),
        Item::tag()->divider(),
        Item::tag()->label('Sign out')->link('/logout'),
    )
    ->render();
```

#### Custom navbar with toggle

This example renders markup only. Connect the button to a menu target and provide the required client-side behavior.

```php
use UIAwesome\Html\Core\Component\Base\{BaseNavBar, BaseToggle};
use UIAwesome\Html\Core\Component\{Item, Menu};

final class NavBar extends BaseNavBar {}
final class Toggle extends BaseToggle {}

echo NavBar::tag()
    ->brandText('My App')
    ->brandLink('/')
    ->brandToggle(Toggle::tag()->content('Menu'))
    ->menu(
        Menu::tag()->items(
            Item::tag()->label('Home')->link('/'),
            Item::tag()->label('About')->link('/about'),
        ),
    )
    ->render();
```

#### Nested defaults and toggle labels

`NavBar::menuDefaultDefinitions()` configures the menu passed to `menu()`, and `Menu::dropdownDefaultDefinitions()`
configures each nested dropdown, so a theme can supply a shared dropdown toggle and list classes.

A value the child sets itself wins over the default. A dropdown keeps its own `toggle`, `toggleLabel`, `linkTag`,
`listItemTag`, `linkActiveClass`, `linkDisabledClass`, and `linkAriaCurrent`. A menu keeps the same link and list-item
values plus its own `listDropdownItemClass` and `dropdownDefaultDefinitions`, which then replace the navbar definitions
as a whole. The `hasOwn*()` methods, such as `hasOwnToggle()` and `hasOwnLinkTag()`, report these choices; the remaining
defaults still apply.

`toggleLabel()` replaces only the content of the toggle that applies, whether the default or the dropdown's own, and
keeps its markup, classes, `toggleContent()` decoration, and icons. A non-empty label requires a `BaseToggle`; rendering
throws `InvalidArgumentException` when the toggle is raw markup or missing.

```php
use UIAwesome\Html\Core\Component\{Dropdown, Item, Menu, NavBar, Toggle};

echo NavBar::tag()
    ->menuDefaultDefinitions(
        [
            'dropdownDefaultDefinitions' => [
                [
                    'listClass' => 'dropdown-menu',
                    'toggle' => Toggle::tag()->class('dropdown-toggle')->content('Menu'),
                ],
            ],
        ],
    )
    ->menu(
        Menu::tag()->items(
            Dropdown::tag()
                ->id('account')
                ->items(Item::tag()->label('Profile')->link('/profile'))
                ->toggleLabel('Account'),
            Dropdown::tag()
                ->id('help')
                ->items(Item::tag()->label('Docs')->link('/docs'))
                ->toggle(Toggle::tag()->class('help-toggle')->content('Help')),
        ),
    )
    ->render();
```

The first dropdown uses the default toggle with the label `Account`. The second keeps its own `Help` toggle. Both
receive the `dropdown-menu` class.

#### Menu with wrapped labels

Each item label can be wrapped in its own element (for styling or truncation) via `labelTag`/`labelClass`. Without
`labelTag`, the label renders as plain text.

```php
use UIAwesome\Html\Core\Component\{Item, Menu};
use UIAwesome\Html\Interop\Inline;

echo Menu::tag()
    ->type('nav')
    ->linkClass('nav-link')
    ->linkActiveClass('is-active')
    ->items(
        Item::tag()
            ->label('Request')
            ->link('/request')
            ->active()
            ->labelTag(Inline::SPAN)
            ->labelClass('nav-link-label'),
        Item::tag()
            ->label('Logs')
            ->link('/logs')
            ->labelTag(Inline::SPAN)
            ->labelClass('nav-link-label'),
    )
    ->render();
```

#### Application-scoped styling

Framework styling is supplied by a `ThemeInterface` implementation resolved through `Config` and applied with
`BaseTag::config()`. The theme reads the `ComponentContext` to pick the recipe, so variants (`danger`, `info`,
`warning`, ...) travel with the context instead of being hard-coded on the component.

```php
use UIAwesome\Html\Core\Component\Alert;
use UIAwesome\Html\Core\Config\{Call, ComponentContext, Config, Cookbook, Recipe};
use UIAwesome\Html\Core\Theme\ThemeInterface;

final class AppTheme implements ThemeInterface
{
    public function getName(): string
    {
        return 'app';
    }

    public function getRecipes(ComponentContext $context): iterable
    {
        if ($context->component !== 'alert' || $context->variant === null) {
            return;
        }

        yield new Recipe(
            'app.alert',
            new Cookbook(new Call('class', "alert alert-{$context->variant}")),
        );
    }
}

$config = new Config(new AppTheme());

echo Alert::tag()
    ->config($config, new ComponentContext('alert', variant: 'danger'))
    ->content('Watch out!')
    ->render();
```

`config()` applies recipes immediately. Call it before fluent setters that must remain local overrides.

For per-instance defaults that do not belong to a theme, pass them to the factory:

```php
use UIAwesome\Html\Core\Component\Alert;

echo Alert::tag(['class' => 'alert alert-danger'])->content('Watch out!')->render();
```

#### Component context names

The component names, structural variants, and states this package defines are string-backed enums under
`UIAwesome\Html\Core\Component\Values`, so callers and themes reference a symbol that static analysis can check instead
of repeating string literals.

| Enum              | Cases                                                                                   |
| ----------------- | --------------------------------------------------------------------------------------- |
| `ComponentName`   | `ALERT`, `BREADCRUMB`, `DROPDOWN`, `ITEM`, `MENU`, `NAVBAR`, `TOGGLE`                   |
| `ToggleVariant`   | `MENU` (`menu`), `MENU_DROPDOWN` (`menu-dropdown`), `SELECTOR_THEME` (`selector-theme`) |
| `NavBarVariant`   | `ALIGN_RIGHT` (`align-right`)                                                           |
| `DropdownVariant` | `LANGUAGE` (`language`)                                                                 |
| `ComponentState`  | `DISMISSIBLE` (`dismissible`)                                                           |

Pass the enum cases to `ComponentContext` using the `$config` from the previous example:

```php
use UIAwesome\Html\Core\Component\Toggle;
use UIAwesome\Html\Core\Component\Values\{ComponentName, ToggleVariant};
use UIAwesome\Html\Core\Config\ComponentContext;

$context = new ComponentContext(ComponentName::TOGGLE, variant: ToggleVariant::MENU);

echo Toggle::tag()
    ->config($config, $context)
    ->content('Menu')
    ->render();
```

The `ui-awesome/html-core` dependency for 0.5 also accepts the enum cases directly in `ComponentContext`. The context
exposes their backing strings, so compare it against `->value` in a theme. Alert color variants, sizes, and schemes
remain strings defined by each theme.

> [!NOTE]
>
> The `Bootstrap5` and `Flowbite` cookbooks were removed in `0.3.0`. Flowbite is discontinued, and the Bootstrap 5
> presets are being republished as standalone theme packages. See the [Upgrade Guide](UPGRADE.md) for the migration.

## Documentation

Practical guides for upgrading the package and running its development checks.

- ⬆️ [Upgrade Guide](UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html-core-component/blob/main/docs/testing.md)

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖
  [`ui-awesome-html-core-component` skill](https://github.com/ui-awesome/html-core-component/blob/main/docs/agents.md):
  alert, breadcrumb, dropdown, navbar, toggle, item and menu components, active-path and disabled-link behavior, label
  encoding, toggles and application-scoped theme configuration through `Config` and `ComponentContext`.

Use the source PHPDoc, [repository guides](#documentation),
[skill source](skills/ui-awesome-html-core-component/SKILL.md), and [changelog](CHANGELOG.md) from the installed
revision for package-specific behavior. This package is framework-independent; no Yii application skill is required.

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.3-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.3/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/html-core-component.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/html-core-component)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/html-core-component.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/html-core-component)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/html-core-component/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core-component/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/html-core-component/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F776381948%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/776381948?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/html-core-component/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/html-core-component)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core-component/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/html-core-component/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
