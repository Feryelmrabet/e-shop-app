@extends('adminlte::page')

@section('title', 'Create Category')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create New Category</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" name="name" id="name" 
                       class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name') }}" required>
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
                       value="{{ old('slug') }}" required>
                @error('slug')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <small class="form-text text-muted">
                    Unique identifier for URLs (e.g., "mens-fashion")
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Create Category
            </button>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function(e) {
        const slugInput = document.getElementById('slug');
        const slug = e.target.value
            .toLowerCase()
            .replace(/[^a-z0-9 -]/g, '') // Remove invalid chars
            .replace(/\s+/g, '-')         // Replace spaces with -
            .replace(/-+/g, '-');         // Replace multiple - with single -
        slugInput.value = slug;
    });
</script>
@endsection