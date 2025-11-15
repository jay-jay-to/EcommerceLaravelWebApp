<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartHome') }} - Authentication</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (! app()->runningUnitTests())
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <style>
            * { box-sizing: border-box; }
            body { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0b0b0c 0%, #141414 50%, #0f0f10 100%); min-height: 100vh; color: #e6e6e6; overflow-x: hidden; }
            
            .auth-container { min-h: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; position: relative; overflow: hidden; }
            
            /* Subtle animated background elements (muted grayscale) */
            .bg-element { position: absolute; border-radius: 50%; opacity: 0.04; animation: float 6s ease-in-out infinite; }
            .bg-element-1 { width: 300px; height: 300px; background: #bfbfbf; top: -50px; left: -100px; animation-delay: 0s; }
            .bg-element-2 { width: 200px; height: 200px; background: #9f9f9f; bottom: 100px; right: -50px; animation-delay: 2s; }
            .bg-element-3 { width: 250px; height: 250px; background: #8f8f8f; top: 50%; left: 50%; animation-delay: 4s; }
            @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(20px); } }
            
            .auth-box { position: relative; z-index: 10; width: 100%; max-width: 450px; }
            
            .auth-header { text-align: center; margin-bottom: 40px; }
            .auth-header h1 { font-size: 2.5rem; color: #e6e6e6; margin: 0; font-weight: 700; letter-spacing: 1px; }
            .auth-header p { color: #bdbdbd; font-size: 1rem; margin-top: 10px; }
            
            .auth-form { background: linear-gradient(135deg, rgba(20,20,20,0.98) 0%, rgba(18,18,18,0.98) 100%); border: 1px solid rgba(255,255,255,0.04); border-radius: 12px; padding: 32px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6); backdrop-filter: blur(6px); }
            
            .form-group { margin-bottom: 16px; }
            .form-group label { display: block; color: #bdbdbd; font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
            .form-group input { width: 100%; padding: 12px 14px; border: 1px solid rgba(255,255,255,0.04); border-radius: 8px; background: rgba(255,255,255,0.01); color: #e6e6e6; font-size: 1rem; transition: all 0.2s ease; font-family: inherit; }
            .form-group input:focus { outline: none; border-color: rgba(255,255,255,0.08); box-shadow: 0 0 8px rgba(255,255,255,0.02); background: rgba(255,255,255,0.02); }
            .form-group input::placeholder { color: #6f6f6f; }
            
            .checkbox-group { display: flex; align-items: center; margin-bottom: 12px; }
            .checkbox-group input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #9f9f9f; }
            .checkbox-group label { margin: 0 0 0 10px; color: #bdbdbd; font-size: 0.9rem; cursor: pointer; }
            
            .submit-btn { width: 100%; padding: 12px; background: linear-gradient(135deg, #2b2b2b 0%, #141414 100%); color: #e6e6e6; border: none; border-radius: 8px; font-size: 1rem; font-weight: 700; cursor: pointer; transition: all 0.2s ease; text-transform: uppercase; letter-spacing: 1px; }
            .submit-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6); }
            .submit-btn:active { transform: translateY(0); }
            
            .auth-links { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; }
            .auth-links a { color: #bdbdbd; text-decoration: none; font-size: 0.9rem; transition: all 0.2s ease; }
            .auth-links a:hover { color: #e6e6e6; text-decoration: underline; }
            
            .toggle-form { text-align: center; margin-top: 20px; color: #bdbdbd; }
            .toggle-form a { color: #e6e6e6; cursor: pointer; text-decoration: none; font-weight: 600; }
            .toggle-form a:hover { color: #ffffff; }
            
            .error-message { background: rgba(255, 80, 80, 0.04); border: 1px solid rgba(255, 80, 80, 0.06); color: #ffbdbd; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 0.9rem; }
            .success-message { background: rgba(120, 255, 140, 0.03); border: 1px solid rgba(120, 255, 140, 0.05); color: #cfead0; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 0.9rem; }
            
            .recaptcha-container { display: flex; justify-content: center; margin: 16px 0; }
            .g-recaptcha { transform: scale(0.9); transform-origin: 0 0; }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <div class="bg-element bg-element-1"></div>
            <div class="bg-element bg-element-2"></div>
            <div class="bg-element bg-element-3"></div>
            
            <div class="auth-box">
                <div class="auth-header">
                    <h1>⚡ SMARTHOME</h1>
                    <p>High-Tech Device Management</p>
                </div>
                
                <div class="auth-form">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
