{{-- filepath: resources/views/cart/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1 class="cart-title mb-4 text-center"
            style="
                font-family: 'Pacifico', cursive;
                font-size: 2.5rem;
                color: #b48a78;
                letter-spacing: 2px;
                background: linear-gradient(90deg, #e7b8a3 0%, #cfa18d 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            "
        >
            <i class="fas fa-shopping-cart me-2"></i> Your Cart
        </h1>

        @if(session('success'))
            <div id="success-alert" style="
                position: fixed;
                top: 30px;
                right: 30px;
                z-index: 1050;
                background: #e6ffed;
                color: #207544;
                border: 1px solid #b7ebc6;
                border-radius: 8px;
                padding: 14px 24px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.07);
                font-size: 1rem;
                font-weight: 500;
                min-width: 200px;
                text-align: center;
                transition: opacity 0.3s;
            ">
                <span style="margin-right:8px;">&#10003;</span>
                {{ session('success') }}
            </div>
            <script>
                setTimeout(function() {
                    let alert = document.getElementById('success-alert');
                    if(alert) alert.style.opacity = '0';
                    setTimeout(function() {
                        if(alert) alert.style.display = 'none';
                    }, 300);
                }, 1800);
            </script>
        @endif

        @if(empty($cart))
            <p class="text-center mt-5">Your cart is empty.</p>
        @else
            <div class="d-flex justify-content-center mb-4">
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button class="cart-btn cart-btn-danger px-4 py-2" type="submit">
                        <i class="fas fa-trash-alt me-1"></i> Clear Cart
                    </button>
                </form>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <div class="table-responsive classy-table-wrapper mx-auto" style="border-radius:18px; box-shadow:0 4px 24px rgba(180,138,120,0.10); background: #fffaf6; max-width: 1400px;">
                        <table class="table table-borderless align-middle text-center mb-0" style="border-radius:18px; min-width:1100px;">
                            <thead style="background:linear-gradient(90deg, #e7b8a3 0%, #cfa18d 100%); color:#fff;">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach($cart as $item)
                                    @php $total = $item['price'] * $item['quantity']; $grandTotal += $total; @endphp
                                    <tr style="background: #fff;">
                                        <td style="font-weight:600; color:#b48a78;">{{ $item['name'] }}</td>
                                        <td>${{ number_format($item['price'], 2) }}</td>
                                        <td>
                                            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                                @csrf
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control simple-input" style="width:60px; border-radius:8px;">
                                                <button type="submit" class="cart-btn" title="Update">
                                                    <i class="fas fa-sync-alt"></i>Update
                                                </button>
                                            </form>
                                        </td>
                                        <td style="font-weight:600;">${{ number_format($total, 2) }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="cart-btn cart-btn-danger" title="Remove">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-4">
                        <h3 style="font-family:'Pacifico',cursive; color:#b48a78; font-size:2.3rem;">
                            Total: ${{ number_format($grandTotal, 2) }}
                        </h3>
                        <a href="{{ route('checkout') }}" class="btn btn-success mt-3">
                            <i class="fas fa-credit-card me-2"></i> Go to Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <footer class="footer-fixed text-center py-3" style="background:#7a5a4a; color:#fff; position:fixed; left:0; bottom:0; width:100%; z-index:999;">
        &copy; {{ date('Y') }} eShop. All rights reserved.
    </footer>

    <style>
    .simple-btn {
        border-radius: 14px !important;
        box-shadow: none !important;
        font-weight: 500;
        font-size: 1.08rem;
        transition: background 0.2s, color 0.2s, border 0.2s;
    }
    .simple-btn:active, .simple-btn:focus {
        outline: none !important;
        box-shadow: 0 2px 8px rgba(180,138,120,0.10) !important;
    }
    .simple-input:focus {
        border-color: #b48a78;
        box-shadow: 0 0 0 0.1rem rgba(180,138,120,0.10);
    }
    .classy-table-wrapper {
        overflow-x: auto;
        margin-bottom: 0;
    }
    .table th, .table td {
        vertical-align: middle !important;
    }
    @media (max-width: 1400px) {
        .classy-table-wrapper {
            max-width: 98vw !important;
        }
        .table {
            min-width: 700px !important;
        }
    }
    .footer-fixed {
        position: fixed;
        left: 0;
        bottom: 0;
        width: 100%;
        z-index: 999;
        background: #7a5a4a;
        color: #fff;
    }
    .cart-btn {
        border-radius: 10px !important;
        font-weight: 500;
        font-size: 1rem;
        padding: 0.35em 1.2em;
        border: 1.5px solid #b48a78;
        background: #fff;
        color: #b48a78;
        transition: background 0.18s, color 0.18s, border 0.18s;
        box-shadow: none !important;
    }
    .cart-btn:hover, .cart-btn:focus {
        background: #f7e8e1;
        color: #a06c4e;
        border-color: #a06c4e;
    }
    .cart-btn-danger {
        color: #e74c3c;
        border-color: #e74c3c;
        background: #fff;
    }
    .cart-btn-danger:hover, .cart-btn-danger:focus {
        background: #ffeaea;
        color: #b71c1c;
        border-color: #b71c1c;
    }
    .cart-btn-success {
        background: #21a366;
        color: #fff;
        border: none;
        font-size: 1.15rem;
        padding: 0.7em 2.5em;
        border-radius: 16px !important;
        box-shadow: 0 2px 8px rgba(33,163,102,0.08);
        transition: background 0.18s;
    }
    .cart-btn-success:hover, .cart-btn-success:focus {
        background: #18804a;
        color: #fff;
    }
    </style>
@endsection
