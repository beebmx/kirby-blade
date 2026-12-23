# Directives

All of Blade's own directives that only need the view engine work too (`@if`, `@foreach`, `@class`, `@props`, `@push`, `@once`, `@php`...).

## Text

| Directive                                | Result                                          |
|:-----------------------------------------|:------------------------------------------------|
| `@kirbytext($text)`, `@kt($text)`        | KirbyText and Markdown                          |
| `@kirbytextinline($text)`, `@kti($text)` | KirbyText and Markdown without the `<p>` wrapper |
| `@markdown($text)`                       | Markdown                                        |
| `@smartypants($text)`                    | SmartyPants typography                          |
| `@esc($string)`                          | Escaped string, `@esc($string, 'attr')` for other contexts |
| `@html($text)`, `@h($text)`              | Encoded HTML entities                           |

## Translations

| Directive                                            | Result                                            |
|:-----------------------------------------------------|:--------------------------------------------------|
| `@t($key, $fallback)`, `@translate(...)`, `@lang(...)` | Translation                                     |
| `@tc($key, $count)`, `@choice(...)`                  | Translation for a count                           |
| `@tt($key, $replace)`                                | Translation with placeholders, like `Hello {name}` |

```blade
@t('read-more', 'Read more')
@tc('apples', 3)
@tt('welcome', ['name' => 'Ana'])
```

## URLs, assets and HTML

| Directive                              | Result                                                        |
|:---------------------------------------|:--------------------------------------------------------------|
| `@url($path)`, `@u($path)`             | Absolute URL                                                  |
| `@asset($path)`                        | URL of a file of the site, like `assets/logo.svg`             |
| `@css($url, $options)`                 | `<link rel="stylesheet">`                                     |
| `@js($url, $options)`                  | `<script>`                                                    |
| `@image($path)`                        | `<img>`; `@image()` is the first image of the page            |
| `@svg($file)`                          | Content of an SVG file                                        |
| `@attr($attributes)`                   | HTML attributes                                               |
| `@video($url, $options, $attr)`        | YouTube or Vimeo video, or a video file                       |
| `@youtube(...)`, `@vimeo(...)`         | Video of that service                                         |
| `@gist($url, $file)`                   | GitHub gist, or one of its files                              |
| `@vite`, `@viteReactRefresh`, `@fonts` | See [vite.md](vite.md)                                        |

```blade
<a @attr(['href' => $item->url(), 'aria-current' => $item->isOpen() ? 'page' : null])>
    {{ $item->title() }}
</a>
```

## Pages, snippets and others

| Directive                                        | Result                                             |
|:-------------------------------------------------|:---------------------------------------------------|
| `@page($id)`                                     | **Id** of a page; `@page()` is the current one     |
| `@pages($ids)`                                   | Ids of several pages                               |
| `@snippet($name, $data)`                         | Snippet                                            |
| `@snippet($name, $data, slots: true)` ... `@endsnippet` | Snippet with slots                          |
| `@csrf()`                                        | Kirby's CSRF token, only the value                 |
| `@dump($variable)`                               | Dump of a variable                                 |
| `@go($url, $code)`                               | Redirect, `302` by default                         |

`@page` and `@pages` print ids. To work with a page, use `$page`, `page('about')` or `$site->find('about')`.

## Conditions

`@auth` ... `@endauth` and `@guest` ... `@endguest` check for a logged in Kirby user. An if statement registered as `plan` also adds `@elseplan`, `@unlessplan` and `@endplan`.

## Precedence

The directives and if statements of the options are registered last, so they replace the ones of the plugin with the same name.
