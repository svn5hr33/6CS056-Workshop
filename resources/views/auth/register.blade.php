<x-layouts.app title="Register">
    <div class="flex h-full items-center justify-center py-6 md:py-12">
        <div class="w-full max-w-md rounded-lg border border-pink-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-pink-900">Register</h1>
            <p class="mt-1 text-sm text-gray-500">Create an account to get started.</p>

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="name" label="Name" required />

                <x-form-input name="email" label="Email" type="email" required />

                <x-form-input name="password" label="Password" type="password" required />

                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <button type="submit"
                        class="w-full cursor-pointer rounded-md bg-pink-600 px-4 py-2 text-sm font-medium text-white hover:bg-pink-700">Register</button>
            </form>

            <p class="mt-6 text-center text-sm text-pink-900/70">Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-pink-600 hover:text-pink-700 hover:underline">Login</a>
            </p>
        </div>
    </div>
</x-layouts.app>
