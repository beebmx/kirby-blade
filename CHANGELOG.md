# Changelog

All notable changes to `Kirby Blade` will be documented in this file.

## 7.3.1 - 2026-12-23

- Fixed the Kirby 4 jobs of the GitHub workflow, which failed because Composer blocks `phpmailer/phpmailer` `6.10.0`, the version Kirby 4 requires, for its security advisories. The workflow now ignores the advisories of that package, only in those jobs. The code of the package doesn't change.

## 7.3.0 - 2026-12-23

- Added skills for AI coding agents in the `.ai/skills` directory: `kirby-blade`, about using the package in a project, and `kirby-blade-upgrade`, about updating a project to a new version.
- Documented the `beebmx.kirby-blade.app_path` option in the README.
- Fixed the example of the `beebmx.kirby-blade.views` option in the README, which used an absolute path from the root of the disk.
- Fixed the PHP versions required by `5.1` – `5.4` (`8.2+`) and `6.2.9` (`8.4+`) in the README, and the requirements of `6.x` in the upgrade guide.
- Fixed the upgrade guide to `7.x`, which said that Blade snippets didn't return a string in `6.x`.

## 7.2.0 - 2026-11-29

- Added [Blaze](https://github.com/livewire/blaze) support for the anonymous components marked with `@blaze`, which are compiled into PHP functions instead of going through Blade's rendering pipeline. The `memo` and `fold` strategies are supported as parameters of the directive (`@blaze(memo: true)`, `@blaze(fold: true)`), and so are the `safe` and `unsafe` parameters, which choose the props, slots and attributes that may fold when dynamic (`@blaze(fold: true, safe: ['level'])`) or abort folding (`@blaze(fold: true, unsafe: ['slot'])`). Components without `@blaze` are still rendered by Blade.
- Added `livewire/blaze` `^1.0` as a dependency.
- Added the `beebmx.kirby-blade.blaze` option, enabled by default. When it's disabled, `@blaze`, `@unblaze` and `@endunblaze` compile to nothing, so the components marked with `@blaze` render the same HTML with Blade.
- Added the `Beebmx\KirbyBlade\Blaze` classes, which extend Blaze's service provider, `BladeService`, `BlazeRuntime` and `Debugger` to work with Kirby Blade's container. Blaze's directory optimization (`Blaze::optimize()`) and its debugger are not supported.
- Added the `app()` and `config()` helpers, declared only when they don't exist, since Blaze uses them. `app()` returns Kirby Blade's container and `config()` its configuration.
- Views compiled with Blaze are stored with the `blaze.php` extension, apart from the ones compiled without it, so turning Blaze on or off doesn't require clearing the compiled views.
- The `config` and `events` bindings of the container are now shared instances, like in Laravel, instead of a new instance on every resolution.
- The resolved Laravel facades are cleared when the container is set up, so Blaze keeps working after the shared container is flushed, like with `Schedule::destroy()` of `beebmx/kirby-scheduler`.
- The `view:clear` command now also removes the directories inside the compiled views directory, like the one Blaze uses for folded components.
- Added a Blaze section to the README and documented the `app()` and `config()` helpers in the Conflicts section.

## 7.1.1 - 2026-11-29

- Added the `@fonts` directive, for the fonts of the `fonts` option of `laravel-vite-plugin` (`bunny()`, `google()`, `fontsource()` and local fonts). It renders the `<link rel="preload" as="font">` tags and the `<style>` with the `@font-face` rules and CSS variables of every family, or only of the given aliases (`@fonts('inter')` or `@fonts(['inter', 'mono'])`). It reads `fonts-manifest.json` from the build directory, or `fonts-manifest.dev.json` next to the `hot` file while the Vite dev server runs, and renders nothing when there is no font manifest. An alias that isn't in the manifest throws a `ViteException` with the available aliases.
- Upgraded the `Vite` class to the one of Laravel 13, adapted to Kirby: the URLs are still Kirby asset URLs, and `@vite`, `@viteReactRefresh` and the `vite()` helper are used the same way.
- `@vite` now renders the preload tags of the chunks before the stylesheets and scripts (`<link rel="preload" as="style">` and `<link rel="modulepreload">`), follows the imports of the chunks recursively and removes duplicated tags. The CSS of the imported chunks is rendered before the tags of the entry point.
- Added the methods of the Laravel `Vite` class: `useHotFile()`, `useBuildDirectory()`, `useManifestFilename()`, `useFontsManifestFilename()`, `createAssetPathsUsing()`, `usePreloadTagAttributes()`, `prefetch()`, `useWaterfallPrefetching()`, `useAggressivePrefetching()`, `withEntryPoints()`, `asset()`, `content()`, `manifestHash()`, `devServerUrl()`, `isRunningHot()` and `fonts()`. The class is `Htmlable` and `Macroable`. The directives create a new `Vite` instance on every call, so these settings only apply when the class is used directly.
- `@viteReactRefresh` now adds the CSP nonce to its script.
- The Vite errors throw `Beebmx\KirbyBlade\Foundation\ViteException`, which extends `Exception`, so existing `catch (Exception $e)` blocks keep working.
- The protected `asset(string $path): Asset` method of the `Vite` class was replaced by Laravel's public `asset($asset, $buildDirectory = null)`, which returns the URL of an entry of the manifest. Classes that extend `Vite` and override it should override `assetPath()` instead.
- The `$buildDirectory` of the `vite()` helper defaults to `null`, which still means `build`.
- Added a Vite section to the README with an example of `vite.config.js` with fonts.

## 7.1.0 - 2026-11-27

- Defined the `KIRBY_HELPER_E`, `KIRBY_HELPER_DUMP` and `KIRBY_HELPER_GO` constants as `false` in `helpers.php` when they aren't already defined, so Kirby's `e()`, `dump()` and `go()` helpers don't clash with Laravel's.
- Fixed running `vendor/bin/pest` directly crashing with `Cannot redeclare function e()` in sites that use Kirby Blade.
- Moved the Conflicts section to the end of the README and documented the helper constants.
- Added the 7.1.0 upgrade notes.

## 7.0.0 - 2026-11-26

- Added support for Kirby 6, keeping support for Kirby 4 and 5.
- Requires PHP `^8.4` and `illuminate/view` `^12.0|^13.0`.
- Enabled the `bootstrap` option by default, and Blade is booted once per request.
- Fixed XSS in the bound attributes of dynamic components.
- Added slots support for Blade snippets and the `@endsnippet` directive.
- Added the `@attr`, `@lang`, `@choice` and `@viteReactRefresh` directives.
- Fixed the `@gist`, `@dump`, `@go` and `@vite` directives.
- The directives call Kirby classes instead of global helpers.
- Fixed `{{ }}` with `null`, backed enums and invalid UTF-8.
- Anonymous components work without an `App` namespace.
- Blade snippets and templates registered by plugins render with Blade.
- The real exceptions are shown instead of the View `TypeError`.
- Fixed the double slash in Vite asset URLs.
- Added `--force` to `make:component`, which stops when the class fails.
- Removed the `@twitter` directive.
- Upgraded to Pest 5 and Kirby CLI 2.
- Added tests, the GitHub workflow and the UPGRADING guide.
