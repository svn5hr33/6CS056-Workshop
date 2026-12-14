<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-pink-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">View, search and manage registered students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-pink-600 px-4 py-2 text-sm font-medium text-white hover:bg-pink-700">Create Student</a>
    </div>

    <div class="rounded-lg border border-pink-200 bg-white shadow-sm">
        <div class="border-b border-pink-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-pink-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500/30 md:max-w-sm"
            >
        </div>

        {{-- Student table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-pink-100 text-xs uppercase tracking-wide text-pink-900/70">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-pink-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        {{-- Step 21: Pagination --}}
        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-pink-200 p-4">

            <button
                type="button"
                id="student-previous"
                class="cursor-pointer rounded-md border border-pink-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-pink-50 disabled:cursor-not-allowed disabled:opacity-50"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm text-pink-900/70">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="cursor-pointer rounded-md border border-pink-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-pink-50 disabled:cursor-not-allowed disabled:opacity-50"
                disabled
            >
                Next
            </button>

        </div>
    </div>


    {{-- JavaScript --}}
    <script>

        // Step 22: Pagination variables

        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;

        let studentSearchTimeout;


        // Step 23: Load students using Fetch API

        async function loadStudents(page = 1) {

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new AbortController
            studentController = new AbortController();

            // Get search value
            const search = document.querySelector('#student-search').value;

            // Build URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            // Build URL
            const url = `{{ route('students.data') }}?${params}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: studentController.signal
                });

                // Check response
                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render students
                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                // Update pagination variables
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Handle cancelled request
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle other errors
                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;

            }

        }


        // Step 24: Render students in table

        function renderStudents(data) {

            let studentTableRows = '';

            // Check whether students exist
            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            // Loop through students
            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="hover:bg-pink-50">

                        <td class="px-4 py-3 text-gray-500">${student.id}</td>

                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${student.name}</td>

                        <td class="px-4 py-3">${student.email}</td>

                        <td class="whitespace-nowrap px-4 py-3">${student.phone ?? ''}</td>

                        <td class="whitespace-nowrap px-4 py-3">

                            <a href="/students/${student.id}" class="rounded-md px-3 py-1.5 text-sm font-medium text-pink-600 hover:bg-pink-50">
                                View
                            </a>

                            <a href="/students/${student.id}/edit" class="rounded-md px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-pink-100">
                                Edit
                            </a>

                        </td>

                    </tr>
                `;

            });

            return studentTableRows;

        }


        // Step 25: Update pagination controls

        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            // Disable Previous on first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display current page
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

        }


        // Step 26: Load students on initial page load

        document.addEventListener('DOMContentLoaded', function() {

            loadStudents(1);

        });


        // Search students

        document.querySelector('#student-search')
            .addEventListener('input', function() {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => {

                    loadStudents(1);

                }, 300);

            });


        // Step 27: Implement Next button

        document.querySelector('#student-next')
            .addEventListener('click', function() {

                // Check if not already last page
                if (currentStudentPage < lastStudentPage) {

                    // Load next page
                    loadStudents(currentStudentPage + 1);

                }

            });


        // Step 28: Implement Previous button

        document.querySelector('#student-previous')
            .addEventListener('click', function() {

                // Check if not already first page
                if (currentStudentPage > 1) {

                    // Load previous page
                    loadStudents(currentStudentPage - 1);

                }

            });

    </script>

</x-layouts.app>
