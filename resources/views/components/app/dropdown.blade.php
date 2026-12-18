@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">
        {{ $label }} @if ($required)<span class="text-red-600">*</span>@endif
    </label>
    <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->merge(['class' => 'field']) }}>
        <option value="">Pilih {{ strtolower($label) }}</option>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)<p class="text-sm font-medium text-red-600">{{ $message }}</p>@enderror
</div>
