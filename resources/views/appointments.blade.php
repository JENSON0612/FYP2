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
        <h1>Appointment Management</h1>
        <p class="admin-status">Welcome, Admin! You are logged in as: <strong>{{ session('admin_username') }}</strong></p>
    </div>
    
    <table class="product-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Appointment Date</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Products</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $index => $appointment)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $appointment->user_name }}</td>
                <td>{{ $appointment->user_phone }}</td>
                <td>{{ $appointment->user_email }}</td>
                <td>{{ $appointment->appointment_date->format('d/m/Y') }}</td>
                <td>RM {{ number_format($appointment->total_price, 2) }}</td>
                <td>
                    <div class="status-container">
                        <span class="status-badge status-{{ $appointment->status }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                            <div class="status-dropdown">
                             <button class="status-toggle" onclick="toggleStatusDropdown({{ $appointment->id }})" title="Change Status">
                                 <i class="fas fa-chevron-down"></i>
                             </button>
                            <div class="status-options" id="status-options-{{ $appointment->id }}">
                                <form method="POST" action="{{ route('appointments.update-status', $appointment->id) }}" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="status-option {{ $appointment->status === 'pending' ? 'active' : '' }}">Pending</button>
                                </form>
                                <form method="POST" action="{{ route('appointments.update-status', $appointment->id) }}" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="status-option {{ $appointment->status === 'confirmed' ? 'active' : '' }}">Confirmed</button>
                                </form>
                                <form method="POST" action="{{ route('appointments.update-status', $appointment->id) }}" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="status-option {{ $appointment->status === 'completed' ? 'active' : '' }}">Completed</button>
                                </form>
                                <form method="POST" action="{{ route('appointments.update-status', $appointment->id) }}" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="status-option {{ $appointment->status === 'cancelled' ? 'active' : '' }}">Cancelled</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    @if(is_array($appointment->products_data))
                        @foreach(array_slice($appointment->products_data, 0, 3) as $product)
                            <div class="product-item">
                                <img src="{{ asset('Fimage/' . explode('|', $product['Fimage'])[0]) }}" alt="{{ $product['Fname'] }}" width="30" height="30">
                                <span>{{ $product['Fname'] }}</span>
                            </div>
                        @endforeach
                        @if(count($appointment->products_data) > 3)
                            <div class="more-products">+{{ count($appointment->products_data) - 3 }} more</div>
                        @endif
                    @endif
                </td>
                <td>{{ $appointment->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
function toggleStatusDropdown(appointmentId) {
    console.log('Toggling dropdown for appointment:', appointmentId);
    const dropdown = document.getElementById(`status-options-${appointmentId}`);
    const button = event.target.closest('.status-toggle');
    
    if (!dropdown) {
        console.error('Dropdown not found for appointment:', appointmentId);
        return;
    }
    
    const allDropdowns = document.querySelectorAll('.status-options');
    
    allDropdowns.forEach(d => {
        if (d.id !== `status-options-${appointmentId}`) {
            d.classList.remove('show');
        }
    });
    
    if (dropdown.classList.contains('show')) {
        dropdown.classList.remove('show');
    } else {
        const rect = button.getBoundingClientRect();
        dropdown.style.top = (rect.bottom + 5) + 'px';
        dropdown.style.left = rect.left + 'px';
        dropdown.classList.add('show');
    }
    
    console.log('Dropdown show state:', dropdown.classList.contains('show'));
}

document.addEventListener('click', function(event) {
    if (!event.target.closest('.status-dropdown')) {
        document.querySelectorAll('.status-options').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    console.log('Appointments page loaded');
    const dropdowns = document.querySelectorAll('.status-options');
    console.log('Found dropdowns:', dropdowns.length);
    
    const buttons = document.querySelectorAll('.status-toggle');
    console.log('Found buttons:', buttons.length);
    
    buttons.forEach((button, index) => {
        console.log(`Button ${index}:`, button);
        button.addEventListener('click', function(e) {
            console.log('Button clicked!', e.target);
        });
    });
});
</script>
@endsection 