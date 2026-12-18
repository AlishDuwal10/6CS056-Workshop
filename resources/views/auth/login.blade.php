<x-layouts.app title="Login">
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:mt-10">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Login</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <x-button type="submit" class="mt-2 w-full">Login</x-button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            No account yet?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Register</a>
        </p>
    </div>
</x-layouts.app>