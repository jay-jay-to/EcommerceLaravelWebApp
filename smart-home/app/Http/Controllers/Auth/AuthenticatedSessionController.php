<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // If reCAPTCHA is configured and we're not running unit tests, verify it.
        if (!app()->runningUnitTests() && config('services.recaptcha.key')) {
            // Validate recaptcha token exists first
            $request->validate([
                'g-recaptcha-response' => 'required',
            ], [
                'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
            ]);

            // Verify with Google
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $secret = config('services.recaptcha.secret');

            $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            $verification = $verify->json();

            if (!isset($verification['success']) || $verification['success'] !== true) {
                return back()->withErrors(['captcha' => 'reCAPTCHA verification failed. Please try again.']);
            }
        }

        // Proceed with normal Breeze login
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
