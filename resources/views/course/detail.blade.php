<x-layouts.app title="Course Details">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-pink-900 md:text-3xl">{{ $course->name }}</h1>
            <p class="mt-1 text-sm text-gray-500">Course details</p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-pink-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-pink-50">Back to Courses</a>
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex items-center justify-center rounded-md bg-pink-600 px-4 py-2 text-sm font-medium text-white hover:bg-pink-700">Edit Course</a>
        </div>
    </div>

    <div class="rounded-lg border border-pink-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-pink-100 text-gray-700' }}">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </span>
                </dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
