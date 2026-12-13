<x-layouts.app title="Login">

    <div class="w-full max-w-md mx-auto mt-6 sm:mt-12">

        <div class="bg-white border border-gray-200
                    rounded-lg shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 text-center">
                Login
            </h1>

            <p class="text-sm text-gray-500 text-center mt-2 mb-6">
                Welcome back! Please login to your account.
            </p>

            <form action="{{ route('login.store') }}" method="POST">

                @csrf

                <div class="mb-4">

                    <label for="email"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           class="w-full bg-white border rounded-md px-3 py-2
                                  focus:outline-none focus:ring-2
                                  focus:ring-blue-500 focus:border-blue-500
                                  @error('email')
                                      border-red-500
                                  @else
                                      border-gray-300
                                  @enderror">

                    @error('email')
                        <div class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-4">

                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           id="password"
                           class="w-full bg-white border rounded-md px-3 py-2
                                  focus:outline-none focus:ring-2
                                  focus:ring-blue-500 focus:border-blue-500
                                  @error('password')
                                      border-red-500
                                  @else
                                      border-gray-300
                                  @enderror">

                    @error('password')
                        <div class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white font-medium
                               px-4 py-2 rounded-md hover:bg-blue-700
                               cursor-pointer mt-2">
                    Login
                </button>

                <p class="mt-5 text-sm text-gray-600 text-center">

                    Don't have an account?

                    <a href="{{ route('register') }}"
                       class="text-blue-600 font-medium hover:underline">
                        Register
                    </a>

                </p>

            </form>

        </div>

    </div>

</x-layouts.app>