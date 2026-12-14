<x-layouts.app title="Login">
    <div class="flex h-full items-center justify-center py-6 md:py-12">
        <div class="w-full max-w-md rounded-lg border border-pink-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-pink-900">Login</h1>
            <p class="mt-1 text-sm text-gray-500">Sign in to manage students and courses.</p>

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="email" label="Email" type="email" required />

                <x-form-input name="password" label="Password" type="password" required />

                <button type="submit"
                        class="w-full cursor-pointer rounded-md bg-pink-600 px-4 py-2 text-sm font-medium text-white hover:bg-pink-700">Login</button>
            </form>

            <p class="mt-6 text-center text-sm text-pink-900/70">Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-pink-600 hover:text-pink-700 hover:underline">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
