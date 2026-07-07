@props(['type' => 'button', 'class' => 'btn', 'text' => null])

<button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>
    {{ $text ?? $slot }}
</button>
