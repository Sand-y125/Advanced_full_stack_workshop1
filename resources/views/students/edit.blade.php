<x-layouts.app title="Edit Student">

    <div class="w-full max-w-3xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:justify-between
                    sm:items-center gap-3 mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Edit Student
            </h1>

            <a href="{{ route('students.index') }}"
               class="bg-gray-200 text-gray-700 px-4 py-2
                      rounded-md hover:bg-gray-300 text-center">
                Back to Students
            </a>

        </div>

        <div class="bg-white border border-gray-200
                    rounded-lg shadow-sm p-4 sm:p-6">

            <form action="{{ route('students.update', $student) }}" method="POST">

                @csrf
                @method('PUT')

                <x-students.form
                    :student="$student"
                    button-text="Update Student" />

            </form>

        </div>

    </div>

</x-layouts.app>