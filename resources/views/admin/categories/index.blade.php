@extends('adminlte::page')

@section('title', 'Category Management')

@section('content')
    <h1>Category List</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">+ Add Category</a>

    <div class="accordion" id="categoryAccordion">
        @foreach($categories as $category)
            <div class="card mb-3">
                <div class="card-header" id="heading{{ $category->id }}">
                    <h2 class="mb-0 d-flex justify-content-between align-items-center">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse{{ $category->id }}" aria-expanded="true" aria-controls="collapse{{ $category->id }}">
                            {{ $category->name }} <span class="badge badge-info ml-2">{{ $category->products->count() }} products</span>
                        </button>
                        <span>
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </span>
                    </h2>
                </div>
                <div id="collapse{{ $category->id }}" class="collapse" aria-labelledby="heading{{ $category->id }}" data-parent="#categoryAccordion">
                    <div class="card-body">
                        @if($category->products->count())
                            <div class="row">
                                @foreach($category->products as $product)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }}">
                                            @endif
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $product->title }}</h5>
                                                <p class="card-text">{{ Str::limit($product->description, 50) }}</p>
                                                <p class="card-text"><strong>Price:</strong> ${{ $product->price }}</p>
                                                <p class="card-text"><strong>Quantity:</strong> {{ $product->quantity }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">No products in this category.</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection