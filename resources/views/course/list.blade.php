<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-pink-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-pink-600 px-4 py-2 text-sm font-medium text-white hover:bg-pink-700">Create Course</a>
    </div>

    <div class="rounded-lg border border-pink-200 bg-white shadow-sm">
        <div class="border-b border-pink-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-pink-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500/30 md:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-pink-100 text-xs uppercase tracking-wide text-pink-900/70">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-pink-100">
                    @forelse($courses as $course)
                        <tr class="hover:bg-pink-50">
                            <td class="px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="rounded-md px-3 py-1.5 text-sm font-medium text-pink-600 hover:bg-pink-50">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-pink-100">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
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
                    <td colspan="7" class="px-4 py-6 text-center text-red-600">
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
            <tr class="hover:bg-pink-50">
                <td class="px-4 py-3 text-gray-500">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3">${course.difficulty}</td>
                <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                <td class="whitespace-nowrap px-4 py-3">
                  <div class="flex items-center gap-2">
                    <a href="/courses/${course.id}" class="rounded-md px-3 py-1.5 text-sm font-medium text-pink-600 hover:bg-pink-50">View</a>

                    <a href="/courses/${course.id}/edit" class="rounded-md px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-pink-100">Edit</a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        class="inline"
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

                        <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                    </form>
                  </div>
                </td>
            </tr>
        `;
    }

</script>

</x-layouts.app>
