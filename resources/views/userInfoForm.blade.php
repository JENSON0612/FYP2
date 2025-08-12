@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
<link rel="stylesheet" href="{{ asset('css/userInfoForm.css') }}">
<div class="homeContainer2">
    <h2 class="page-title">Your Information</h2>
    
    <div class="productSelection" id="cartGrid">
        @foreach($products as $product)
            <div class="productCard">
                <img src="{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="{{ $product->Fname }}" class="cart-product-img">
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
                <div class="productDes2">
                    <h4>RM {{ number_format($product->Fprice, 2) }}</h4>
                </div>
            </div>
        @endforeach
    </div>
    <div class="user-info-container">
        <h3>Total Price: <span class="user-info-total">RM {{ number_format($total, 2) }}</span></h3>
        <p class="required-fields-note">All fields below are required to complete your booking.</p>
        <form method="POST" action="{{ route('agreement.pdf') }}" class="user-info-form">
            @csrf
            <input type="hidden" name="appointment_date" value="{{ $appointmentDate }}">
            <div class="upload-form">
                <label for="user_name">Name:</label>
                <input type="text" name="user_name" id="user_name" required placeholder="Enter your full name" value="{{ old('user_name') }}">
                @error('user_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="upload-form">
                <label for="user_phone">Phone Number:</label>
                <input type="tel" name="user_phone" id="user_phone" required placeholder="Enter your phone number" value="{{ old('user_phone') }}">
                @error('user_phone')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="upload-form">
                <label for="user_address">Address:</label>
                <input type="text" name="user_address" id="user_address" required placeholder="Enter your complete address" value="{{ old('user_address') }}">
                @error('user_address')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="upload-form">
                <label for="user_email">Email:</label>
                <input type="email" name="user_email" id="user_email" required placeholder="Enter your email address" value="{{ old('user_email') }}">
                @error('user_email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="add-to-cart-btn confirm-btn">Confirm & Generate Agreement PDF</button>
        </form>
    </div>
</div>
@endsection 