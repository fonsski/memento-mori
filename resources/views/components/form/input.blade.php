@props(['label' => null, 'name', 'type' => 'text', 'value' => null, 'required' => false])

<div class="form-group">
    @if($label)
        <label for="{{ $name }}">{{ $label }}@if($required) <span aria-hidden="true">*</span>@endif</label>
    @endif
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if($required) required @endif {{ $attributes }}>
    @error($name)
        <div class="error-message">{{ $message }}</div>
    @enderror
</div>
