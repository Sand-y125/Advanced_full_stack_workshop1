<x-layouts.app title="Course Details">

    <div class="w-full max-w-3xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:justify-between
                    sm:items-center gap-4 mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Course Details
            </h1>

            <div class="flex flex-col sm:flex-row gap-2">

                <a href="{{ route('courses.edit', $course) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md
                          hover:bg-blue-700 text-center">
                    Edit
                </a>

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md
                          hover:bg-gray-300 text-center">
                    Back
                </a>

            </div>

        </div>

        <div class="bg-white border border-gray-200 rounded-lg
                    shadow-sm p-4 sm:p-6">

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Course Name
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $course->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Duration
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $course->duration }} weeks
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Fee
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ number_format((float) $course->fee, 2) }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Difficulty
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $course->difficulty }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Status
                    </dt>

                    <dd class="mt-2">

                        <span class="inline-block px-3 py-1
                                     rounded-full text-xs font-medium
                            {{ $course->is_active
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-200 text-gray-600' }}">

                            {{ $course->is_active ? 'Active' : 'Inactive' }}

                        </span>

                    </dd>
                </div>

                <div class="md:col-span-2 border-t border-gray-200 pt-4">

                    <dt class="text-sm font-medium text-gray-500">
                        Description
                    </dt>

                    <dd class="mt-2 text-gray-800 leading-relaxed break-words">
                        {{ $course->description }}
                    </dd>

                </div>

            </dl>

        </div>

    </div>

</x-layouts.app>