@props(['label' => null, 'name', 'options' => [], 'value' => null, 'required' => false])

<div class="form-group">
    @if($label)
        <label for="{{ $name }}">{{ $label }}@if($required) <span aria-hidden="true">*</span>@endif</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}" @if($required) required @endif {{ $attributes }}>
        @foreach($options as $key => $label)
            <option value="{{ $key }}" @if(old($name, $value) == $key) selected @endif>{{ $label }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="error-message">{{ $message }}</div>
    @enderror
</div>
