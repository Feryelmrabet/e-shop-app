@extends('adminlte::page')

@section('title', 'Edit Category')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Category: {{ $category->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" name="name" id="name" 
                       class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="slug">Category Slug</label>
                <input type="text" name="slug" id="slug" 
                       class="form-control @error('slug') is-invalid @enderror" 
                       value="{{ old('slug', $category->slug) }}" required>
                @error('slug')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <small class="form-text text-muted">
                    Unique identifier for URLs
                </small>
            </div>

            <div class="form-group">
                <label>Created At</label>
                <p class="form-control-plaintext">
                    {{ $category->created_at->format('M d, Y H:i') }}
                </p>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    // Slug generation toggle
    let autoSlug = true;
    
    document.getElementById('name').addEventListener('input', function(e) {
        if(autoSlug) {
            const slugInput = document.getElementById('slug');
            const slug = e.target.value
                .toLowerCase()
                .replace(/[^a-z0-9 -]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slugInput.value = slug;
        }
    });

    document.getElementById('slug').addEventListener('input', function(e) {
        autoSlug = e.target.value === '';
    });
</script>
@endsection