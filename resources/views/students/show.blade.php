<x-layouts.app title="Student Details">

    <div class="w-full max-w-3xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:justify-between
                    sm:items-center gap-4 mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <div class="flex flex-col sm:flex-row gap-2">

                <a href="{{ route('students.edit', $student) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md
                          hover:bg-blue-700 text-center">
                    Edit
                </a>

                <a href="{{ route('students.index') }}"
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
                        Name
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800 break-words">
                        {{ $student->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Email
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800 break-words">
                        {{ $student->email }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Phone
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $student->phone }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Date of Birth
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $student->date_of_birth->format('d M Y') }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">
                        Age
                    </dt>

                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $student->age ?? 'Not available' }}
                    </dd>
                </div>

                <div class="md:col-span-2 border-t border-gray-200 pt-4">

                    <dt class="text-sm font-medium text-gray-500">
                        Address
                    </dt>

                    <dd class="mt-2 text-gray-800 leading-relaxed break-words">
                        {{ $student->address }}
                    </dd>

                </div>

            </dl>

        </div>

    </div>

</x-layouts.app>