<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

  
    <div class="form-group">

        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >

    </div>

    {{-- Student table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    {{-- Step 21: Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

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
                        <td colspan="5">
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            // Loop through students
            data.students.forEach(student => {

                studentTableRows += `
                    <tr>

                        <td>${student.id}</td>

                        <td>${student.name}</td>

                        <td>${student.email}</td>

                        <td>${student.phone ?? ''}</td>

                        <td>

                            <a href="/students/${student.id}">
                                View
                            </a>

                            <a href="/students/${student.id}/edit">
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
