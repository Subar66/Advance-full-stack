@props(['name', 'label', 'options' => [], 'value' => ''])

<div class="form-group mb-4">
    <label for="{{ $name }}" class="mb-1 block">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'w-full max-w-[400px] rounded-sm border border-gray-400 bg-white p-1.5 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600']) }}>
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="error mt-1 text-sm text-[#c5221f]">{{ $message }}</p>
    @enderror
</div>
