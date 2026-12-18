@props(['name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => '', 'required' => false, 'hint' => null])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">
        {{ $label }} @if ($required)<span class="text-red-600">*</span>@endif
    </label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->merge(['class' => 'field min-h-28']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->merge(['class' => 'field']) }}>
    @endif
    @if ($hint)<p class="text-xs text-slate-500">{{ $hint }}</p>@endif
    @error($name)<p class="text-sm font-medium text-red-600">{{ $message }}</p>@enderror
</div>
