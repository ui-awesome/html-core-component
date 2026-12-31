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
    <strong>Accessible, immutable HTML components for PHP: alert, breadcrumb, dropdown, menu, navbar and toggle</strong><br>
    <em>Valid HTML5 with the ARIA states already in place, and a theme that styles every part for any CSS framework.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-core-component/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-core-component/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

### Installation

```bash
composer require ui-awesome/html-core-component:^0.6
```

The package requires PHP `8.4` or later.

### Usage

A furniture shop needs its navigation bar, a breadcrumb and a message for a declined card. The markup must be correct
and accessible, and the look belongs to the stylesheet of the shop, so a theme gives each part its class.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{Alert, Breadcrumb, Dropdown, Item, Menu, NavBar};
use uiawesome\html\core\component\part\{AlertPart, AlertVariant, DropdownPart, MenuPart, NavBarPart};
use uiawesome\html\flow\Hr;
use uiawesome\theme\Theme;

$theme = Theme::compose()
    ->with(AlertPart::ROOT, 'notice')
    ->with(AlertVariant::DANGER, 'notice-danger')
    ->with(DropdownPart::LIST, 'submenu')
    ->with(MenuPart::LINK_ACTIVE, 'current')
    ->with(NavBarPart::BRAND, 'logo')
    ->with(NavBarPart::ROOT, 'site-bar');

echo NavBar::tag()
    ->id('site')
    ->theme($theme)
    ->brand('Oak & Pine', '/')
    ->toggle('Menu')
    ->menu(
        Menu::tag()
            ->currentPath('/orders')
            ->items(
                new Item('Catalog', '/catalog'),
                new Item('Orders', '/orders'),
                Dropdown::tag()
                    ->id('account')
                    ->content('Account')
                    ->items(
                        new Item('Profile', '/profile'),
                        new Item('Invoices', '/invoices', disabled: true),
                        Hr::tag(),
                        new Item('Help', '/help'),
                    ),
            ),
    ), "\n";

echo Breadcrumb::tag()
    ->theme($theme)
    ->separator('/')
    ->items(new Item('Orders', '/orders'), new Item('Order 1042')), "\n";

echo Alert::tag()
    ->id('payment')
    ->theme($theme, AlertVariant::DANGER)
    ->content('Your card was declined.')
    ->dismissible('Close');
```

```html
<nav class="site-bar" id="site">
<a class="logo" href="/">Oak &amp; Pine</a>
<button type="button" aria-controls="site-menu" aria-expanded="false">Menu</button>
<div id="site-menu">
<ul>
<li>
<a href="/catalog">Catalog</a>
</li>
<li>
<a class="current" href="/orders" aria-current="page">Orders</a>
</li>
<li id="account">
<button type="button" aria-controls="account-menu" aria-expanded="false">Account</button>
<ul class="submenu" id="account-menu">
<li>
<a href="/profile">Profile</a>
</li>
<li>
<a role="link" aria-disabled="true">Invoices</a>
</li>
<li>
<hr>
</li>
<li>
<a href="/help">Help</a>
</li>
</ul>
</li>
</ul>
</div>
</nav>
<nav aria-label="breadcrumb">
<ol>
<li>
<a href="/orders">Orders</a>
</li>
<li aria-current="page">
<span aria-hidden="true">/</span>
Order 1042
</li>
</ol>
</nav>
<div class="notice notice-danger" id="payment" role="alert">
Your card was declined.
<button type="button" aria-controls="payment">Close</button>
</div>
```

The theme of the navbar reaches the menu and the dropdown inside it. The components add what assistive technology needs:
the state of every button and the element that it controls, the current page, links that are really disabled, and
separators that are not read aloud. No theme can remove it.

### Components

| Component    | Renders                                                                           |
| ------------ | --------------------------------------------------------------------------------- |
| `Alert`      | A message that is announced when it appears, with an optional icon and button.    |
| `Breadcrumb` | The path to the current page.                                                     |
| `Dropdown`   | A button that shows and hides a list of links.                                    |
| `Menu`       | A list of links with nested lists, dividers and dropdowns, alone or in a `<nav>`. |
| `NavBar`     | The brand, the menu and the button that shows it on small screens.                |
| `Toggle`     | A button that is on or off, or that shows and hides another element.              |

Every component is immutable: each setter returns a new instance. `Item` is the data of one entry, and any other element
can be an entry too, such as the `Hr` above or a form with a button. The
[components guide](https://github.com/ui-awesome/html-core-component/blob/main/docs/components.md) has the setters, the
parts and the script that the buttons need when no framework provides it.

### Themes

Each component has an enum with its parts, and a [`ui-awesome/theme`](https://github.com/ui-awesome/theme) answers with
the classes or attributes of each one. Packages named `theme-<framework>`, such as `ui-awesome/theme-bootstrap`, have
the answers of a CSS framework. Parts without an answer stay plain.

What you set on a component wins over the theme. `part()` reaches the inner elements:

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{Item, Menu};
use uiawesome\html\core\component\part\MenuPart;
use uiawesome\theme\Theme;

$theme = Theme::compose()->with(MenuPart::LINK, 'link')->with(MenuPart::ROOT, 'links');

echo Menu::tag()
    ->theme($theme)
    ->class('footer')
    ->part(MenuPart::LINK, ['class' => 'small', 'data-turbo' => 'false'])
    ->items(new Item('Terms', '/terms'));
```

```html
<ul class="links footer">
<li>
<a class="link small" href="/terms" data-turbo="false">Terms</a>
</li>
</ul>
```

### Text and markup

A string is text and is encoded: labels, icons, separators, the brand and `content()`. An element renders its own
markup, such as `Svg` of [`ui-awesome/html-svg`](https://github.com/ui-awesome/html-svg) for an icon. `Markup` holds
trusted markup:

```php
use uiawesome\html\core\component\Toggle;
use uiawesome\html\core\Markup;

echo Toggle::tag()->content('Dark mode')->icon(new Markup('<svg viewBox="0 0 8 8"><path d="M4 0v8"/></svg>'))->render();
```

```html
<button type="button" aria-pressed="false"><span aria-hidden="true"><svg viewBox="0 0 8 8"><path d="M4 0v8"/></svg></span>Dark mode</button>
```

Purify the markup of users first, for example with
[`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier).

A link or a button that contains another one, or that has nothing to announce, throws `LogicException`. Name a button
that shows only an icon with `aria-label`.

## Documentation

Practical guides for using the components, upgrading the package and running its development checks.

- 📚 [Components guide](https://github.com/ui-awesome/html-core-component/blob/main/docs/components.md)
- ⬆️ [Upgrade Guide](UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html-core-component/blob/main/docs/testing.md)

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖
  [`ui-awesome-html-core-component` skill](https://github.com/ui-awesome/html-core-component/blob/main/docs/agents.md):
  building navigation, breadcrumbs, alerts and toggles, theming their parts, and the script that the buttons need.

Use the source PHPDoc, [repository guides](#documentation),
[skill source](skills/ui-awesome-html-core-component/SKILL.md), and [changelog](CHANGELOG.md) from the installed
revision for package-specific behavior. This package is framework-independent; no Yii application skill is required.

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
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
