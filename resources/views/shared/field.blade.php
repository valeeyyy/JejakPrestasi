@php
    $type ??= 'text';
    $options ??= [];
    $hint ??= null;
    $required ??= false;
    $current = old($name, $value ?? null);
@endphp

<div class="{{ $class ?? '' }}">
    @if ($type === 'checkbox')
        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" name="{{ $name }}" value="1" @checked($current) class="h-4 w-4 rounded border-gray-300 accent-orange-600">
            {{ $label }}
        </label>
    @else
        <label class="mb-1 block text-sm font-medium text-gray-700" for="{{ $name }}">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>
        @if ($type === 'select')
            <select id="{{ $name }}" name="{{ $name }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none" @required($required)>
                <option value="">Pilih {{ strtolower($label) }}</option>
                @foreach ($options as $key => $text)
                    <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
                @endforeach
            </select>
        @elseif ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="4" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none" @required($required)>{{ $current }}</textarea>
        @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $current }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none" @required($required)>
        @endif
    @endif
    @if ($hint)<p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>@endif
    @error($name)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
