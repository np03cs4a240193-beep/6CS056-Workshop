
@props(['name', 'label', 'value' => ''])

<div class="mb-4">
    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        {{ $attributes }}
        class="block w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
