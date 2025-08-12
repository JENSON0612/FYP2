<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://unpkg.com/tailwindcss@^1.0/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/layout.css')}}">
    <title>INTERFUDE - Admin</title>
</head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<body>
    <div class="nav">
        <div class="internalNav">
            <a href="{{ route('productManagement') }}">Product Management</a>
            <a href="{{ route('uploadProduct') }}">Upload Product</a>
            <a href="{{ route('appointments') }}">Appointments</a>
            <a href="{{ route('home') }}">View Website</a>
        </div>
        
        <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="admin-login-link">Logout</button>
        </form>
    </div>
     <div class="content">
        <div class="contentWrapper">
            @yield('content')
        </div>
     </div>
</body>
</html> 