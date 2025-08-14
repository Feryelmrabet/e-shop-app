@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 
        class="eshop-title mb-5 text-center"
        style="
            font-family: 'Pacifico', cursive;
            font-size: 2.8rem;
            color: #b48a78;
            letter-spacing: 2px;
            background: linear-gradient(90deg, #e7b8a3 0%, #cfa18d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        "
    >
        Your Favorite Products
    </h1>

    @if($products->isEmpty())
        <div class="text-center mt-5">
            <p 
                style="
                    font-size: 1.5rem;
                    color: #6d4c41;
                    font-weight: 500;
                    margin-bottom: 20px;
                "
            >
                No favorite products yet.
            </p>
            <a href="{{ route('welcome') }}" class="btn btn-pink me-3" style="padding: 10px 20px; font-size: 1rem;">
                <i class="fas fa-shopping-bag"></i> Browse Products
            </a>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-pink" style="padding: 10px 20px; font-size: 1rem;">
                <i class="fas fa-shopping-cart"></i> Go to Cart
            </a>
        </div>
    @else
        <div class="row">
            @foreach($products as $product)
                @php
                    $favourites = session('favourites', []); // Retrieve favorites from session
                    $isFav = in_array($product->id, $favourites); // Check if the product is in favorites
                @endphp
                <div class="col-md-4 mb-4">
                    <div class="card product-card classy-card w-100 h-100" 
                         style="border-radius:18px; overflow:hidden; position:relative;" 
                         data-product='{{ json_encode([
                            "id" => $product->id,
                            "title" => $product->title,
                            "description" => $product->description,
                            "image_url" => asset("storage/".$product->image),
                            "autocad" => $product->autocad ?? null,
                            "price" => $product->price,
                            "quantity" => $product->quantity,
                            "isFav" => $isFav
                         ]) }}'>
                        {{-- Sale Badge --}}
                        @if($product->sale)
                            <span class="badge bg-danger text-white position-absolute" style="top:10px; left:10px; z-index:10;">Sale</span>
                        @endif

                        {{-- Product Image --}}
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="max-height:220px; object-fit:cover;" alt="{{ $product->title }}">

                        {{-- Product Details --}}
                        <div class="card-body text-center">
                            <h5 class="card-title" style="color:#b48a78; font-weight:700;">{{ $product->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                            <p class="mb-1"><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between align-items-center">
                                {{-- Add to Cart Button --}}
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-bottom:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-pink shadow-sm" {{ $product->quantity < 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>

                                {{-- Remove from Favorites Button --}}
                                <form action="{{ route('favourites.toggle', $product) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-pink mt-2" style="border-radius:50%; width:40px; height:40px;" title="Remove from Favorites">
                                        <i class="fas fa-heart" style="color:#ff6b81;"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content classy-card" style="max-width:420px; margin:auto; border-radius:24px; box-shadow:0 8px 40px rgba(44,62,80,0.18);">
        <div class="modal-header border-0" style="background:transparent;">
          <h3 class="modal-title w-100 text-center" id="productModalLabel" style="font-family:'Pacifico',cursive; font-size:2rem; color:#b48a78;"></h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body d-flex flex-column align-items-center p-4" style="text-align:center;">
          <img id="modalProductImage" src="" class="img-fluid mb-3" style="border-radius:18px; max-width:90%; max-height:220px;" />
          <p id="modalProductDescription" class="mb-3" style="font-size:1.15rem;"></p>
          <p><strong>Price:</strong> $<span id="modalProductPrice"></span></p>
          <p id="modalProductStock"></p>
          <form id="modalCartForm" method="POST" class="d-flex align-items-center gap-2 mb-3 w-100 justify-content-center">
              @csrf
              <input type="number" name="quantity" value="1" min="1" id="modalProductQuantity" class="form-control" style="width:80px;">
              <button type="submit" class="btn btn-pink" id="modalAddToCartBtn" style="min-width:140px;">
                  <i class="fas fa-shopping-cart"></i> Add to Cart
              </button>
          </form>
          <form id="modalFavForm" method="POST" style="display:inline;">
              @csrf
              <button type="submit"
                  class="btn rounded-circle border-0 shadow-sm"
                  id="modalFavBtn"
                  style="background: #f8f9fa; width:48px; height:48px; transition: background 0.2s;"
                  title="Add to Favorites">
                  <i class="fas fa-heart" id="modalFavIcon" style="color:#b48a78; font-size:1.6rem;"></i>
              </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  
  <script>
  document.querySelectorAll('.product-card').forEach(function(card) {
      card.addEventListener('click', function(e) {
          if (e.target.closest('form')) return;
          const product = JSON.parse(this.dataset.product);
  
          document.getElementById('productModalLabel').textContent = product.title;
          document.getElementById('modalProductImage').src = product.image_url;

          // Add a fallback for missing images
          document.getElementById('modalProductImage').onerror = function () {
              this.src = '/images/default-product.jpg'; 
          };

          document.getElementById('modalProductDescription').textContent = product.description;
          document.getElementById('modalProductPrice').textContent = product.price;
  
          // Stock info
          if (product.quantity < 1) {
              document.getElementById('modalProductStock').innerHTML = '<span class="badge bg-danger">Out of Stock</span>';
              document.getElementById('modalProductQuantity').style.display = 'none';
              document.getElementById('modalAddToCartBtn').disabled = true;
          } else {
              document.getElementById('modalProductStock').innerHTML = '<span class="badge bg-success">In Stock: ' + product.quantity + '</span>';
              document.getElementById('modalProductQuantity').style.display = '';
              document.getElementById('modalProductQuantity').max = product.quantity;
              document.getElementById('modalAddToCartBtn').disabled = false;
          }
  
          document.getElementById('modalCartForm').action = '/cart/add/' + product.id;
          document.getElementById('modalProductQuantity').value = 1;
  
          let favBtn = document.getElementById('modalFavBtn');
          let favIcon = document.getElementById('modalFavIcon');
          favBtn.style.background = product.isFav ? '#ffe6ea' : '#f8f9fa';
          favBtn.title = product.isFav ? 'Remove from Favorites' : 'Add to Favorites';
          favIcon.style.color = product.isFav ? '#ff6b81' : '#b48a78';
  
          document.getElementById('modalFavForm').action = '/favourites/toggle/' + product.id;
  
          // This is the correct way to show the modal in Bootstrap 5
          let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('productModal'));
          modal.show();
      });
  });
  </script>
  
  <script>
  function toggleFavourite(productId, btn) {
      fetch('/favourites/toggle/' + productId, {
          method: 'POST',
          headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json'
          }
      })
      .then(res => res.json())
      .then(data => {
          if(data.favourited) {
              btn.style.background = '#ffe6ea';
              btn.querySelector('i').style.color = '#ff6b81';
          } else {
              btn.style.background = '#f8f9fa';
              btn.querySelector('i').style.color = '#ccc';
          }
      });
  }
  </script>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
  .classy-card {
      background: linear-gradient(135deg, #fffaf6 60%, #f8f6f0 100%);
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(180, 138, 120, 0.10);
      transition: box-shadow 0.3s, transform 0.3s;
  }
  .classy-card:hover {
      box-shadow: 0 8px 32px rgba(180, 138, 120, 0.18);
      transform: translateY(-6px) scale(1.025);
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
  .modal-xl {
      max-width: 800px;
  }
  @media (max-width: 900px) {
      .modal-xl {
          max-width: 98vw;
      }
  }
  .modal-content {
      border-radius: 24px !important;
      box-shadow: 0 8px 40px rgba(44, 62, 80, 0.18);
      border: none;
      padding: 2.5rem 2rem 2rem 2rem;
      background: #fff;
      max-width: 500px;
      margin: auto;
  }
  @media (max-width: 600px) {
      .modal-content {
          padding: 1rem;
          max-width: 98vw;
      }
  }
  #productModal .modal-header {
      border-bottom: none;
      background: transparent;
      justify-content: center;
  }
  #productModal .modal-title {
      font-size: 2rem;
      font-weight: bold;
      color: #b48a78;
      text-align: center;
      width: 100%;
  }
  #productModal .modal-body {
      align-items: center;
      text-align: center;
  }
  #modalProductImage {
      border-radius: 18px;
      max-width: 90%;
      max-height: 260px;
      margin-bottom: 1.5rem;
  }
  #modalProductStock .badge {
      font-size: 1rem;
      margin-bottom: 1rem;
  }
  </style>
@endsection