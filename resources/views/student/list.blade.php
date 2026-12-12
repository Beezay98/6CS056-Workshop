<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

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
        >
            Next
        </button>
    </div>

    <script>
        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            // Get the current search value
            const search = document.querySelector('#student-search').value;

            // Build the URL containing search and page
            const params = new URLSearchParams({ search: search, page: page });

            // Abort the previous request, then create a new controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                // Send the Fetch request
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render the students
                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                // Update the pagination state variables
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update the pagination controls
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                // Genuine request error
                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';
                console.error(error);
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector("#student-previous");
            const nextButton = document.querySelector("#student-next");
            const pageLabel = document.querySelector("#student-page");

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load the first page on the initial page load
        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        // Next button
        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        // Previous button
        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        // Debounced search, always starting from page 1
        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
    </script>
</x-layouts.app>