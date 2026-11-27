<x-layouts.app title="Login">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <h1 class="mb-4">Login</h1>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email"
                        class="form-control" value="{{ old('email') }}">

                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password"
                        class="form-control">

                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Login
                </button>

                <p class="mt-3">
                    Don't have an account?
                    <a href="{{ route('register') }}">Register</a>
                </p>

            </form>

        </div>
    </div>

</x-layouts.app>