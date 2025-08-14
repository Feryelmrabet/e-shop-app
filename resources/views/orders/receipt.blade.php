@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="card p-4">
        <h2>Order Receipt</h2>
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Date:</strong> {{ $order->paid_at }}</p>
        <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
        <hr>
        <h5>Items:</h5>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->product->title }} x {{ $item->quantity }} - ${{ $item->price }}</li>
            @endforeach
        </ul>
        <a href="{{ route('orders.receipt.pdf', $order->id) }}" class="btn btn-pink mt-3">Download PDF</a>
    </div>
</div>
@endsection