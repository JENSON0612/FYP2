@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/uploadProduct.css')}}">

<div class="upload-container">
    <h2>Edit Product</h2>
    <form class="upload-form" action="{{ route('product.update', ['id' => $product->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="upload-form">
            <label for="Fname">Furniture Name</label>
            <input type="text" name="Fname" id="Fname" value="{{ old('Fname', $product->Fname) }}" required>
        </div>
        <div class="upload-form">
            <label for="Fdescription">Description</label>
            <textarea name="Fdescription" id="Fdescription" required>{{ old('Fdescription', $product->Fdescription) }}</textarea>
        </div>
        <div class="upload-form">
            <label for="Fprice">Price (RM)</label>
            <input type="number" name="Fprice" id="Fprice" min="0" step="0.01" value="{{ old('Fprice', $product->Fprice) }}" required>
        </div>
        
        <!-- Size Information -->
        <div class="size-section">
            <h3>Product Dimensions (in cm)</h3>
            <div class="size-grid">
                <div class="upload-form">
                    <label for="Fheight">Height:</label>
                    <input type="number" name="Fheight" id="Fheight" min="0" step="0.01" value="{{ old('Fheight', $product->Fheight) }}" placeholder="e.g., 75.5">
                </div>
                <div class="upload-form">
                    <label for="Flength">Length:</label>
                    <input type="number" name="Flength" id="Flength" min="0" step="0.01" value="{{ old('Flength', $product->Flength) }}" placeholder="e.g., 120.0">
                </div>
                <div class="upload-form">
                    <label for="Fwidth">Width:</label>
                    <input type="number" name="Fwidth" id="Fwidth" min="0" step="0.01" value="{{ old('Fwidth', $product->Fwidth) }}" placeholder="e.g., 60.0">
                </div>
            </div>
        </div>
        
        <div class="upload-form">
            <label for="Ftags">Tags (comma separated)</label>
            <input type="text" name="Ftags" id="Ftags" value="{{ old('Ftags', $product->Ftags) }}" placeholder="e.g., Modern, Wood, Living Room">
        </div>
        <div class="upload-form">
            <label>Current Image:</label>
            @if($product->Fimage)
                <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="Product Image" width="80">
            @else
                <span>No image uploaded.</span>
            @endif
        </div>
        <div class="upload-form">
            <label for="Fimage">Change Image (optional):</label>
            <input type="file" name="Fimage[]" id="Fimage" multiple>
        </div>
        <div class="upload-form">
            <label>Current 3D Model:</label>
            @if($product->F3dModel)
                <div class="current-3d-model">
                    @foreach(explode('|', $product->F3dModel) as $model)
                        <div class="model-file">
                            <span>{{ $model }}</span>
                            <a href="{{ asset('ARmodels/' . $model) }}" target="_blank" class="view-model-btn">View</a>
                        </div>
                    @endforeach
                </div>
            @else
                <span>No 3D model uploaded.</span>
            @endif
        </div>
        <div class="upload-form">
            <label for="F3dModel">Change 3D Model (optional):</label>
            <input type="file" name="F3dModel[]" id="F3dModel" multiple accept=".glb,.usdz">
            <small class="form-text text-muted">Upload GLB and/or USDZ files for AR viewing</small>
        </div>
        <button type="submit">Update Product</button>
    </form>
</div>
@endsection 