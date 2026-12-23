# Vite

The plugin reads the files written by [laravel-vite-plugin](https://github.com/laravel/vite-plugin): `build/manifest.json` and, while the dev server runs, `hot`. Both are looked up in Kirby's `index` root, so the `publicDirectory` of `laravel-vite-plugin` must be that directory.

```js
import { defineConfig } from 'vite'
import laravel, { refreshPaths } from 'laravel-vite-plugin'
import { bunny } from 'laravel-vite-plugin/fonts'

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: [...refreshPaths, 'site/templates/**', 'site/snippets/**'],
      fonts: [bunny('Inter', { weights: [400, 600] })],
    }),
  ],
})
```

```blade
<head>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
```

- The entry points of `@vite` must be the same strings as in `input`. The second argument is the build directory, `build` by default.
- `@fonts` renders the fonts of the `fonts` option, and nothing if there are none. Render only some of them by alias: `@fonts('inter')` or `@fonts(['inter', 'mono'])`. Each font has a CSS variable, like `--font-inter`.
- With React, add `@viteReactRefresh` before `@vite`.
- In PHP templates, use `<?= vite(['resources/js/app.js']) ?>`.

Every directive creates its own `Beebmx\KirbyBlade\Foundation\Vite`, so to set a CSP nonce, tag attributes or prefetching, use one instance directly:

```blade
@php($vite = new Beebmx\KirbyBlade\Foundation\Vite)
@php($vite->useCspNonce($nonce))
{{ $vite(['resources/js/app.js']) }}
```

## Errors

- `Vite manifest not found`: run the build (`npm run build`) or the dev server, and check that `build` is in the `index` root.
- Assets point to a dev server that isn't running: delete the `hot` file.
