---
name: kirby-blade
description: "How to use Laravel Blade in a Kirby CMS project with the beebmx/kirby-blade plugin. Use when creating or editing .blade.php templates, layouts, snippets or <x-...> components in site/templates or site/snippets, using Blade directives (@snippet, @kt, @css, @vite, @fonts, @blaze...), adding custom directives or if statements, setting beebmx.kirby-blade options, or running kirby make:component and view:clear."
---

# Kirby Blade

`beebmx/kirby-blade` renders Kirby templates and snippets with Laravel Blade. Everything in the [Blade documentation](https://laravel.com/docs/13.x/blade) that only needs the view engine works. The rest of Laravel (routes, sessions, validation, auth guards) isn't there.

This skill describes version 7.3. Check the installed one with `composer show beebmx/kirby-blade`. Never edit the installed plugin (usually `site/plugins/kirby-blade`).

## Where files go

| File                                              | Used as                                          |
|:--------------------------------------------------|:-------------------------------------------------|
| `site/templates/article.blade.php`                | Template of the pages with the `article` template |
| `site/templates/layouts/default.blade.php`        | `@extends('layouts.default')`                    |
| `site/templates/partials/nav.blade.php`           | `@include('partials.nav')`                       |
| `site/templates/components/alert.blade.php`       | `<x-alert />`                                    |
| `site/templates/components/forms/input.blade.php` | `<x-forms.input />`                              |
| `site/snippets/card.blade.php`                    | `@snippet('card')` or `snippet('card')`          |
| `app/View/Components/Profile.php`                 | Class of `<x-profile />`                         |

- If `home.php` and `home.blade.php` both exist, the Blade file is rendered. The same applies to snippets.
- Controllers and page models work as usual: the data of `site/controllers/article.php` is available in `article.blade.php`.
- Content representations are PHP only: use `article.json.php`, not `article.json.blade.php`.

## Templates and layouts

```blade
{{-- site/templates/layouts/default.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <title>{{ $page->title() }} | {{ $site->title() }}</title>
    @css('assets/css/app.css')
    @stack('head')
</head>
<body>
    @snippet('header')
    @yield('content')
</body>
</html>
```

```blade
{{-- site/templates/article.blade.php --}}
@extends('layouts.default')

@section('content')
    <h1>{{ $page->title() }}</h1>
    @kt($page->text())

    @foreach ($page->children()->listed() as $child)
        <a href="{{ $child->url() }}">{{ $child->title() }}</a>
    @endforeach
@endsection
```

### Escaping

`{{ }}` escapes, so pass it the plain field, and print HTML with a directive or `{!! !!}`:

```blade
{{ $page->title() }}              {{-- right --}}
{{ $page->title()->html() }}      {{-- wrong: escaped twice, "&amp;amp;" --}}

@kt($page->text())                {{-- right --}}
{!! $page->text()->kt() !!}       {{-- right --}}
{{ $page->text()->kt() }}         {{-- wrong: prints the tags as text --}}
```

Only use `{!! !!}` with HTML you trust.

## Components

Anonymous components only need a view:

```blade
{{-- site/templates/components/button.blade.php --}}
@props(['type' => 'button'])

<button {{ $attributes->merge(['type' => $type, 'class' => 'btn']) }}>
    {{ $slot }}
</button>

{{-- usage --}}
<x-button type="submit" class="primary">Send</x-button>
```

Named slots use `<x-slot:title>...</x-slot:title>`, and `<x-dynamic-component :component="$name" />` picks the component at runtime.

**Components don't receive `$page`, `$site` or `$kirby`.** Pass what they need, or call Kirby's helpers:

```blade
<x-hero :page="$page" />     {{-- with @props(['page']) in hero.blade.php --}}

{{ page()->title() }}        {{-- inside a component --}}
```

Class components need a PSR-4 entry in the project's `composer.json` that points to the `app` directory (run `composer dump-autoload` after adding it):

```json
"autoload": { "psr-4": { "App\\": "app/" } }
```

To load components from another directory, register it in a plugin or in `config.php`:

```php
use Beebmx\KirbyBlade\Facades\Blade;

'hooks' => [
    'system.loadPlugins:after' => function () {
        Blade::anonymousComponentPath(kirby()->root('site') . '/ui', 'ui'); // <x-ui::card />
    },
],
```

To optimize components with `@blaze`, read [references/blaze.md](references/blaze.md).

## Snippets

Blade and PHP snippets can be mixed, and rendered from both kinds of templates:

```blade
@snippet('header', ['title' => 'Welcome'])
@snippet('blocks/image', ['block' => $block])
@snippet(['articles/' . $page->intendedTemplate(), 'articles/default'])

@snippet('card', ['title' => $page->title()], slots: true)
    <p>The default slot</p>
@endsnippet
```

- Snippets receive `$kirby`, `$site`, `$page` and the data you pass, not the other variables of the template. `@include('card')` also finds `site/snippets/card.blade.php`, and does share the variables of the template.
- Inside a snippet, print slots with `{!! $slot !!}` and `{!! $slots->footer !!}`: they are HTML strings. (In components, `{{ $slot }}` is right.)
- Named slots of snippets use Kirby's `slot('footer')` and `endslot()` helpers. Blade's `@slot` is for components.
- Don't pass data named `slot` or `slots`: Kirby throws an exception.

## Directives and conditions

The most used: `@kt`, `@kti`, `@t`, `@url`, `@css`, `@js`, `@svg`, `@image`, `@attr`, `@snippet`, `@vite`, `@fonts`. The full list, with arguments and differences from Laravel, is in [references/directives.md](references/directives.md). For Vite, read [references/vite.md](references/vite.md).

`@auth` and `@guest` check for a logged in Kirby user. They don't support guards or roles: `@auth('admin')` ignores the argument.

Add your own in `site/config/config.php`:

```php
return [
    // Receives the arguments as one string of PHP code, and returns PHP code
    'beebmx.kirby-blade.directives' => [
        'upper' => fn (string $expression) => "<?php echo strtoupper($expression) ?>",
    ],
    // Receives the real values, and returns a boolean
    'beebmx.kirby-blade.ifs' => [
        'role' => fn (string $role) => kirby()->user()?->role()->id() === $role,
    ],
];
```

```blade
@upper($page->title())

@role('editor')
    ...
@elserole('admin')
    ...
@else
    ...
@endrole
```

A directive runs when the view is compiled, not on each request, so put runtime logic inside the PHP code it returns. Clear the compiled views after changing one.

## Options

| Option                          | Default                       | Description                                             |
|:--------------------------------|:------------------------------|:--------------------------------------------------------|
| `beebmx.kirby-blade.bootstrap`  | `true`                        | Boot Blade when the plugins are loaded; if `false`, on demand |
| `beebmx.kirby-blade.views`      | `views` in Kirby's cache root | Directory of the compiled views                         |
| `beebmx.kirby-blade.directives` | `[]`                          | Custom directives                                       |
| `beebmx.kirby-blade.ifs`        | `[]`                          | Custom if statements                                    |
| `beebmx.kirby-blade.blaze`      | `true`                        | Compile the components marked with `@blaze`             |
| `beebmx.kirby-blade.app_path`   | `'app'`                       | Directory of the class components, from the project's base |

`views` is a file system path, used as it is, so build it from a Kirby root. Use a directory only for this: `view:clear` deletes everything in it.

```php
'beebmx.kirby-blade.views' => fn () => kirby()->root('site') . '/storage/views',
```

## Commands

They need the [Kirby CLI](https://github.com/getkirby/cli). Run them the way the project does: `kirby`, `vendor/bin/kirby`, or `php kirby` if the project has a `kirby` file.

```bash
kirby view:clear                       # Delete the compiled views
kirby make:component Forms/Input       # Class and view: <x-forms.input />
kirby make:component notice --view     # Only the view: <x-notice />
kirby make:component Banner --force    # Overwrite an existing component
```

`--path=some/dir` writes the view to `site/templates/some/dir` instead of `site/templates/components`.

## Common mistakes

- **`@` in inline CSS and JSON-LD.** `@page { }` and `"@context"` are compiled as directives. Escape them with a second `@`: `@@page { }`, `"@@context": "https://schema.org"`.
- **`@csrf` prints only the token**, not Laravel's hidden input: `<input type="hidden" name="csrf" value="@csrf()">`.
- **`@error` fails**, since there is no `$errors` variable. Pass the errors from the controller and use `@if`.
- **`dump()` and `go()` are undefined, and `e()` is Laravel's.** `e($condition, 'active')` prints nothing useful; use `{{ $condition ? 'active' : '' }}` or `@class(['active' => $condition])`. Use `@dump($value)` and `@go('/login')` in Blade, and `Kirby\Cms\Helpers::dump()` and `Kirby\Cms\Response::go()` in PHP.
- **`Cannot redeclare function app()`** (or `config()`): the project declares a function that the plugin declares too. Rename the project's one.
- **Old output after changing a custom directive, or adding or removing `@blaze`:** run `view:clear`.
- **`Unable to locate a class or view for component [...]`:** the view isn't in `site/templates/components`, or the class isn't autoloaded.

## Check the result

Clear the compiled views, open the pages that use the changed files, and look for Blade code printed as text or an `Illuminate\View\ViewException`, which names the view that failed.
