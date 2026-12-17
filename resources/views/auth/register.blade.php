
<x-layouts.app title="Register">

    <div class="min-h-[70vh] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-lg sm:p-8">

            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-900">
                    Create Account
                </h1>

                <p class="mt-2 text-gray-500">
                    Register for your Training Institute account
                </p>
            </div>

            @foreach ($errors->all() as $error)
                <div class="mb-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $error }}
                </div>
            @endforeach

            <form method="POST" action="/register" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        value="{{ old('name') }}"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-blue-50 px-4 py-3 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-blue-50 px-4 py-3 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-blue-50 px-4 py-3 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-blue-50 px-4 py-3 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
                >
                    Register
                </button>
            </form>

            <p class="mt-7 text-center text-sm text-gray-600">
                Already have an account?
                <a href="/login" class="font-medium text-blue-700 hover:underline">
                    Login here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
