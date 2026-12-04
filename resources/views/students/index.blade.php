<x-layouts.app title="Students">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Students</h1>

        <a href="{{ route('students.create') }}"
           class="btn btn-primary">
            Add Student
        </a>
    </div>

    <!-- Student Search -->
    <div class="mb-3">
        <label for="student-search" class="form-label">
            Search Students
        </label>

        <input type="search"
               id="student-search"
               class="form-control"
               placeholder="Search by student name...">
    </div>

    <!-- Student Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
            </tbody>
        </table>
    </div>

    <!-- Dynamic Pagination -->
    <div id="student-pagination"
         class="d-flex justify-content-center align-items-center gap-3 mt-3">

        <button type="button"
                id="student-previous"
                class="btn btn-outline-primary"
                disabled>
            Previous
        </button>

        <span id="student-page">Page 1 of 1</span>

        <button type="button"
                id="student-next"
                class="btn btn-outline-primary"
                disabled>
            Next
        </button>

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
                        <td colspan="7" class="text-center">
                            No students found.
                        </td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${student.id}</td>

                    <td>${escapeHtml(student.name)}</td>

                    <td>${escapeHtml(student.email)}</td>

                    <td>${escapeHtml(student.phone)}</td>

                    <td>${escapeHtml(student.address)}</td>

                    <td>
                        ${escapeHtml(student.date_of_birth?.split('T')[0])}
                    </td>

                    <td>
                        <a href="/students/${student.id}"
                           class="btn btn-sm btn-info">
                            View
                        </a>

                        <a href="/students/${student.id}/edit"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="/students/${student.id}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden"
                                   name="_token"
                                   value="${csrfToken}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                    class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>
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
                        <td colspan="7" class="text-center text-danger">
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