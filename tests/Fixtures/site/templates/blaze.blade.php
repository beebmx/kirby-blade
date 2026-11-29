@php($unsafe = '"><script>alert(1)</script>')
<x-blaze.button class="primary" type="submit">{{ $page->title()->html() }}</x-blaze.button>
<x-blaze.button :title="$unsafe">Unsafe</x-blaze.button>
<x-blaze.card>
    <x-slot:header>Card header</x-slot:header>
    Card body
</x-blaze.card>
<x-blaze.group color="red">
    <x-blaze.item>Aware item</x-blaze.item>
</x-blaze.group>
<x-blaze.icon name="star" />
<x-blaze.icon name="star" />
<x-blaze.badge label="Folded" />
<x-blaze.link to="about" class="link">About</x-blaze.link>
<x-title class="plain">Plain Blade</x-title>
