---
name: kirby-blade-upgrade
description: "How to update a Kirby CMS project to a new version of the beebmx/kirby-blade plugin. Use when upgrading beebmx/kirby-blade, after a composer update that changed its version, or when Blade templates, snippets, components or directives fail after an update (Cannot redeclare function app(), undefined dump() or go(), removed @twitter directive)."
---

# Upgrade Kirby Blade

Update the project's code only. **Never edit the installed plugin** (usually `site/plugins/kirby-blade`) or `vendor`.

## 1. Find both versions

- **Installed:** `composer show beebmx/kirby-blade`
- **Previous:** the last version the project's code was working with. Look in the Git history:

```bash
git log --oneline -- composer.lock AGENTS.md CLAUDE.md
git show <commit>:composer.lock | grep -A1 '"name": "beebmx/kirby-blade"'
git log -p -- AGENTS.md CLAUDE.md | grep -i 'kirby-blade'
```

If the plugin isn't updated yet, the installed version is the previous one. If you can't find the previous version, ask the user.

## 2. Apply the steps in between

The versions below are listed newest first. Apply only those after the previous version, up to the installed one, **oldest first**. Versions that aren't listed need no changes. For a previous version older than 6.2.9, start with [references/older-versions.md](references/older-versions.md).

If the plugin still has to be updated, check the requirements first, set the constraint in `composer.json` (`"beebmx/kirby-blade": "^7.0"`) and run `composer update beebmx/kirby-blade --with-dependencies`.

In the searches, ignore `site/plugins/kirby-blade`. Plugins written for the project (in `site/plugins`) do need the changes; for third-party ones, tell the user.

## 3. Check the result

1. Clear the compiled views with `kirby view:clear` (or `vendor/bin/kirby`, or `php kirby`). Without the Kirby CLI, delete the content of `site/cache/views`, or of the directory in the `beebmx.kirby-blade.views` option.
2. Run the project's tests, if it has any.
3. Open a page of every template, and look for errors and for directives printed as text.
4. Tell the user what you changed, and what you couldn't check.

---

## 7.2.0

No requirement changes. Adds Blaze, which only affects components marked with `@blaze`.

### The plugin declares `app()` and `config()`

A project function with one of these names, in any case (`App()` too), ends with `Cannot redeclare function app()`.

```bash
grep -rniE 'function +(app|config) *\(' --include='*.php' site app index.php public
```

Ignore class methods. Rename the function and its calls:

```php
// Before
function app() { return MyApp::instance(); }

// After
function myApp() { return MyApp::instance(); }
```

Wrapping it in `function_exists()` also avoids the error, but only do it if the function behaves like Laravel's, since Blaze calls it.

### `view:clear` deletes directories too

Search for `kirby-blade.views` in `site/config`. If that directory has anything else in it, choose one only for the compiled views **before running `view:clear`**.

### Check

Views are compiled again with the `.blaze.php` extension. Run `view:clear` once to remove the old ones.

---

## 7.1.1

No requirement changes. Only affects projects that use Vite.

- `@vite` and `vite()` now also render preload tags (`<link rel="preload" as="style">`, `<link rel="modulepreload">`) and remove duplicated tags. Update tests that compare that HTML.
- In classes that extend `Beebmx\KirbyBlade\Foundation\Vite`, `asset()` is now public and returns the URL of a manifest entry. Override `assetPath()` instead:

```php
// Before
protected function asset(string $path): Asset

// After
protected function assetPath($path, $secure = null)
```

```bash
grep -rnE 'KirbyBlade.Foundation.Vite' --include='*.php' site app
```

---

## 7.1.0

No requirement changes.

### Kirby's `e()`, `dump()` and `go()` are disabled

The plugin defines `KIRBY_HELPER_E`, `KIRBY_HELPER_DUMP` and `KIRBY_HELPER_GO` as `false`. `e()` is now Laravel's, which escapes and **returns** a string, so Kirby's `e($condition, $value)` doesn't fail: it stops printing the value.

```bash
grep -rnE '(^|[^A-Za-z0-9_>:$@])(e|dump|go) *\(' --include='*.php' site app
```

```php
// Before
<a class="<?php e($item->isOpen(), 'active') ?>">
dump($page);
go('/login');

// After
<a class="<?= $item->isOpen() ? 'active' : '' ?>">
Kirby\Cms\Helpers::dump($page);
Kirby\Cms\Response::go('/login');
```

In Blade, use `@class(['active' => $item->isOpen()])`, `@dump($page)` and `@go('/login')`; these directives aren't affected.

To keep `dump()` or `go()` instead, define the constant as `true` in the public `index.php`, before `autoload.php`. Never do it for `e()`, which clashes with Laravel's.

```php
const KIRBY_HELPER_GO = true;
```

If `index.php` already defines the three as `false`, the project isn't affected. The definitions can stay.

---

## 7.0.0

### Requirements

- PHP 8.4 or higher, and `illuminate/view` 12 or 13 (the same as 6.2.9)
- Kirby 4, 5 or 6. Kirby 4 needs exactly PHP 8.4; Kirby 5 supports 8.4 and 8.5; Kirby 6, 8.4 to 8.6
- On PHP 8.6, use `illuminate/view` 13

Updating Kirby itself is a separate task, with its own guide. Don't do it unless the user asks.

### `@twitter` was removed

Search for `@twitter`. Replace it with a link:

```blade
{{-- Before --}}
@twitter('getkirby')

{{-- After --}}
<a href="https://x.com/getkirby">@getkirby</a>
```

### `bootstrap` is `true` by default

Blade now boots when the plugins are loaded. Remove `'beebmx.kirby-blade.bootstrap' => true` if you want, since it's the default. Set it to `false` only if the project needs the previous behavior.

### Snippets win over templates with the same name

Before, `snippet('card')` rendered `site/templates/card.blade.php` if it existed. Now it always renders `site/snippets/card.blade.php`. Find the names that are in both directories, and check that the snippet has the right content:

```bash
comm -12 <(cd site/templates && find . -name '*.blade.php' | sort) <(cd site/snippets && find . -name '*.blade.php' | sort)
```

### Blade snippets support slots

Before, a Blade snippet with slots printed only the content between `snippet()` and `endsnippet()`. Remove workarounds for this:

```blade
@snippet('card', ['title' => $page->title()], slots: true)
    <p>The default slot</p>
@endsnippet
```

Blade snippets now throw an exception if you pass data named `slot` or `slots`. Search the `snippet(` calls for `'slot'` and `'slots'`, and rename that data.

Blade snippets and templates registered by plugins are now rendered with Blade, not as plain PHP.

### Bound attributes of dynamic components are escaped

Only with `<x-dynamic-component>` and class components. Search for `x-dynamic-component`. If a bound attribute (`:title="$html"`) passes HTML on purpose, make it a constructor property of the class and print it with `{!! !!}`.

### Directives

- `@dump` printed twice, `@gist($url)` failed, and `@go` and `@vite` added default arguments after yours. Remove workarounds for these.
- New: `@attr`, `@endsnippet`, `@viteReactRefresh`, `@lang` and `@choice`. A custom directive with the same name still wins.

### Vite URLs

They no longer have a double slash (`https://example.com//build/...`). Search for `//build` in tests, Content Security Policies, and cache or CDN rules.

### Code that uses the plugin's classes

```bash
grep -rnE 'KirbyBlade.(Template|Snippet|Extensions)' --include='*.php' site app
```

| 6.x                                              | 7.x                                                   |
|:-------------------------------------------------|:------------------------------------------------------|
| `new Template($kirby, 'home', 'html', 'html')`   | `new Template('home', 'html', 'html')`                |
| `protected function setDirectives(): void`       | `protected static function setDirectives(Blade $blade): void` |
| `protected function setIfStatements(): void`     | `protected static function setIfStatements(Blade $blade): void` |
| `Template::setViewDirectory()`, `$views`         | Removed; the directory is created when Blade boots    |

Prefer the `directives` and `ifs` options over extending `Template`.

### Check

Errors in a view now show the real exception instead of `Return value must be of type string, Illuminate\View\View returned`, so errors that were hidden before may appear. Fix them in the view that the message names.
