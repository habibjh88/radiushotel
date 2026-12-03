# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

RadiusHotel is a classic (PHP template) WordPress theme for a simple hotel-booking demo landing site. It was cloned from a newspaper theme; the newspaper, projects and services features and the extra style variants have been removed (2026-12-03), so do not add them back. Theme PHP is OOP with PSR-4 autoloading (`RadiusHotel\` → `inc/`). Front-end styles are compiled from Sass by Laravel Mix. Sidebar widgets, the page layout meta box and other features come from the companion plugin `radiushotel-core`, required through TGM in `inc/Modules/TgmConfig.php`. Demo import uses One Click Demo Import (OCDI); the integration lives in radiushotel-core (`app/ImportExport/`).

## Commands

Dependencies are installed with **bun** (`bun.lock`). There are no automated tests.

```bash
bun install                 # postinstall runs scripts/patch-yargs.js and scripts/patch-webpackbar.js
npm run dev                 # mix: unminified CSS (assets/css/*.css, assets/css-rtl/style.css)
npm run watch               # mix watch
npm run production          # minified *.min.css and regenerates languages/radiushotel.pot
npm run zip                 # full build + copies release files into build/radiushotel/ + zips build/radiushotel.<Version>.zip
npm run lint:css | lint:js  # wp-scripts linters
composer dump-autoload      # after adding a new class under inc/ (vendor/ is committed)
```

Build toolchain pins (do not "upgrade" casually):
- `webpack` is pinned to `5.88.2` in both `devDependencies` and `overrides`. laravel-mix 6 requires `webpack/lib/SizeFormatHelpers`, which newer webpack 5.x removed. If more than one webpack copy is installed, the build fails with `reading 'tap'` errors. After changing these pins, delete `node_modules` and reinstall.
- `webpackbar` is overridden to `^7.0.0`. The `scripts/patch-*.js` postinstall hooks fix yargs and webpackbar so they work on Node 22+ and newer webpack.
- `webpack.mix.js` runs `postCss` on `assets/css/style.css` to produce the RTL build. That file is created by the `sass` step in the same run, so on a clean checkout the first build can fail with "Can't resolve assets/css/style.css". Run the build again.

Only CSS is compiled. The files in `assets/js/` are hand-written and are loaded as they are.

## Architecture

**Bootstrap:** `functions.php` loads `vendor/autoload.php`, then `RadiusHotel\Init::instance()`. `Init::register()` is the single list of every service class that gets started. A new class must be added there. Almost every class uses `Traits\SingletonTraits` (`::instance()`) and registers its hooks in its constructor.

**Customizer → options → layout resolution.** Most theme behaviour comes from this flow:
1. `inc/Api/Customizer.php` holds the list of section class names (`$customizeClasses`). For each one it creates `Api\Customizer\Sections\<Name>`, calls `register()` (sections and controls go through `Framework\Customize\Customize`) and `get_controls()` (an array of controls keyed by id, each with a `default`). The defaults are collected into `Customizer::$default_value`. A new section class must be added to that list. `ZControllerExample.php` shows every available control type. The custom control types are in `inc/Framework/Customize/Controls/`.
2. `Options\Opt::set_options()` runs on `init` at priority 99999. It fills `Opt::$options[$id]` with `get_theme_mod($id, $default)`. **A `$_GET[$id]` query param overrides any option.** Demo URLs rely on this (see `readme.txt`, e.g. `?style=`, `?layout=`).
3. `Options\Layouts` runs on `template_redirect`. It resolves per-request values into static properties: `Opt::$layout`, `$header_style`, `$banner_style`, `$has_banner`, and so on. The order is: per-post meta `radiushotel_layout_meta_data`, then the customizer layout option for that page type, then the general option. `overwrite_options_value()` then forces changes, for example a full-width layout when the sidebar has no widgets, or the `?layout=` query param.

Templates and helpers read the resolved `Opt::$...` statics and `Opt::$options[...]`. Calling `get_theme_mod()` directly would skip the meta and query-string overrides.

**Other pieces:**
- `inc/template-tags.php`: global helpers wrapped in `function_exists` (autoloaded through composer `files`). It includes `radiushotel_get_css()` / `radiushotel_get_js()`. `radiushotel_get_css()` loads `.css` when `WP_DEBUG` is on and `.min.css` otherwise, and loads from `assets/css-rtl/` when RTL. Any CSS change therefore needs both a dev build and a production build.
- `inc/Helpers/Fns.php`: static utilities (column classes, sidebars, meta lists, sanitizing, color math). `Helpers\Constants::get_version()` is used for asset versions.
- `inc/Custom/`: `Hooks.php` (template actions and filters), `Extras.php`, `DynamicStyles.php` (inline CSS built from customizer colors and typography), menu and post meta.
- `inc/Modules/`: breadcrumb, pagination, related posts, thumbnails, SVG icons, TGM.
- `template-parts/{header,footer,blog-details}/` have one style each: `Options\Layouts` fixes the header, top bar, menu drawer, footer and single post styles to `1`. `template-parts/blog/` keeps the `default`, grid and list blog styles (`radiushotel_blog_style`); the grid/list files all render `card.php`.

## Companion plugin: radiushotel-core

Path: `../../plugins/radiushotel-core` (its own git repo; it may be on a different branch from the theme). Main file `radiushotel-core.php`, PSR-4 `RadiusHotelCore\` → `app/`, text domain `radiushotel-core`. Constants: `RADIUSHOTEL_CORE` (version), `RADIUSHOTEL_CORE_BASE_DIR`, `RADIUSHOTEL_CORE_BASE_URL`.

How it hooks into the theme:
- `RadiusHotelCore\Init` does most of its setup on the theme's `radiushotel_theme_init` action, which fires in the theme's `functions.php` after `RadiusHotel\Init::instance()`. So with a different theme active, the widgets, REST API, settings and Elementor addons never load. The demo importer is the exception: it runs on `plugins_loaded`.
- What it provides: sidebar widgets (About, Contact, Post), the page layout meta box, the Scheme Switch Elementor widget (`app/Elementor/Addons`, loaded only when Elementor is active), REST and settings APIs, and demo import. It registers no custom post types.
- `Controllers\PostMetaController` defines the `radiushotel_layout_meta_data` post meta that the theme's `Options\Layouts` reads. It is registered only when the `raw-addons` plugin is active (`function_exists('RawAddons')`).
- The plugin calls theme code directly: `RadiusHotel\Helpers\Fns`, `RadiusHotel\Options\Opt`, `RadiusHotel\Modules\Svg`, and the theme global `radiushotel_option()` (defined in `inc/template-tags.php`). Renaming or removing any of these breaks the plugin. When the plugin starts using a new theme symbol, guard the call (`class_exists` / `function_exists`).

## Conventions

- Text domain is `radiushotel`. Hooks and filters are prefixed `radiushotel_` (e.g. each section's `get_controls()` is wrapped in `apply_filters('radiushotel_<section>_controls', ...)`).
- PHP style follows `ruleset.xml`: PSR-2 with tabs. Classes use PascalCase, methods camelCase, global functions snake_case.
- The theme version lives in the `style.css` header. `npm run zip` reads it from there for the zip filename.
