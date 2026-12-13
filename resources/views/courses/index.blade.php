<x-layouts.app title="Courses">

    <div class="flex flex-col sm:flex-row sm:justify-between
                sm:items-center gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Courses
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                View and manage available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md
                  hover:bg-blue-700 text-center">
            Add Course
        </a>

    </div>

    <div class="bg-white border border-gray-200
                rounded-lg shadow-sm p-4 sm:p-6">

        <div class="mb-5">

            <label for="course-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                class="w-full sm:max-w-md bg-white border border-gray-300
                       rounded-md px-3 py-2 focus:outline-none
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Search by course name..."
            >

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results"
                       class="divide-y divide-gray-200">

                    @forelse ($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">
                                {{ $course->id }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ number_format((float) $course->fee, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3">

                                <span class="inline-block px-3 py-1
                                             rounded-full text-xs font-medium
                                    {{ $course->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-200 text-gray-600' }}">

                                    {{ $course->is_active ? 'Active' : 'Inactive' }}

                                </span>

                            </td>

                            <td class="px-4 py-3">

                                <div class="flex items-center gap-2 whitespace-nowrap">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="bg-gray-200 text-gray-700
                                              px-3 py-2 rounded-md hover:bg-gray-300">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="bg-blue-600 text-white
                                              px-3 py-2 rounded-md hover:bg-blue-700">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)" />

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-gray-500 px-4 py-8">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-5" id="course-pagination">
            {{ $courses->links('pagination::tailwind') }}
        </div>

    </div>

    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const coursePagination = document.querySelector('#course-pagination');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const originalRows = courseResults.innerHTML;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildTableRow(course) {
            return `
                <tr class="hover:bg-gray-50">

                    <td class="px-4 py-3">
                        ${course.id}
                    </td>

                    <td class="px-4 py-3 font-medium">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${course.duration} weeks
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${Number(course.fee).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-4 py-3">

                        <span class="inline-block px-3 py-1
                                     rounded-full text-xs font-medium
                            ${course.is_active
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-200 text-gray-600'}">

                            ${course.is_active ? 'Active' : 'Inactive'}

                        </span>

                    </td>

                    <td class="px-4 py-3">

                        <div class="flex items-center gap-2 whitespace-nowrap">

                            <a href="/courses/${course.id}"
                               class="bg-gray-200 text-gray-700
                                      px-3 py-2 rounded-md hover:bg-gray-300">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="bg-blue-600 text-white
                                      px-3 py-2 rounded-md hover:bg-blue-700">
                                Edit
                            </a>

                            <form action="/courses/${course.id}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this course?')">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                        class="bg-red-600 text-white text-sm
                                               px-3 py-2 rounded-md
                                               hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;
        }

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            if (search.trim() === '') {
                courseResults.innerHTML = originalRows;
                coursePagination.style.display = '';
                return;
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {

                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses');
                }

                const courses = await response.json();

                if (search !== searchInput.value) {
                    return;
                }

                coursePagination.style.display = 'none';

                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7"
                                class="text-center text-gray-500 px-4 py-8">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses
                    .map(buildTableRow)
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                if (search !== searchInput.value) {
                    return;
                }

                console.error(error);

                coursePagination.style.display = 'none';

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="text-center text-red-600 px-4 py-8">
                            Unable to load courses.
                        </td>
                    </tr>
                `;
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value);
            }, 300);

        });

    </script>

</x-layouts.app>