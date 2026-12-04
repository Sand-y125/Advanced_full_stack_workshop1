<x-layouts.app title="Courses">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>
    </div>

    <div class="mb-3">
        <label for="course-search" class="form-label">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
        >
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>

                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>

                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3" id="course-pagination">
        {{ $courses->links() }}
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
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${course.duration} weeks</td>
                <td>${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>
                    <span class="badge ${course.is_active ? 'bg-success' : 'bg-secondary'}">
                        ${course.is_active ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td>
                    <a href="/courses/${course.id}"
                       class="btn btn-sm btn-info">View</a>

                    <a href="/courses/${course.id}/edit"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this course?')">

                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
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
                    <td colspan="7" class="text-center">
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
                <td colspan="7" class="text-center text-danger">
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