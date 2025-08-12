@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/furniture.css') }}">
<div class="homeContainer2">
    @if(isset($search) && $search)
        <h2 style="text-align:center; margin-bottom:32px;">Search Results for "{{ $search }}"</h2>
    @else
        <h2 style="text-align:center; margin-bottom:32px;">All Products</h2>
    @endif
    @php $cart = session('cart', []); @endphp
    <!-- Search Bar -->
    <div class="search-container">
        <form method="GET" action="{{ route('furniture') }}" class="search-form">
            <div class="search-box">
                <input type="text" id="searchInput" name="search" class="search-input" placeholder="Search furniture..." value="{{ $search ?? '' }}">
                <button type="submit" class="search-btn">
                    <i class="search-icon">🔍</i>
                </button>
            </div>
        </form>
    </div>
    <div class="productSelection" id="productGrid">
        @if($products->count() > 0)
            @foreach($products as $product)
                <div class="productCard" 
                     data-name="{{ strtolower($product->Fname) }}" 
                     data-tags="{{ $product->Ftags ? strtolower($product->Ftags) : '' }}"
                     style="position: relative;">
                    <!-- Product Photo -->
                    <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="{{ $product->Fname }}" class="cart-product-img">
                    <!-- AR View Icon -->
                    @if($product->F3dModel)
                        <div class="ar-view-icon" onclick="openARView({{ $product->id }}, '{{ $product->F3dModel }}');" style="cursor: pointer;" title="Click to view in AR">
                            <i class="ar-icon">📱</i>
                            <span class="ar-text">View {{ $product->Fname }} in AR</span>
                        </div>
                        <script>
                            console.log('AR View available for product {{ $product->id }}: {{ $product->Fname }}');
                            console.log('3D Model files: {{ $product->F3dModel }}');
                            console.log('AR button rendered for product {{ $product->id }}');
                        </script>
                    @else
                        <script>
                            console.log('No 3D model for product {{ $product->id }}: {{ $product->Fname }}');
                        </script>
                    @endif
                    <!-- Product Name Link -->
                    <div class="productDes">
                        <a href="{{ route('product.details', ['id' => $product->id]) }}" class="product-name-link" style="z-index: 20; position: relative; display: block;">
                        <h3>{{ $product->Fname }}</h3>
                        </a>
                    </div>
                    <!-- Product Tags -->
                    @if($product->Ftags)
                        <div class="productTags">
                            @foreach(explode(',', $product->Ftags) as $tag)
                                <span class="productTag">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <div class="productDes2">
                        <h4>RM {{ number_format($product->Fprice, 2) }}</h4>
                    </div>
                    <!-- Add to Cart Button or Added Message -->
                    @if(in_array($product->id, $cart))
                        <div class="add-to-cart-form">
                            <button class="add-to-cart-btn" style="background:#28a745;cursor:not-allowed;opacity:0.7;" disabled>Added to Cart</button>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.add', ['id' => $product->id]) }}" class="add-to-cart-form">
                            @csrf
                            <button type="submit" class="add-to-cart-btn">Add to Cart 🛒</button>
                        </form>
                    @endif
                </div>
            @endforeach
        @else
            @if(isset($search) && $search)
                <div class="no-results" style="display: block;">
                    <div class="no-results-content">
                        <i class="no-results-icon">🔍</i>
                        <h3>No furniture found</h3>
                        <p>Sorry, we couldn't find any furniture matching "{{ $search }}"</p>
                        <p>Try searching with different keywords or browse our full collection.</p>
                        <a href="{{ route('furniture') }}" class="glow-link" style="margin-top: 20px; display: inline-block;">View All Products</a>
                    </div>
                </div>
            @endif
        @endif
    </div>
    
    <!-- See More Button -->
    <div class="see-more-container">
        <button class="see-more-btn" id="seeMoreBtn">
            <span class="see-more-text">See More Products</span>
            <i class="see-more-icon">↓</i>
        </button>
    </div>
</div>
<script>
// AR View functionality - Inline to ensure it's always available
function openARView(productId, modelFiles) {
    console.log('openARView called with:', { productId, modelFiles });
    
    // Validate inputs
    if (!productId) {
        console.error('Product ID is missing');
        alert('Error: Product ID is missing');
        return;
    }
    
    if (!modelFiles) {
        console.error('Model files are missing');
        alert('Error: 3D model files are missing for this product');
        return;
    }
    
    try {
        // Create a temporary form to pass data to AR page
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/ar-model';
        form.target = '_blank';
        
        // Add CSRF token
        const csrfTokenElement = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenElement) {
            console.error('CSRF token not found');
            alert('Error: CSRF token not found. Please refresh the page and try again.');
            return;
        }
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = csrfTokenElement.getAttribute('content');
        form.appendChild(csrfToken);
        
        // Add product ID
        const productIdInput = document.createElement('input');
        productIdInput.type = 'hidden';
        productIdInput.name = 'product_id';
        productIdInput.value = productId;
        form.appendChild(productIdInput);
        
        // Add model files
        const modelFilesInput = document.createElement('input');
        modelFilesInput.type = 'hidden';
        modelFilesInput.name = 'model_files';
        modelFilesInput.value = modelFiles;
        form.appendChild(modelFilesInput);
        
        console.log('Submitting form to AR model page...');
        console.log('Form data:', {
            product_id: productId,
            model_files: modelFiles,
            action: '/ar-model'
        });
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        
        console.log('AR form submitted successfully');
    } catch (error) {
        console.error('Error in openARView:', error);
        alert('Error opening AR view: ' + error.message);
    }
}

// Make sure function is available globally
window.openARView = openARView;
console.log('AR function loaded and available globally');
</script>
<script src="{{ asset('js/furniture.js') }}"></script>
@endsection 