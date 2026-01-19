@props(['url' => '#'])

<a href="{{ $url }}">
    <button type="button" style="cursor: pointer; padding: 2px 6px;">
        {{ $slot }}
    </button>
</a>