<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'eShop') }}</title>
    
    <link href="https://fonts.bunny.net/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #f8f6f0 0%, #e9e4e0 100%);
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: #fff8f0 !important;
            box-shadow: 0 2px 8px rgba(80, 60, 40, 0.07);
        }
        .navbar-brand span, .navbar-brand i {
            color: #b48a78 !important; /* Vantage/classy brown */
        }
        .nav-link, .dropdown-item {
            color: #6d4c41 !important; /* Deep brown */
            font-weight: 500;
        }
        .nav-link.active, .nav-link:hover, .dropdown-item:hover {
            color: #d7b899 !important; /* Soft gold */
        }
        .btn-pink {
            background: linear-gradient(90deg, #e7b8a3 0%, #cfa18d 100%);
            color: #fff !important;
            border: none;
            box-shadow: 0 2px 8px rgba(180, 138, 120, 0.10);
            transition: background 0.3s;
        }
        .btn-pink:hover {
            background: linear-gradient(90deg, #cfa18d 0%, #e7b8a3 100%);
            color: #fff !important;
        }
        .btn-outline-pink {
            background: transparent;
            color: #b48a78 !important;
            border: 2px solid #b48a78;
            transition: background 0.3s, color 0.3s;
        }
        .btn-outline-pink:hover {
            background: #b48a78;
            color: #fff !important;
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(180, 138, 120, 0.10);
            background: linear-gradient(135deg, #fffaf6 60%, #f8f6f0 100%);
            transition: box-shadow 0.3s;
        }
        .card:hover {
            box-shadow: 0 8px 32px rgba(180, 138, 120, 0.18);
        }
        .card-title {
            color: #6d4c41;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .card-text {
            color: #8d674a;
        }
        .badge-danger, .bg-danger {
            background: #b48a78 !important;
        }
        footer.bg-dark {
            background: #6d4c41 !important;
            color: #e9e4e0 !important;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    <span style="font-family: 'Pacifico', cursive; font-size: 2rem; letter-spacing: 2px;">
                        <i class="fas fa-gem" style="color:#b48a78;"></i> eShop
                    </span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <!-- search -->
                    <form class="d-flex nav-search mx-3" action="{{ route('products.index') }}" method="GET" style="position:relative;">
                        <input 
                       class="form-control me-2" 
                            type="search" 
                            name="query"
                            value="{{ request('query') }}"
                            placeholder="Search products..." 
                            aria-label="Search"
                            style="padding-right: 40px; border-radius: 12px;"
                        >
                        <button 
                            class="btn btn-pink" 
                            type="submit" 
                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; padding: 0;"
                            title="Search"
                        >
                            <i class="fas fa-search"></i>
                        </button>
                    </form>

                  
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Categories
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                                @foreach(\App\Models\Category::all() as $category)
                                    <li>
                                        <a class="dropdown-item" href="{{ route('products.category', $category->id) }}">
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                🛒 Cart
                                @php $cart = session('cart', []); $count = collect($cart)->sum('quantity'); @endphp
                                @if($count > 0)
                                    <span class="badge badge-danger">{{ $count }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('favourites.index') }}">
                                <i class="fas fa-heart mr-1" style="color:#ff6b81;"></i>
                                Favorite List
                            </a>
                        </li>
                    </ul>

                    <!-- Auth Links -->
                    <div class="auth-links ms-auto d-flex align-items-center">
                        @auth
                            
                            
                            <form method="POST" action="{{ route('logout') }}" class="ms-2">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-pink">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-pink ms-2">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
        @yield('content')

    </div>
    <footer class="footer-fixed text-center py-3" style="background:#7a5a4a; color:#fff; position:fixed; left:0; bottom:0; width:100%; z-index:999;">
        &copy; {{ date('Y') }} eShop. All rights reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>