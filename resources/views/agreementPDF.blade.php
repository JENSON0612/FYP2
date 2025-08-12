<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Agreement</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; }
        h1, h2, h3 { color: #007bff; }
        .section { margin-bottom: 24px; }
        .info-table, .product-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .info-table td { padding: 6px 12px; }
        .product-table th, .product-table td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        .product-table th { background: #f5f5f5; }
        .total-row td { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <h1>Booking Agreement</h1>
    <div class="section">
        <h2>Customer Information</h2>
        <table class="info-table">
            <tr><td><strong>Name:</strong></td><td>{{ $userName }}</td></tr>
            <tr><td><strong>Phone:</strong></td><td>{{ $userPhone }}</td></tr>
            <tr><td><strong>Address:</strong></td><td>{{ $userAddress }}</td></tr>
            <tr><td><strong>Email:</strong></td><td>{{ $userEmail }}</td></tr>
        </table>
    </div>
    <div class="section">
        <h2>Appointment Details</h2>
        <table class="info-table">
            <tr><td><strong>Date:</strong></td><td>{{ $appointmentDate }}</td></tr>
        </table>
    </div>
    <div class="section">
        <h2>Furniture List</h2>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Dimensions (cm)</th>
                    <th>Tags</th>
                    <th>Price (RM)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td><img src="{{ public_path('Fimage/' . explode('|', $product->Fimage)[0]) }}" alt="" style="width:60px;height:60px;object-fit:cover;"></td>
                    <td>{{ $product->Fname }}</td>
                    <td>
                        @if($product->Fheight || $product->Flength || $product->Fwidth)
                            <strong>H:</strong> {{ $product->Fheight ? number_format($product->Fheight, 1) : 'N/A' }} cm<br>
                            <strong>L:</strong> {{ $product->Flength ? number_format($product->Flength, 1) : 'N/A' }} cm<br>
                            <strong>W:</strong> {{ $product->Fwidth ? number_format($product->Fwidth, 1) : 'N/A' }} cm
                        @else
                            Dimensions not specified
                        @endif
                    </td>
                    <td>
                        @if($product->Ftags)
                            @foreach(explode(',', $product->Ftags) as $tag)
                                <span>{{ trim($tag) }}</span>@if(!$loop->last), @endif
                            @endforeach
                        @else
                            No tags
                        @endif
                    </td>
                    <td>{{ number_format($product->Fprice, 2) }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="4" style="text-align:right;">Total</td>
                    <td>RM {{ number_format($total, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="section">
        <h3>Agreement</h3>
        <p>By signing this agreement, you confirm your booking and agree to the terms and conditions of the service.</p>
    </div>
</body>
</html> 