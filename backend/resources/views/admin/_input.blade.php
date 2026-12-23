@php
    [$label, $kind] = $field;
    $value = old($name, $value);
    $value = is_array($value) ? implode(', ', $value) : $value;
@endphp
<div class="{{ in_array($kind, ['textarea', 'editor', 'image', 'bool']) ? 'sm:col-span-2' : '' }}">
    @if ($kind === 'bool')
        <label class="flex items-center gap-3"><input type="checkbox" name="{{ $name }}" value="1" class="w-5 h-5" @checked($value)> {{ $label }}</label>
    @else
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
        @if ($kind === 'textarea' || $kind === 'editor')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $kind === 'editor' ? 16 : 4 }}" dir="auto" class="form-input">{{ $value }}</textarea>
        @elseif ($kind === 'select')
            <select id="{{ $name }}" name="{{ $name }}" class="form-input">
                @foreach (value($field[3]) as $key => $text)<option value="{{ $key }}" class="bg-slate-900" @selected((string) $value === (string) $key)>{{ $text }}</option>@endforeach
            </select>
        @elseif ($kind === 'image')
            @if ($value)<img src="{{ asset('uploads/'.$value) }}" alt="" class="h-28 rounded-xl mb-3">@endif
            <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
        @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $kind === 'tags' ? 'text' : $kind }}" value="{{ $value }}" @if ($kind === 'number') step="any" min="0" @endif dir="{{ in_array($kind, ['url', 'email', 'number']) || in_array($name, ['icon', 'phone']) ? 'ltr' : 'auto' }}" class="form-input">
        @endif
    @endif
    @error($name)<p class="form-error">{{ $message }}</p>@enderror
</div>
