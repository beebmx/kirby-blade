@blaze

@props(['to'])

<a href="@url($to)" {{ $attributes }}>{{ $slot }}</a>
