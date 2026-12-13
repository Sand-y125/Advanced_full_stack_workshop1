<x-layouts.app title="Students">

    <div class="flex flex-col sm:flex-row sm:justify-between
                sm:items-center gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Students
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                View and manage registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md
                  hover:bg-blue-700 text-center">
            Add Student
        </a>

    </div>

    <div class="bg-white border border-gray-200
                rounded-lg shadow-sm p-4 sm:p-6">

        <!-- Student Search -->
        <div class="mb-5">

            <label for="student-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input type="search"
                   id="student-search"
                   class="w-full sm:max-w-md bg-white border border-gray-300
                          rounded-md px-3 py-2 focus:outline-none
                          focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Search by student name...">

        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 border-b border-gray-200">

                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Address</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Date of Birth
                        </th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body"
                       class="divide-y divide-gray-200">
                </tbody>

            </table>

        </div>

        <!-- Dynamic Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap justify-center items-center gap-3 mt-6">

            <button type="button"
                    id="student-previous"
                    class="border border-blue-600 text-blue-600
                           px-4 py-2 rounded-md hover:bg-blue-50
                           cursor-pointer disabled:opacity-50
                           disabled:cursor-not-allowed
                           disabled:hover:bg-transparent"
                    disabled>
                Previous
            </button>

            <span id="student-page"
                  class="text-sm font-medium text-gray-600">
                Page 1 of 1
            </span>

            <button type="button"
                    id="student-next"
                    class="border border-blue-600 text-blue-600
                           px-4 py-2 rounded-md hover:bg-blue-50
                           cursor-pointer disabled:opacity-50
                           disabled:cursor-not-allowed
                           disabled:hover:bg-transparent"
                    disabled>
                Next
            </button>

        </div>

    </div>

    <script>

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageIndicator = document.querySelector('#student-page');

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Safely display student information
        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        // Render student records
        function renderStudents(students) {

            if (students.length === 0) {

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="text-center text-gray-500 px-4 py-8">
                            No students found.
                        </td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => `

                <tr class="hover:bg-gray-50">

                    <td class="px-4 py-3">
                        ${student.id}
                    </td>

                    <td class="px-4 py-3 font-medium">
                        ${escapeHtml(student.name)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(student.email)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHtml(student.phone)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(student.address)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHtml(student.date_of_birth?.split('T')[0])}
                    </td>

                    <td class="px-4 py-3">

                        <div class="flex items-center gap-2 whitespace-nowrap">

                            <a href="/students/${student.id}"
                               class="bg-gray-200 text-gray-700
                                      px-3 py-2 rounded-md hover:bg-gray-300">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="bg-blue-600 text-white
                                      px-3 py-2 rounded-md hover:bg-blue-700">
                                Edit
                            </a>

                            <form action="/students/${student.id}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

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

            `).join('');
        }

        // Update pagination buttons
        function updateStudentPagination() {

            pageIndicator.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Fetch student records from Laravel
        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            const search = studentSearch.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();

                if (controller.signal.aborted ||
                    controller !== studentController ||
                    search !== studentSearch.value) {
                    return;
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError' ||
                    controller.signal.aborted ||
                    controller !== studentController) {
                    return;
                }

                console.error(error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="text-center text-red-600 px-4 py-8">
                            Unable to load students.
                        </td>
                    </tr>
                `;

                previousButton.disabled = true;
                nextButton.disabled = true;
                pageIndicator.textContent = 'Unable to load page';
            }
        }

        // Previous page
        previousButton.addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Search with debouncing
        studentSearch.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            if (studentController) {
                studentController.abort();
            }

            previousButton.disabled = true;
            nextButton.disabled = true;

            studentSearchTimeout = setTimeout(function () {

                loadStudents(1);

            }, 300);
        });

        // Load student records when the page opens
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

    </script>

</x-layouts.app>