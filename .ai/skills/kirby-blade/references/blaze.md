# Blaze

[Blaze](https://github.com/livewire/blaze) compiles anonymous components into PHP functions, which skips most of Blade's overhead. It only changes the components that have `@blaze` at the top:

```blade
@blaze

@props(['type' => 'button'])

<button {{ $attributes->merge(['type' => $type]) }}>{{ $slot }}</button>
```

It's worth it in small components rendered many times (buttons, icons, list items). The HTML is the same.

## Parameters

| Parameter | Default | Description                                                     |
|:----------|:--------|:----------------------------------------------------------------|
| `memo`    | `false` | Render once for the same props; only for components without slots |
| `fold`    | `false` | Render to static HTML when the template is compiled             |
| `safe`    | `[]`    | Props that may fold even when dynamic                           |
| `unsafe`  | `[]`    | Props that stop folding when dynamic                            |

```blade
@blaze(memo: true)
@blaze(fold: true, safe: ['level'])
@blaze(fold: true, unsafe: ['slot'])
```

`safe` and `unsafe` also accept slot names, `attributes` and `*`.

**Don't use `fold` in a component that reads runtime data** (`page()`, `site()`, `kirby()`, the user, the language, the date): its HTML is fixed at compile time, so it gets stale. Plain `@blaze` is safe for these.

## Limitations

A component with `@blaze`:

- Can't be a class component, and has no `$component` variable
- Shares `@aware` values only with parents that have `@blaze` too
- Can only be rendered with its `<x-...>` tag, not with `view()`
- Doesn't run view composers or creators

`Blaze::optimize()` and Blaze's debugger aren't supported.

## After adding or removing `@blaze`

Run `kirby view:clear`. Until the templates that use the component are compiled again, it renders nothing (added) or fails (removed).

To turn Blaze off, set `'beebmx.kirby-blade.blaze' => false`. The components are then rendered by Blade, with no need to clear anything.
