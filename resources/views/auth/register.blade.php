@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f9f6f4;">
    <div class="card shadow-sm" style="width: 100%; max-width: 600px; border-radius: 16px; padding: 2rem; background-color: #fff;">
        <h2 class="text-center mb-4" style="font-family: 'Pacifico', cursive; color: #b48a78;">Register</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- First Name and Last Name -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="firstName" class="form-label" style="color: #6d4c41; font-weight: 500;">First Name</label>
                    <input id="firstName" type="text" class="form-control @error('firstName') is-invalid @enderror" 
                           name="firstName" value="{{ old('firstName') }}" required autocomplete="firstName" autofocus
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                    @error('firstName')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lastName" class="form-label" style="color: #6d4c41; font-weight: 500;">Last Name</label>
                    <input id="lastName" type="text" class="form-control @error('lastName') is-invalid @enderror" 
                           name="lastName" value="{{ old('lastName') }}" autocomplete="lastName"
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                    @error('lastName')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <!-- Email and Mobile -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label" style="color: #6d4c41; font-weight: 500;">Email Address</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email"
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mobile" class="form-label" style="color: #6d4c41; font-weight: 500;">Mobile</label>
                    <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror" 
                           name="mobile" value="{{ old('mobile') }}" autocomplete="mobile"
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                    @error('mobile')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <!-- Password and Confirm Password -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label" style="color: #6d4c41; font-weight: 500;">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password"
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password-confirm" class="form-label" style="color: #6d4c41; font-weight: 500;">Confirm Password</label>
                    <input id="password-confirm" type="password" class="form-control" 
                           name="password_confirmation" required autocomplete="new-password"
                           style="border-radius: 8px; border: 1px solid #e7d8d5;">
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-pink w-100" style="background-color: #b48a78; color: #fff; border-radius: 8px; padding: 10px; font-size: 1rem;">Register</button>
        </form>
    </div>
</div>
@endsection
