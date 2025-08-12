@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
<link rel="stylesheet" href="{{ asset('css/bookingAppointment.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<div class="homeContainer2">
    <h2 class="page-title">Booking Appointment</h2>
    
    @if($products->count())
    <div class="productSelection" id="cartGrid">
        @foreach($products as $product)
            <div class="productCard">
                <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="{{ $product->Fname }}" class="cart-product-img">
                <form method="POST" action="{{ route('cart.remove', ['id' => $product->id]) }}" class="remove-from-cart-form">
                    @csrf
                    <button type="submit" class="remove-from-cart-btn" title="Remove from cart">Remove</button>
                </form>
                <div class="productDes">
                    <h3>{{ $product->Fname }}</h3>
                </div>
                @if($product->Ftags)
                    <div class="productTags">
                        @foreach(explode(',', $product->Ftags) as $tag)
                            <span class="productTag">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                @endif
                
                <!-- Product Dimensions -->
                @if($product->Fheight || $product->Flength || $product->Fwidth)
                    <div class="productDimensions">
                        <div class="dimension-item">
                            <span class="dimension-label">H:</span>
                            <span class="dimension-value">{{ $product->Fheight ? number_format($product->Fheight, 1) : 'N/A' }} cm</span>
                        </div>
                        <div class="dimension-item">
                            <span class="dimension-label">L:</span>
                            <span class="dimension-value">{{ $product->Flength ? number_format($product->Flength, 1) : 'N/A' }} cm</span>
                        </div>
                        <div class="dimension-item">
                            <span class="dimension-label">W:</span>
                            <span class="dimension-value">{{ $product->Fwidth ? number_format($product->Fwidth, 1) : 'N/A' }} cm</span>
                        </div>
                    </div>
                @endif
                
                <div class="productDes2">
                    <h4>RM {{ number_format($product->Fprice, 2) }}</h4>
                </div>
            </div>
        @endforeach
    </div>
    <div class="booking-container">
        <h3>Total Price: <span class="booking-total">RM {{ number_format($total, 2) }}</span></h3>
        <p class="appointment-note">Please select an appointment date to continue.</p>
        <form method="POST" action="{{ route('user.info') }}" class="booking-form">
            @csrf
            <div class="upload-form">
                <label for="appointment_date">Choose Appointment Date:</label>
                <input type="text" name="appointment_date" id="appointment_date" class="calendar-input" placeholder="Please choose a date" required readonly value="{{ old('appointment_date') }}">
                @error('appointment_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="add-to-cart-btn next-btn">Next: Fill in Your Info</button>
        </form>
    </div>  
    @else
    <div class="productSelection empty-cart-container" id="cartGrid">
        <div class="empty-cart-message">
            <i class="empty-cart-icon">🛒</i>
            <h3 class="empty-cart-title">Your cart is empty</h3>
            <p class="empty-cart-text">Add some furniture to your cart to book an appointment.</p>
            <a href="{{ route('furniture') }}" class="add-to-cart-btn empty-cart-link">Go to Furniture Page</a>
        </div>
    </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ asset('js/bookingAppointment.js') }}"></script>
@endsection 