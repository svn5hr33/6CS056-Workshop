<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
<div class="form-group">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
       <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
<script>

    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    // Variables
    let searchTimeout;
    let courseController = null;


    // Search courses function
    async function searchCourses(search) {

        // Abort previous request
        if (courseController) {
            courseController.abort();
        }

        // Create a new AbortController
        courseController = new AbortController();

        // Build URL
        const params = new URLSearchParams({
            search: search
        });

        const url = `{{ route('courses.search') }}?${params}`;

        try {

            // Send Fetch request
            const response = await fetch(url, {
                signal: courseController.signal
            });

            // Check response
            if (!response.ok) {
                throw new Error('Failed to search courses');
            }

            // Convert response to JSON
            const courses = await response.json();

            // Clear previous results
            courseResults.innerHTML = '';

            // Display no results message
            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;
                return;
            }

            // Display matching courses
            courses.forEach(course => {
                courseResults.innerHTML += buildTableRow(course);
            });

        } catch (error) {

            // Handle cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            // Handle other errors
            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">
                        Something went wrong. Please try again.
                    </td>
                </tr>
            `;
        }
    }


    // Debouncing
    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);

    });


    // Build course table row
    function buildTableRow(course) {

        const csrfToken = document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration} weeks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>

                <td>
                    <a href="/courses/${course.id}">View</a>

                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                    >
                        <input
                            type="hidden"
                            name="_token"
                            value="${csrfToken}"
                        >

                        <input
                            type="hidden"
                            name="_method"
                            value="DELETE"
                        >

                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

</script>

</x-layouts.app>
