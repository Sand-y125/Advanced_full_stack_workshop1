@props(['name', 'label', 'value' => ''])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>

    <textarea id="{{ $name }}"
              name="{{ $name }}"
              {{ $attributes->class([
                  'w-full bg-white border rounded-md px-3 py-2',
                  'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
                  'border-gray-300' => !$errors->has($name),
                  'border-red-500' => $errors->has($name)
              ]) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <div class="text-red-600 text-sm mt-1">
            {{ $message }}
        </div>
    @enderror

</div>