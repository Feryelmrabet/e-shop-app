@extends('layouts.app')

@section('content')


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

<h1 class="mb-4">
    @if(request('query'))
        <span class="search-results-header">
            Search Results for "<span class="search-query">{{ request('query') }}</span>"
            @if($products->isEmpty())
                <span class="no-results">- No products found</span>
            @endif
        </span>
    @else
        <span class="all-products-header">Our Products</span>
        @if($products->isEmpty())
            <div class="alert alert-info mt-3">No products available in this category</div>
        @endif
    @endif
</h1>
   
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4 col-lg-3 ms-5">
                <div class="card classy-card h-100 product-card" 
                 style="min-height: 420px; cursor:pointer;"
                     data-product="{{ json_encode([
                         'id' => $product->id,
                         'title' => $product->title,
                         'description' => $product->description,
                         'price' => $product->price,
                         'image_url' => asset('storage/' . $product->image),
                         'quantity' => $product->quantity,
                         'isFav' => $product->is_favorited_by_user ?? false
                     ]) }}">
                    <img src="{{ $product->image_url }}" 
                         class="card-img-top" 
                         alt="{{ $product->title }}"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->title }}</h5>
                        <p class="card-text text-muted">
                            {{ Str::limit($product->description, 50) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-pink">${{ $product->price }}</span>
                        
                        </div>
                        <div class="card-footer bg-white border-0 d-flex align-items-center justify-content-between">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-bottom:0;">
                                @csrf
                                <button type="submit" class="btn btn-pink shadow-sm" {{ $product->quantity < 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                            <form action="{{ route('favourites.toggle', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit"
                                    class="btn rounded-circle border-0 shadow-sm"
                                    style="background: {{ ($product->is_favorited_by_user ?? false) ? '#ffe6ea' : '#f8f9fa' }}; width:42px; height:42px; transition: background 0.2s;"
                                    title="{{ ($product->is_favorited_by_user ?? false) ? 'Remove from Favorites' : 'Add to Favorites' }}">
                                    <i class="fas fa-heart"
                                       style="color:{{ ($product->is_favorited_by_user ?? false) ? '#ff6b81' : '#b48a78' }}; font-size:1.3rem;"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No products found matching your criteria.</div>
            </div>
        @endforelse
    </div>
   
    <div class="mt-4">
        {{ $products->links() }}
    </div>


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
        document.getElementById('modalProductDescription').textContent = product.description;
        document.getElementById('modalProductPrice').textContent = product.price;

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

.search-form .input-group {
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(180, 138, 120, 0.10);
}

.search-form .form-control {
    border: none;
    padding: 12px 20px;
    background: #fffaf6;
}

.search-form .btn-pink {
    border-radius: 0 24px 24px 0;
    padding: 0 25px;
    min-width: auto;
    box-shadow: none;
}

.search-form .btn-pink:hover {
    background: linear-gradient(90deg, #cfa18d 0%, #e7b8a3 100%);
}

</style>


@endsection