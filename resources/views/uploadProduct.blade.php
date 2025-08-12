@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/uploadProduct.css')}}">

<div class="upload-container">
    <h1>Upload Product</h1>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('uploadProduct.submit') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="upload-form">
            <label for="Fname">Name:</label>
            <input type="text" class="form-control" id="Fname" name="Fname" required>
        </div>
        <div class="upload-form">    
            <label for="Fdescription">Description:</label>
            <textarea class="form-control" id="Fdescription" name="Fdescription" required></textarea>
        </div>
        <div class="upload-form">
            <label for="Fprice">Price:</label>
            <input type="number" class="form-control" id="Fprice" name="Fprice" min="0" step="0.01" required>
        </div>
        
        <!-- Size Information -->
        <div class="size-section">
            <h3>Product Dimensions (in cm)</h3>
            <div class="size-grid">
                <div class="upload-form">
                    <label for="Fheight">Height:</label>
                    <input type="number" class="form-control" id="Fheight" name="Fheight" min="0" step="0.01" placeholder="e.g., 75.5">
                </div>
                <div class="upload-form">
                    <label for="Flength">Length:</label>
                    <input type="number" class="form-control" id="Flength" name="Flength" min="0" step="0.01" placeholder="e.g., 120.0">
                </div>
                <div class="upload-form">
                    <label for="Fwidth">Width:</label>
                    <input type="number" class="form-control" id="Fwidth" name="Fwidth" min="0" step="0.01" placeholder="e.g., 60.0">
                </div>
            </div>
        </div>
        
        <div class="upload-form">
            <label for="Ftags">Tags (comma separated):</label>
            <input type="text" class="form-control" id="Ftags" name="Ftags" placeholder="e.g., Modern, Wood, Living Room">
        </div>
        <div class="upload-form">
            <label for="Fimage">Product Images:</label>
            <input type="file" class="form-control" id="Fimage" name="Fimage[]" multiple required>
        </div>
        <div class="upload-form">
            <label for="F3dModel">3D Model (GLB/USDZ):</label>
            <input type="file" class="form-control" id="F3dModel" name="F3dModel[]" multiple accept=".glb,.usdz">
            <small class="form-text text-muted">Upload GLB and/or USDZ files for AR viewing</small>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection