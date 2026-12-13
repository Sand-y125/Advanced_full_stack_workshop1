@props(['student', 'buttonText' => 'Save'])

<x-form-input name="name" label="Name"
              :value="$student->name" required />

<x-form-input name="email" label="Email" type="email"
              :value="$student->email" required />

<x-form-input name="phone" label="Phone"
              :value="$student->phone" required />

<x-form-textarea name="address" label="Address" rows="3"
                 :value="$student->address" required />

<x-form-input name="date_of_birth" label="Date of Birth" type="date"
              :value="$student->date_of_birth?->format('Y-m-d')" required />

<div class="flex flex-col sm:flex-row gap-3 mt-6">

    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2
                   rounded-md hover:bg-blue-700 cursor-pointer">
        {{ $buttonText }}
    </button>

    <a href="{{ route('students.index') }}"
       class="bg-gray-200 text-gray-700 px-4 py-2
              rounded-md hover:bg-gray-300 text-center">
        Cancel
    </a>

</div>