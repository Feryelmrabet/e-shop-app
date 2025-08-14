{{-- filepath: resources/views/order/checkout.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Checkout</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th><th>Price</th><th>Quantity</th><th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>${{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ $item['price'] * $item['quantity'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <form action="{{ route('order.place') }}" method="POST">
        @csrf
        <button class="btn btn-primary">Place Order</button>
    </form>
@endsection