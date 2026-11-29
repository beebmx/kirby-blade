@php($level = 3)
<x-blaze.heading :level="$level">Safe heading</x-blaze.heading>
<x-blaze.badge :label="$page->title()->value()" />
<x-blaze.panel>Unsafe slot</x-blaze.panel>
<x-blaze.panel />
