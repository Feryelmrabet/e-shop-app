@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg p-4 classy-card">
                <div class="text-center mb-4">
                    <img id="payment-logo" src="https://cdn-icons-png.flaticon.com/512/196/196561.png" alt="Payment" style="width:80px;">
                    <h2 class="mt-3" style="font-family:'Poppins',cursive;">Checkout</h2>
                </div>
                <form method="POST" action="{{ route('orders.place') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label mb-2">Payment Method</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="mastercard" value="mastercard" checked>
                            <label class="form-check-label" for="mastercard">
                                <img src="https://cdn-icons-png.flaticon.com/512/196/196561.png" alt="MasterCard" style="width:28px;"> MasterCard
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="d17" value="d17">
                            <label class="form-check-label" for="d17">
                                <img src="https://cdn-icons-png.flaticon.com/512/179/179457.png" alt="D17" style="width:28px;"> D17 card
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                            <label class="form-check-label" for="paypal">
                                <img src="https://cdn-icons-png.flaticon.com/512/174/174861.png" alt="PayPal" style="width:28px;"> PayPal
                            </label>
                        </div>
                    </div>

                    <!-- MasterCard fields -->
                    <div id="mastercard-fields">
                        <div class="mb-3">
                            <label for="mcCardName" class="form-label">Cardholder Name</label>
                            <input type="text" class="form-control" id="mcCardName" name="mc_card_name">
                        </div>
                        <div class="mb-3">
                            <label for="mcCardNumber" class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="mcCardNumber" name="mc_card_number" maxlength="19" placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mcExpiry" class="form-label">Expiry Date</label>
                                <input type="text" class="form-control" id="mcExpiry" name="mc_expiry" placeholder="MM/YY">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mcCvc" class="form-label">Card Verification Code</label>
                                <input type="text" class="form-control" id="mcCvc" name="mc_cvc" maxlength="4">
                            </div>
                        </div>
                    </div>

                  
                    <div id="d17-fields" style="display:none;">
                        <div class="mb-3">
                            <label for="d17CardNumber" class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="d17CardNumber" name="d17_card_number" maxlength="19" placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="mb-3">
                            <label for="d17Email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="d17Email" name="d17_email" placeholder="your@email.com">
                        </div>
                        <div class="mb-3">
                            <label for="d17SecretCode" class="form-label">Secret Code</label>
                            <input type="password" class="form-control" id="d17SecretCode" name="d17_secret_code" maxlength="4" placeholder="4 digits">
                        </div>
                    </div>

                    <!-- PayPal fields -->
                    <div id="paypal-fields" style="display:none;">
                        <div class="mb-3">
                            <label for="paypalEmail" class="form-label">PayPal Email</label>
                            <input type="email" class="form-control" id="paypalEmail" name="paypal_email" placeholder="your@email.com">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-pink w-100 mt-3">Pay Now</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mastercardRadio = document.getElementById('mastercard');
    const d17Radio = document.getElementById('d17');
    const paypalRadio = document.getElementById('paypal');
    const mastercardFields = document.getElementById('mastercard-fields');
    const d17Fields = document.getElementById('d17-fields');
    const paypalFields = document.getElementById('paypal-fields');
    const paymentLogo = document.getElementById('payment-logo');

    function toggleFields() {
        if (mastercardRadio.checked) {
            mastercardFields.style.display = '';
            d17Fields.style.display = 'none';
            paypalFields.style.display = 'none';
            paymentLogo.src = "https://cdn-icons-png.flaticon.com/512/196/196561.png";
        } else if (d17Radio.checked) {
            mastercardFields.style.display = 'none';
            d17Fields.style.display = '';
            paypalFields.style.display = 'none';
            paymentLogo.src = "https://cdn-icons-png.flaticon.com/512/179/179457.png";
        } else if (paypalRadio.checked) {
            mastercardFields.style.display = 'none';
            d17Fields.style.display = 'none';
            paypalFields.style.display = '';
            paymentLogo.src = "https://cdn-icons-png.flaticon.com/512/174/174861.png";
        }
    }

    mastercardRadio.addEventListener('change', toggleFields);
    d17Radio.addEventListener('change', toggleFields);
    paypalRadio.addEventListener('change', toggleFields);

    // Initialize on page load
    toggleFields();
});
</script>
@endsection