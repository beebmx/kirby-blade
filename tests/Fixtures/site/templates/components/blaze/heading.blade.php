@blaze(fold: true, safe: ['level'])

@props(['level' => 1])

<div class="heading" data-level="{{ $level }}">{{ $slot }}</div>
