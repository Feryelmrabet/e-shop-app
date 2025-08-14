@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f9f6f4;">
    <div class="card shadow-sm" style="width: 100%; max-width: 400px; border-radius: 16px; padding: 2rem; background-color: #fff;">
        <h2 class="text-center mb-4" style="font-family: 'Pacifico', cursive; color: #b48a78;">Reset Password</h2>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label" style="color: #6d4c41; font-weight: 500;">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" style="border-radius: 8px; border: 1px solid #e7d8d5;" required autofocus>
            </div>
            <button type="submit" class="btn btn-pink w-100" style="background-color: #b48a78; color: #fff; border-radius: 8px; padding: 10px; font-size: 1rem;">Send Password Reset Link</button>
        </form>
    </div>
</div>
@endsection
