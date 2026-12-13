@props(['course', 'buttonText' => 'Save'])

<x-form-input name="name" label="Course Name"
              :value="$course->name" required />

<x-form-textarea name="description" label="Description"
                 rows="4" :value="$course->description" required />

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <x-form-input name="duration" label="Duration (weeks)"
                  type="number" min="1" max="104"
                  :value="$course->duration" required />

    <x-form-input name="fee" label="Fee" type="number"
                  step="0.01" min="0"
                  :value="$course->fee" required />

</div>

<div class="mb-4">

    <label for="difficulty"
           class="block text-sm font-medium text-gray-700 mb-2">
        Difficulty
    </label>

    <select name="difficulty" id="difficulty"
            class="w-full bg-white border rounded-md px-3 py-2
                   focus:outline-none focus:ring-2 focus:ring-blue-500
                   focus:border-blue-500
                   @error('difficulty') border-red-500
                   @else border-gray-300 @enderror"
            required>

        <option value="">Select difficulty</option>

        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach

    </select>

    @error('difficulty')
        <div class="text-red-600 text-sm mt-1">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="flex items-center gap-2 mb-4">

    <input type="hidden" name="is_active" value="0">

    <input type="checkbox" name="is_active"
           id="is_active" value="1"
           class="w-4 h-4 accent-blue-600 cursor-pointer"
           @checked(old('is_active', $course->is_active))>

    <label for="is_active"
           class="text-sm font-medium text-gray-700">
        Active
    </label>

</div>

<div class="flex flex-col sm:flex-row gap-3 mt-6">

    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2
                   rounded-md hover:bg-blue-700 cursor-pointer">
        {{ $buttonText }}
    </button>

    <a href="{{ route('courses.index') }}"
       class="bg-gray-200 text-gray-700 px-4 py-2
              rounded-md hover:bg-gray-300 text-center">
        Cancel
    </a>

</div>