<x-guest-layout>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong class="font-bold">Login Failed!</strong>
            <div class="mt-2 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <div class="form-group mb-4">
            <label for="email" class="block font-medium text-sm text-gray-700">Email Address</label>
            <input id="email" class="w-full border-gray-300 rounded-md shadow-sm mt-1" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email" aria-describedby="emailHelp" />
        </div>

        <div class="form-group mb-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="w-full border-gray-300 rounded-md shadow-sm mt-1" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
        </div>

        <div class="checkbox-group mb-4 flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm">
            <label for="remember_me" class="ms-2 text-sm text-gray-600">Remember me</label>
        </div>

        @if (config('services.recaptcha.key'))
        <div class="recaptcha-container mb-4">
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
            @error('captcha') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
        </div>
        @endif

        <button type="submit" class="submit-btn w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-150 ease-in-out">
            🔐 Login
        </button>

        <div class="auth-links flex justify-between items-center mt-4 text-sm">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="underline text-gray-600 hover:text-gray-900">Forgot Password?</a>
            @endif
            <a href="{{ route('register') }}" class="underline text-gray-600 hover:text-gray-900">Create Account</a>
        </div>
    </form>

    @if (config('services.recaptcha.key'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
</x-guest-layout>