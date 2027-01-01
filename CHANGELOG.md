# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.7.1 Under development

## 0.7.0 January 1, 2027

- refactor!: move `Control` and `ItemParts` from the `internal` namespace to the root namespace of the package.

## 0.6.0 December 30, 2026

- feat!: rebuild the components on `ui-awesome/theme` parts with accessible markup, PHP `8.4` and the namespace `uiawesome\html\core\component`.

## 0.5.0 December 11, 2026

- chore: remove obsolete scaffold tooling and align package maintenance checks with PHP Forge conventions.
- fix(menu): preserve generic renderable items in menus, breadcrumbs, and dropdowns.
- fix(item): render nested children inside their parent while preserving each child's configuration.
- fix(components): close streaming tags without replaying complete rendering and preserve toggle opening defaults.
- docs: align `README.md` base imports, navbar menu and toggle composition, and divider usage with the current API.
- fix: integrate current core and SVG development dependencies while preserving component output and sensitive text.
- chore(deps): update HTML-related dependencies to their latest development versions.
- feat(menu)!: keep explicit nested menu and dropdown values over parent defaults and add `toggleLabel()`.
- feat: add string-backed enums for component context names.
- fix(menu)!: reject empty `listType()` and `listItemTag()` values; pass `false` to omit the wrapper.
- docs(skills): add package-specific AI guidance, native discovery links and reproducible usage prompts.
- chore: update `CHANGELOG.md`, `README.md`, and upgrade guide for version `0.5.0`.

## 0.4.1 September 14, 2026

- refactor: remove prettier and stylelint templates now provided by `php-forge/baseline`.
- feat(menu): let each `Item` configure link/list tags and wrap non-anchor links without targets.

## 0.4.0 July 31, 2026

- docs: simplify upgrade guidance and correct configuration examples.
- chore!: update dependencies in `composer.json`.

## 0.3.0 July 30, 2026

- feat!: Adopt the `ui-awesome/html-core` theming system, move the cookbooks to theme packages, and clean up the rendered markup.

## 0.2.1 May 25, 2026

- feat: Add label wrapper API to `Item` (`labelTag`, `labelClass`, `labelAttributes`, `labelSetAttribute`, `labelRemoveAttribute`) to wrap the menu-item label in a configurable element; defaults to plain text for backward compatibility.

## 0.2.0 May 24, 2026

- refactor!: PHP 8.3 baseline, components and cookbooks migrated to `DefaultsProviderInterface`/`ThemeProviderInterface`, full PHPDoc across `src/`.
- docs: Standardize PHPDoc across and add missing documentation.

## 0.1.0 March 31, 2024

- feat: initial development release.
