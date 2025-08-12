@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/displayProductDetail.css') }}">
<div class="product-container">
    <!-- Top Section: Product Overview -->
    <div class="product-top-section animate-fade-scale animate-delay-1">
        <div class="product-left animate-slide-left animate-delay-2">
            <div class="product-brand">
                <img src="{{ asset('images/blacklogo.png') }}" alt="INTERFUDE Logo" class="brand-logo">
            </div>
            <h1 class="product-title">{{ $product->Fname }}</h1>
            <div class="product-overview">
                <p class="product-tagline">Premium Furniture Collection</p>
                <p class="product-description">{{ $product->Fdescription }}</p>
            </div>
        </div>
        
        <div class="product-center animate-fade-scale animate-delay-3">
            <div class="main-product-image">
                <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="{{ $product->Fname }}" class="product-img" id="mainImage">
            </div>
        </div>
        
        <div class="product-right animate-slide-right animate-delay-4">
            <div class="product-pricing">
                <div class="price-display">
                    <span class="price-amount">RM {{ number_format($product->Fprice, 2) }}</span>
                    <span class="price-label">Regular Price</span>
                </div>
            </div>
            <h2 class="product-features-title">Product Features</h2>
            @if($product->Ftags)
            <div class="product-features">
                @foreach(explode(',', $product->Ftags) as $tag)
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span class="feature-text">{{ trim($tag) }}</span>
                    </div>
                @endforeach
            </div>
            @endif
            
            <!-- Action Buttons -->
            <div class="product-actions animate-bounce-in animate-delay-5">
                @php $cart = session('cart', []); @endphp
                @if(in_array($product->id, $cart))
                    <button class="add-to-cart-btn added-to-cart" disabled>
                        <span class="btn-icon">✅</span>
                        Added to Cart
                    </button>
                @else
                    <form method="POST" action="{{ route('cart.add', ['id' => $product->id]) }}" class="add-to-cart-form">
                        @csrf
                        <button type="submit" class="add-to-cart-btn">
                            <span class="btn-icon">🛒</span>
                            Add to Cart
                        </button>
                    </form>
                @endif
                
                @if($product->F3dModel)
                <button class="ar-view-btn" onclick="openARView({{ $product->id }}, '{{ $product->F3dModel }}')">
                    <span class="btn-icon">📱</span>
                    View in AR
                </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Product Gallery Section -->
    @if(count(explode('|', $product->Fimage)) > 1)
    <div class="gallery-section animate-slide-bottom animate-delay-2">
        <h2 class="gallery-title">PRODUCT GALLERY</h2>
        
        <div class="gallery-intro">
            <div class="gallery-image-grid">
                @foreach(explode('|', $product->Fimage) as $index => $img)
                    <div class="gallery-item animate-fade-scale animate-delay-{{ $index + 3 }}" onclick="changeMainImage('{{ asset('Fimage/' . $img) }}')">
                        <img src="{{ asset('Fimage/' . $img) }}" alt="Product Image" class="gallery-img">
                    </div>
                @endforeach
            </div>
            <p class="gallery-description">Explore our product from every angle. Click on any image to view it in detail.</p>
        </div>
    </div>
    @endif

    <!-- Product Specifications -->
    <div class="specs-section animate-slide-top animate-delay-3">
        <h2 class="specs-title">Technical Specifications</h2>
        <div class="specs-grid">
            <div class="spec-item animate-slide-left animate-delay-4">
                <div class="spec-icon">📦</div>
                <h3>Category</h3>
                <p>Furniture</p>
            </div>
            <div class="spec-item animate-fade-scale animate-delay-5">
                <div class="spec-icon">✅</div>
                <h3>Availability</h3>
                <p>In Stock</p>
            </div>
            <div class="spec-item animate-slide-right animate-delay-6">
                <div class="spec-icon">🎨</div>
                <h3>Design Style</h3>
                <p>Modern Elegance</p>
            </div>
        </div>
        
        <!-- Product Dimensions -->
        @if($product->Fheight || $product->Flength || $product->Fwidth)
        <div class="dimensions-section animate-slide-bottom animate-delay-4">
            <h3 class="dimensions-title">Product Dimensions</h3>
            <div class="dimensions-grid">
                @if($product->Fheight)
                <div class="dimension-item">
                    <div class="dimension-icon">📏</div>
                    <h4>Height</h4>
                    <p>{{ number_format($product->Fheight, 1) }} cm</p>
                </div>
                @endif
                @if($product->Flength)
                <div class="dimension-item">
                    <div class="dimension-icon">📐</div>
                    <h4>Length</h4>
                    <p>{{ number_format($product->Flength, 1) }} cm</p>
                </div>
                @endif
                @if($product->Fwidth)
                <div class="dimension-item">
                    <div class="dimension-icon">📏</div>
                    <h4>Width</h4>
                    <p>{{ number_format($product->Fwidth, 1) }} cm</p>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Product Details Section -->
    <div class="details-section animate-slide-bottom animate-delay-4">
        <h2 class="details-title">PRODUCT DETAILS</h2>
        
        <div class="details-grid">
            <div class="detail-card animate-slide-left animate-delay-5">
                <div class="detail-icon">📋</div>
                <h3 class="detail-name">Product Information</h3>
                <p class="detail-title">SPECIFICATIONS & MATERIALS</p>
                <p class="detail-bio">This premium furniture piece is crafted with the finest materials and attention to detail. Each component is carefully selected to ensure durability, comfort, and timeless beauty.</p>
            </div>
            
            <div class="detail-card animate-slide-right animate-delay-6">
                <div class="detail-icon">🚚</div>
                <h3 class="detail-name">Delivery & Assembly</h3>
                <p class="detail-title">FREE DELIVERY & SETUP</p>
                <p class="detail-bio">We offer free delivery and professional assembly service. Our team will carefully install your furniture and ensure everything is perfectly positioned in your space.</p>
            </div>
        </div>
    </div>

    <!-- Product Recommendations -->
    <div class="recommendations-section animate-fade-scale animate-delay-5">
        <h2 class="recommendations-title">YOU MIGHT ALSO LIKE</h2>
        
        <div class="recommendations-intro">
            <p class="recommendations-description">Discover more furniture that complements your style and enhances your living space.</p>
        </div>
        
        <div class="recommendations-grid">
            @php
                $recommendations = \App\Models\Furniture::where('id', '!=', $product->id)
                    ->inRandomOrder()
                    ->limit(4)
                    ->get();
            @endphp
            
            @foreach($recommendations as $index => $recProduct)
            <div class="recommendation-card animate-bounce-in animate-delay-{{ $index + 6 }}">
                <div class="recommendation-image">
                    <img src="{{ asset('Fimage/' . explode('|', $recProduct->Fimage)[0]) }}" alt="{{ $recProduct->Fname }}" class="rec-img">
                    @if($recProduct->F3dModel)
                    <div class="rec-ar-badge">
                        <span class="ar-icon">📱</span>
                    </div>
                    @endif
                </div>
                <h3 class="rec-name">{{ $recProduct->Fname }}</h3>
                <p class="rec-title">PREMIUM FURNITURE</p>
                <p class="rec-bio">RM {{ number_format($recProduct->Fprice, 2) }}</p>
                <div class="rec-actions">
                    <a href="{{ route('product.details', ['id' => $recProduct->id]) }}" class="view-details-btn">View Details</a>
                    <form method="POST" action="{{ route('cart.add', ['id' => $recProduct->id]) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="quick-add-btn">+</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Back to Collection -->
    <div class="back-section animate-slide-top animate-delay-6">
        <a href="{{ route('furniture') }}" class="back-to-collection">
            <span class="back-icon">←</span>
            Back to Furniture Collection
        </a>
    </div>
</div>

<script src="{{ asset('js/arView.js') }}"></script>
<script>
function changeMainImage(imageSrc) {
    document.getElementById('mainImage').src = imageSrc;
}

document.addEventListener('DOMContentLoaded', function() {
    const addToCartForm = document.querySelector('.add-to-cart-form');
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', function(e) {
            const btn = this.querySelector('.add-to-cart-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="btn-icon">⏳</span> Adding...';
            btn.disabled = true;
        });
    }
});
</script>
@endsection