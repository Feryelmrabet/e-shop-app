{{-- filepath: c:\laravel\shoppingApp\resources\views\partials\product-modal.blade.php --}}
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Product Title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="modalProductImage" src="" alt="Product Image" class="img-fluid mb-3">
                <p id="modalProductDescription"></p>
                <p><strong>Price:</strong> $<span id="modalProductPrice"></span></p>
                <p id="modalProductStock"></p>
                <form id="modalCartForm" method="POST">
                    @csrf
                    <div class="mb-3" id="modalProductQuantity">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1">
                    </div>
                    <button type="submit" id="modalAddToCartBtn" class="btn btn-pink">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</div>