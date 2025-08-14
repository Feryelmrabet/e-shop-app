@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f9f6f4;">
    <div class="card shadow-sm" style="width: 100%; max-width: 400px; border-radius: 16px; padding: 2rem; background-color: #fff;">
        <h2 class="text-center mb-4" style="font-family: 'Pacifico', cursive; color: #b48a78;">Login</h2>
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label" style="color: #6d4c41; font-weight: 500;">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                       style="border-radius: 8px; border: 1px solid #e7d8d5;">
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="mb-3">
                <label for="password" class="form-label" style="color: #6d4c41; font-weight: 500;">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autocomplete="current-password"
                       style="border-radius: 8px; border: 1px solid #e7d8d5;">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Remember Me Checkbox -->
            <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember" style="color: #6d4c41;">Remember Me</label>
            </div>

            <!-- Submit Button and Forgot Password Link -->
            <button type="submit" class="btn btn-pink w-100" style="background-color: #b48a78; color: #fff; border-radius: 8px; padding: 10px; font-size: 1rem;">Login</button>
            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color: #b48a78; text-decoration: none;">Forgot Your Password?</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection