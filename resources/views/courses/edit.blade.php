<x-layouts.app title="Edit Course">

    <div class="w-full max-w-3xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:justify-between
                    sm:items-center gap-3 mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Edit Course
            </h1>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-200 text-gray-700 px-4 py-2
                      rounded-md hover:bg-gray-300 text-center">
                Back to Courses
            </a>

        </div>

        <div class="bg-white border border-gray-200
                    rounded-lg shadow-sm p-4 sm:p-6">

            <form action="{{ route('courses.update', $course) }}" method="POST">

                @csrf
                @method('PUT')

                <x-courses.form
                    :course="$course"
                    button-text="Update Course" />

            </form>

        </div>

    </div>

</x-layouts.app>