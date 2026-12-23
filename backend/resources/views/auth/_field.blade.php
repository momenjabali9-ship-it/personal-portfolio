@php($type ??= 'text')
<div class="mb-4">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required class="form-input @error($name) invalid @enderror"
        @if ($type !== 'password') value="{{ old($name, $value ?? '') }}" @endif autocomplete="{{ $autocomplete ?? 'on' }}">
    @error($name)<p class="form-error">{{ $message }}</p>@enderror
</div>
