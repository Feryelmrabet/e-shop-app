{{-- filepath: resources/views/admin/stock/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Stock Management')

@section('content')
    <h1>Stock Management</h1>
    @if($lowStockProducts->count())
        <div class="alert alert-danger">
            <strong>Warning!</strong> The following products are low on stock:
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->title }}</td>
                        <td>{{ $product->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-success">
            All products are sufficiently stocked.
        </div>
    @endif
@endsection