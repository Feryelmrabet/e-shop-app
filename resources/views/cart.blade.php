@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h2>Your Cart</h2>
            <!-- Cart items -->
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Order Summary</h5>
                    <p>Total: $0.00</p>
                    <button class="btn btn-primary w-100">Checkout</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection@php
    use Illuminate\Support\Facades\Log;
    Log::info('Cart page loaded');
@endphp