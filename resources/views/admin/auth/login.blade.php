<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Admin Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
    
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--rlk-gray-50) 0%, var(--rlk-white) 100%);
        }
        
        .rlk-login-card {
            background-color: var(--rlk-white);
            padding: var(--rlk-spacing-3xl);
            border-radius: var(--rlk-radius-xl);
            box-shadow: var(--rlk-shadow-xl);
            max-width: 400px;
            width: 100%;
        }
        
        .rlk-login-title {
            text-align: center;
            margin-bottom: var(--rlk-spacing-2xl);
            color: var(--rlk-gray-900);
        }
    </style>
</head>
<body>
    <div class="rlk-login-card">
        <h1 class="rlk-login-title">Admin Login</h1>
        
        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            
            <div class="rlk-form-group">
                <label for="email" class="rlk-form-label">Email</label>
                <input type="email" name="email" id="email" class="rlk-form-input" value="{{ old('email') }}" required autofocus>
            </div>
            
            <div class="rlk-form-group">
                <label for="password" class="rlk-form-label">Password</label>
                <input type="password" name="password" id="password" class="rlk-form-input" required>
            </div>
            
            <div class="rlk-form-group">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>
            
            @if($errors->any())
                <div class="rlk-admin-alert rlk-admin-alert-error" style="margin-bottom: 1rem;">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <button type="submit" class="rlk-form-button">Login</button>
        </form>
    </div>
</body>
</html>

