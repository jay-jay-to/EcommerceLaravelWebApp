<x-guest-layout>
    @if ($errors->any())
        <div class="error-message">
            <strong>Registration Failed!</strong><br>
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <div style="margin-bottom: 20px; text-align: center; color: #8fe3ff; font-size: 0.9rem;">
        Create your SmartHome account to get started
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input id="name" class="" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Enter your full name" />
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input id="email" class="" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Enter your email" />
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" class="" type="password" name="password" required autocomplete="new-password" placeholder="Create a strong password" />
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" class="" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password" />
        </div>

        <button type="submit" class="submit-btn">🚀 Create Account</button>

        <div class="auth-links" style="justify-content: center;">
            <a href="{{ route('login') }}">Already have an account? Login</a>
        </div>
    </form>
</x-guest-layout>
