
<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>
        <x-button :href="route('courses.create')" class="w-full md:w-auto">Add Course</x-button>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 md:max-w-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">ID</th>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Duration</th>
                        <th class="px-4 py-3 font-medium">Fee</th>
                        <th class="px-4 py-3 font-medium">Difficulty</th>
                        <th class="px-4 py-3 font-medium">Active</th>
                        <th class="px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="text-blue-600 hover:underline">Edit</a>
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
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function messageRow(text) {
            return `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">${text}</td></tr>`;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch('/courses/search?' + params, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Server returned ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = messageRow('No courses found.');
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = messageRow('Something went wrong. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value);
            }, 400);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">${fee}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3 whitespace-nowrap">
                            <a href="/courses/${course.id}" class="text-blue-600 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="text-blue-600 hover:underline">Edit</a>

                            <form action="/courses/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                    class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
