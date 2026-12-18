<x-layouts.app title="Register">
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:mt-10">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <x-button type="submit" class="mt-2 w-full">Register</x-button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a>
        </p>
    </div>
</x-layouts.app>