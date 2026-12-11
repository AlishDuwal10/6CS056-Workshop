<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            @include('course._form')

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <x-button type="submit" class="w-full sm:w-auto">Create Course</x-button>
                <x-button :href="route('courses.index')" variant="secondary" class="w-full sm:w-auto">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>