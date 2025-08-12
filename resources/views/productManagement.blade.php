@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/productManagement.css')}}">

<div class="product-container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-header">
        <h1>Product Management</h1>
        <p class="admin-status">Welcome, Admin! You are logged in as: <strong>{{ session('admin_username') }}</strong></p>
    </div>

    <a href="{{ route('uploadProduct') }}" class="btn btn-primary">Add Product</a>
    
    <table class="product-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->Fname }}</td>
                <td>{{ $product->Fdescription }}</td>
                <td>{{ $product->Fprice }}</td>
                <td><img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="Product Image" width="50"></td>
                <td class="action-buttons">
                    <a href="{{ route('product.edit', ['id' => $product->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('product.delete', ['id' => $product->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection