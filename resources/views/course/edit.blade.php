<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST"
              class="space-y-5 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('courses.show', $course) }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit"
                        class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
            </div>
        </form>
    </div>
</x-layouts.app>
