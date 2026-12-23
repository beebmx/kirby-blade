# Versions up to 6.2.9

Newest first; apply them oldest first, then go on with [SKILL.md](../SKILL.md). If the target is 7.x, install it directly instead of stopping at each version.

## Requirements

| Version       | PHP    | `illuminate/view` | Kirby   |
|:--------------|:-------|:------------------|:--------|
| 6.2.9         | 8.4+   | 12, 13            | 4, 5    |
| 6.1.0 – 6.2.8 | 8.2+   | 10, 11, 12        | 4, 5    |
| 5.1.0 – 6.0.1 | 8.2+   | 10, 11            | 4       |
| 5.0.0         | 8.1+   | 10                | 4       |
| 4.x           | 8.0.2+ | 9                 | 3       |
| 3.x           | 7.3+   | 8                 | 3       |

Going from 4.x to 5.x or later also means updating Kirby 3, which has its own guide. Agree on it with the user first.

## 6.2.9

Only the requirements changed: PHP 8.4, and `illuminate/view` 12 or 13. Note that it's a patch version.

## 6.2.0

Adds class components, and the `view:clear` and `make:component` commands. It has two problems, both fixed in 7.0.0, so there's nothing to do if the target is 7.x:

- `{{ null }}` throws a `TypeError`. Use `{{ $value ?? '' }}`.
- Any `<x-...>` tag needs a PSR-4 entry for `app` in the project's `composer.json`:

```json
"autoload": { "psr-4": { "App\\": "app/" } }
```

## 6.0.0

The namespace of the classes changed from `Beebmx\` to `Beebmx\KirbyBlade\`:

```bash
grep -rnE 'Beebmx.(Template|Snippet|Facades|Foundation|View)' --include='*.php' site app
```

```php
// Before
use Beebmx\Facades\Blade;
use Beebmx\Foundation\Vite;
use Beebmx\Template;

// After
use Beebmx\KirbyBlade\Facades\Blade;
use Beebmx\KirbyBlade\Foundation\Vite;
use Beebmx\KirbyBlade\Template;
```

`Beebmx\KirbyBlade\Blade` and the names of the options didn't change.

## 5.2.0

If statements are now called with the arguments you write. Before, one without arguments received `null`. Look at the `beebmx.kirby-blade.ifs` option, and give a default value to the parameters of those used without arguments:

```php
// Before: @logged called it with null
'logged' => fn ($role) => kirby()->user() !== null,

// After
'logged' => fn ($role = null) => kirby()->user() !== null,
```

The plugin also adds `@auth` and `@guest`. If the project registers its own, they still win.

## 5.0.0

Requires PHP 8.1, `illuminate/view` 10 and Kirby 4.

## 4.0.0

Requires PHP 8.0.2 and `illuminate/view` 9. The plugin uses `beebmx/blade` instead of `jenssegers/blade`: if the project's code uses `Jenssegers\Blade` directly, change it, or require that package in the project.
