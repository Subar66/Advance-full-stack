@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="form-group mb-4">
    <label for="{{ $name }}" class="mb-1 block">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}"
           {{ $attributes->merge(['class' => 'w-full max-w-[400px] rounded-sm border border-gray-400 bg-white p-1.5 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600']) }}>
    @error($name)
        <p class="error mt-1 text-sm text-[#c5221f]">{{ $message }}</p>
    @enderror
</div>
