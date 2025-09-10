@extends('layout.front') {{-- Ensure this extends your main layout file --}}

@section('title', 'Checkout')

@section('content')
<main>
    <!-- coupon-area start -->
    <section class="coupon-area pt-100 pb-30">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="coupon-accordion text-center">
                        <h3>Pcluxe Collections <span><a href="{{ route('shop.index') }}">Continue Shopping</a></span></h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- checkout-area start -->
    <section class="checkout-area pb-70">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="post" id="checkout-form">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="checkbox-form">
                            <h3>Billing Details</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Email Address <span class="required">*</span></label>
                                        <input type="email" name="email" value="{{ old('email') }}" required />
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>First Name <span class="required">*</span></label>
                                        <input type="text" name="first_name" value="{{ old('first_name') }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>Last Name <span class="required">*</span></label>
                                        <input type="text" name="last_name" value="{{ old('last_name') }}" required />
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Address <span class="required">*</span></label>
                                        <input type="text" name="address" placeholder="Street address" value="{{ old('address') }}" required />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <input type="text" name="address2" placeholder="Apartment, suite, unit etc. (optional)" value="{{ old('address2') }}" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Town / City <span class="required">*</span></label>
                                        <input type="text" name="city" placeholder="Town / City" value="{{ old('city') }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>State / County <span class="required">*</span></label>
                                        <input type="text" name="state" value="{{ old('state') }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>Postcode / Zip <span class="required">*</span></label>
                                        <input type="text" name="postcode" placeholder="Postcode / Zip" value="{{ old('postcode') }}" required />
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Phone <span class="required">*</span></label>
                                        <input type="tel" name="phone" value="{{ old('phone') }}" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="your-order mb-30">
                            <h3>Your order</h3>
                            <div class="your-order-table table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="product-name">Product</th>
                                            <th class="product-total">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($cartItems as $item)
                                            <tr class="cart_item">
                                                <td class="product-name">
                                                    {{ htmlspecialchars($item->product_name) }}
                                                    <strong class="product-quantity"> × {{ $item->quantity }}</strong>
                                                    <br>
                                                    <small>Size: {{ htmlspecialchars($item->size) }}</small>
                                                </td>
                                                <td class="product-total">
                                                    <span class="amount">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">No items in cart.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr class="order-total">
                                            <th>Order Total</th>
                                            <td><strong><span class="amount">${{ number_format($total, 2) }}</span></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="payment-method">
                                <div class="accordion" id="accordionPayment">
                                    <div class="card">
                                        <div class="card-header" id="headingGooglePay">
                                            <h5 class="mb-0">
                                                <button class="btn-link" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseGooglePay" aria-expanded="true"
                                                    aria-controls="collapseGooglePay">
                                                    Google Pay
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapseGooglePay" class="collapse show" aria-labelledby="headingGooglePay"
                                            data-bs-parent="#accordionPayment">
                                            <div class="card-body">
                                                <input type="radio" name="payment_method" value="google_pay" checked required id="google_pay_radio" />
                                                <label for="google_pay_radio">Pay securely with your Google Pay account</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="headingPaystack">
                                            <h5 class="mb-0">
                                                <button class="btn-link collapsed" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapsePaystack" aria-expanded="false"
                                                    aria-controls="collapsePaystack">
                                                    Paystack
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapsePaystack" class="collapse" aria-labelledby="headingPaystack"
                                            data-bs-parent="#accordionPayment">
                                            <div class="card-body">
                                                <input type="radio" name="payment_method" value="paystack" required id="paystack_radio" />
                                                <label for="paystack_radio">Pay securely with Paystack</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="headingApplePay">
                                            <h5 class="mb-0">
                                                <button class="btn-link collapsed" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseApplePay" aria-expanded="false"
                                                    aria-controls="collapseApplePay">
                                                    Apple Pay
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapseApplePay" class="collapse" aria-labelledby="headingApplePay"
                                            data-bs-parent="#accordionPayment">
                                            <div class="card-body">
                                                <input type="radio" name="payment_method" value="apple_pay" required id="apple_pay_radio" />
                                                <label for="apple_pay_radio">Pay securely with Apple Pay</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="order-button-payment mt-20">
                                    <button type="submit" class="os-btn os-btn-black">Place order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
    // This script is specific to the checkout page, if any custom JS is needed.
    // For now, it's empty as the main logic is handled by Laravel and Bootstrap.
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure only one payment method can be selected at a time
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Collapse all other accordion items
                document.querySelectorAll('.accordion .collapse.show').forEach(collapse => {
                    if (collapse.id !== this.closest('.collapse').id) {
                        new bootstrap.Collapse(collapse, { toggle: false }).hide();
                    }
                });
                // Ensure the selected radio button's accordion is open
                new bootstrap.Collapse(this.closest('.collapse'), { toggle: false }).show();
            });
        });
    });
</script>
@endpush
