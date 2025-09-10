@extends('layout.front') {{-- Ensure this extends your main layout file --}}

@section('title', 'Shopping Cart')

@section('content')
<main>
    <!-- Cart Area Start-->
    <section class="cart-area pt-100 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-12">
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

                    <form action="{{ route('cart.update') }}" method="post">
                        @csrf
                        {{-- IMPORTANT: This form for updating quantities should ONLY use method="post" and NOT @method('DELETE') --}}
                        <div class="table-content table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="product-thumbnail">Images</th>
                                        <th class="cart-product-name">Product</th>
                                        <th class="product-price">Unit Price</th>
                                        <th class="product-quantity">Quantity</th>
                                        <th class="product-subtotal">Total</th>
                                        <th class="product-remove">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($cartItems as $item)
                                    <tr>
                                        <td class="product-thumbnail">
                                            <a href="{{ route('shop.product_details', $item->product_id) }}">
                                                @if ($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ htmlspecialchars($item->product_name) }}">
                                                @else
                                                {{-- Corrected placeholder image URL --}}
                                                <img src="https://placehold.co/80x80/cccccc/333333?text=No+Image" alt="No Image">
                                                @endif
                                            </a>
                                        </td>
                                        <td class="product-name">
                                            <a href="{{ route('shop.product_details', $item->product_id) }}">
                                                {{ htmlspecialchars($item->product_name) }}
                                            </a>
                                            <br>
                                            <small>Size: {{ htmlspecialchars($item->size) }}</small>
                                            <br>
                                            {{-- Access product_id from the product relationship, with a check --}}
                                            <small>Code: {{ htmlspecialchars($item->product->product_id ?? 'N/A') }}</small>
                                        </td>
                                        <td class="product-price">
                                            <span class="amount">${{ number_format($item->price, 2) }}</span>
                                        </td>
                                        <td class="product-quantity">
                                            <div class="cart-plus-minus">
                                                <button type="button" class="qtybutton minus">-</button>
                                                <input type="text" name="quantity[{{ $item->id }}]" value="{{ $item->quantity }}" class="qty-input">
                                                <button type="button" class="qtybutton plus">+</button>
                                            </div>
                                        </td>
                                        <td class="product-subtotal">
                                            <span class="amount">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                        </td>
                                        <td class="product-remove">
                                            {{-- This form correctly targets cart.remove with DELETE method --}}
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline delete-cart-item">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:none; border:none; padding:0; cursor:pointer;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="product-remove">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:none; border:none; padding:0; cursor:pointer;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Your cart is empty</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="coupon-all">
                                    <div class="coupon">
                                        <input id="coupon_code" class="input-text" name="coupon_code" value=""
                                            placeholder="Coupon code" type="text">
                                        <button class="os-btn os-btn-black" name="apply_coupon" type="submit">Apply
                                            coupon</button>
                                    </div>
                                    <div class="coupon2">
                                        <button class="os-btn os-btn-black" name="update_cart" type="submit">Update cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 ml-auto">
                                <div class="cart-page-total">
                                    <h2>Cart totals</h2>
                                    <ul class="mb-20">
                                        <li>Subtotal <span>${{ number_format($subtotal, 2) }}</span></li>
                                        <li>Total <span>${{ number_format($subtotal, 2) }}</span></li>
                                    </ul>
                                    <a class="os-btn" href="{{ route('checkout.index') }}">Proceed to checkout</a> {{-- Replace # with actual checkout route --}}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- Cart Area End-->
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quantity Plus/Minus functionality
        document.querySelectorAll('.cart-plus-minus').forEach(function(wrapper) {
            const quantityInput = wrapper.querySelector('.qty-input');
            const minusButton = wrapper.querySelector('.qtybutton.minus');
            const plusButton = wrapper.querySelector('.qtybutton.plus');

            minusButton.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });

            plusButton.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                quantityInput.value = currentValue + 1;
            });

            quantityInput.addEventListener('change', function() {
                let value = parseInt(this.value);
                if (isNaN(value) || value < 1) {
                    this.value = 1;
                }
            });
        });

        // Delete cart item with AJAX
        document.querySelectorAll('.delete-cart-item').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const itemId = this.getAttribute('data-id');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to remove this item from your cart?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(this.href, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            if (response.redirected) {
                                window.location.href = response.url;
                            }
                        })
                        .catch(error => console.error('Error:', error));
                    }
                });
            });
        });
    });
</script>
@endpush