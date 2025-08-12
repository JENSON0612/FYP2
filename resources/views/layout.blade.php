<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://unpkg.com/tailwindcss@^1.0/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/layout.css')}}">
    @if(request()->routeIs('ai.auto.design'))
        <link rel="stylesheet" href="{{asset('css/ai-auto-design.css')}}">
    @endif
    <title>INTERFUDE</title>
</head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<body>
    <div class="nav">
        <div class="internalNav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('furniture') }}">Furniture</a>
            <a href="{{ route('ai.auto.design') }}">AI Design</a>
            <a href="{{ route('about.us') }}">About Us</a>
            <a href="{{ route('cart.show') }}">Cart</a>
        </div>
        
        @if(!session('admin_logged_in'))
            <a href="{{ route('admin.login.show') }}" class="admin-login-link"> Admin Login</a>
        @else
            <a href="{{ route('productManagement') }}" class="admin-login-link"> Admin Login</a>
        @endif
    </div>
     <div class="content">
        <div class="contentWrapper">
            @yield('content')
        </div>
     </div>
</body>
</html>