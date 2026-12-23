<x-layouts.app title="Login">

    <div class="container">
        <h1>Login</h1>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <label>
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit">Login</button>
        </form>

        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>
    </div>

</x-layouts.app>