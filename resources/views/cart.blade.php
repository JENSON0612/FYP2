@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/furniture.css') }}">
<div class="homeContainer2">
    @if($products->count())
        <div class="productSelection" id="cartGrid">
            @foreach($products as $product)
                <div class="productCard" 
                     data-name="{{ strtolower($product->Fname) }}" 
                     data-tags="{{ $product->Ftags ? strtolower($product->Ftags) : '' }}"
                     style="position: relative;">
                    <!-- Product Photo -->
                    <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="{{ $product->Fname }}" class="cart-product-img">
                    <!-- AR View Icon -->
                    @if($product->F3dModel)
                        <div class="ar-view-icon" onclick="openARView({{ $product->id }}, '{{ $product->F3dModel }}');" style="cursor: pointer;">
                            <i class="ar-icon">📱</i>
                            <span class="ar-text">View {{ $product->Fname }} in AR</span>
                        </div>
                    @endif
                    <!-- Product Name Link -->
                    <div class="productDes">
                        <a href="{{ route('product.details', ['id' => $product->id]) }}" class="product-name-link">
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
                    <!-- Remove from Cart Button -->
                    <form method="POST" action="{{ route('cart.remove', ['id' => $product->id]) }}" class="add-to-cart-form">
                        @csrf
                        <button type="submit" class="add-to-cart-btn" style="background:#dc3545;">
                            Remove
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
        
        <!-- Cart Summary Section -->
        <div class="cart-summary">
            @php $total = $products->sum('Fprice'); @endphp
            <div class="cart-total">
                <h3>Cart Total: RM {{ number_format($total, 2) }}</h3>
            </div>
            <div class="proceed-button-container">
                <form method="GET" action="{{ route('booking.appointment') }}">
                    <button type="submit" class="proceed-btn">
                        Proceed to Booking Appointment
                    </button>
                </form>
            </div>
        </div>
        
        <!-- See More Button -->
        <div class="see-more-container">
            <a href="{{ route('furniture') }}" class="see-more-btn">
                <span class="see-more-text">See More Products</span>
                <i class="see-more-icon">→</i>
            </a>
        </div>
    @else
        <h2 style="text-align:center; margin-bottom:32px;">Your Cart</h2>
        <div class="no-results" style="display:block;">
            <div class="no-results-content">
                <i class="no-results-icon">🛒</i>
                <h3>Your cart is empty</h3>
                <p>Add some furniture to your cart to see them here.</p>
                <a href="{{ route('furniture') }}" class="glow-link" style="margin-top: 20px; display: inline-block;">Browse Products</a>
            </div>
        </div>
    @endif
</div>
<script src="{{ asset('js/arView.js') }}"></script>
@endsection 