@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"  class="card-img-top" 
                         style="height: 400px; object-fit: cover; width: 100%;">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                         style="height: 400px; width: 100%;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                @endif
                
                <div class="card-body">
                    <h1 class="card-title">{{ $product->title }}</h1>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="text-primary mb-0">${{ number_format($product->price, 2) }}</h3>
                        @if($product->quantity > 0)
                            <span class="badge badge-success">In Stock: {{ $product->quantity }}</span>
                        @else
                            <span class="badge badge-danger">Out of Stock</span>
                        @endif
                    </div>
                    
                    <p class="card-text">{{ $product->description }}</p>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex">
                            @csrf
                            @if($product->quantity > 0)
                                <input type="number" name="quantity" value="1" min="1" 
                                       max="{{ $product->quantity }}" class="form-control mr-2" style="width: 80px;">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-times-circle"></i> Out of Stock
                                </button>
                            @endif
                        </form>
                        
                        <form action="{{ route('favourites.toggle', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-heart"></i> 
                                @auth
                                    {{ auth()->user()->favourites->contains($product->id) ? 'Remove from Favorites' : 'Add to Favorites' }}
                                @else
                                    Add to Favorites
                                @endauth
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection