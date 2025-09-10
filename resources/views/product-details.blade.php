@extends('layout.front') {{-- Changed to extend 'front' --}}

@section('title', $product->product_name)

@section('content')
<main>
    <!-- shop details area start -->
    <section class="shop__area pb-65">
        <div class="shop__top grey-bg-6 pt-100 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="product__modal-box">
                            <div class="product__modal-img product__thumb w-img">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ htmlspecialchars($product->product_name) }}">
                                @else
                                    <img src="https://placehold.co/500x500/cccccc/333333?text=No+Image" alt="No Image">
                                @endif
                                @if($product->type == 'latest update')
                                <div class="product__sale">
                                    <span class="new">new</span>
                                </div>
                                @elseif($product->type == 'top product')
                                <div class="product__sale">
                                    <span class="percent">-20%</span> {{-- Assuming a 20% discount for top products --}}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="product__modal-content product__modal-content-2">
                            <h4>{{ htmlspecialchars($product->product_name) }}</h4>
                            <div class="rating rating-shop mb-15">
                                <ul>
                                    {{-- Static stars for demonstration. You can implement dynamic rating here --}}
                                    <li><span><i class="fas fa-star"></i></span></li>
                                    <li><span><i class="fas fa-star"></i></span></li>
                                    <li><span><i class="fas fa-star"></i></span></li>
                                    <li><span><i class="fas fa-star"></i></span></li>
                                    <li><span><i class="fas fa-star"></i></span></li>
                                </ul>
                                <span class="rating-no ml-10 rating-left">
                                    Top Quality
                                </span>
                            </div>
                            <div class="product__price-2 mb-25">
                                <span>${{ number_format($product->price, 2) }}</span>
                                @if($product->type == 'top product')
                                <span class="old-price">${{ number_format($product->price * 1.2, 2) }}</span>
                                @endif
                            </div>
                            <div class="product__modal-des mb-30">
                                <p>{{ htmlspecialchars($product->description) }}</p>
                            </div>
                            <div class="product__modal-form mb-30">
                                <form action="{{ route('cart.add') }}" method="POST"> {{-- Updated action to cart.add route --}}
                                    @csrf {{-- Add CSRF token for security --}}
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="product__modal-input size mb-20">
                                        <label>Size <i class="fas fa-star-of-life"></i></label>
                                        <select name="size" {{ $product->size ? 'required' : '' }} required> {{-- Make required only if product has a size --}}
                                            <option value="">- Please select -</option>
                                            @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $s)
                                                <option value="{{ $s }}" {{ ($product->size == $s || old('size') == $s) ? 'selected' : '' }}>{{ $s }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="product__modal-required mb-5">
                                        <span>Required Fields *</span>
                                    </div>
                                    <div class="pro-quan-area d-sm-flex align-items-center">
                                        <div class="product-quantity-title">
                                            <label>Quantity</label>
                                        </div>
                                        <div class="product-quantity mr-20 mb-20">
                                            <div class="cart-plus-minus">
                                                <button type="button" class="qtybutton minus">-</button>
                                                <input type="text" name="quantity" value="1" />
                                                <button type="button" class="qtybutton plus">+</button>
                                            </div>
                                        </div>
                                        <div class="pro-cart-btn">
                                            <button type="submit" class="add-cart-btn mb-20">+ Add to Cart</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="product__tag mb-25">
                                <span>Category:</span>
                                <span><a href="{{ route('shop.index', ['category' => $product->category]) }}">{{ $product->category }}</a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="shop__bottom">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="product__details-tab">
                            <div class="product__details-tab-nav text-center mb-45">
                                <nav>
                                    <div class="nav nav-tabs justify-content-start justify-content-sm-center" id="pro-details" role="tablist">
                                        <a class="nav-item nav-link active" id="des-tab" data-bs-toggle="tab" href="#des" role="tab" aria-controls="des" aria-selected="true">Description</a>
                                    </div>
                                </nav>
                            </div>
                            <div class="tab-content" id="pro-detailsContent">
                                <div class="tab-pane fade show active" id="des" role="tabpanel">
                                    <div class="product__details-des">
                                        <p>{{ htmlspecialchars($product->description) }}</p>
                                        
                                        <div class="product__details-des-list mb-20">
                                            <ul>
                                                <li><span>Product ID: {{ $product->product_id }}</span></li>
                                                <li><span>Category: {{ $product->category }}</span></li>
                                                <li><span>Size: {{ $product->size ?? 'N/A' }}</span></li>
                                                <li><span>Status: {{ $product->status }}</span></li>
                                                <li><span>Type: {{ $product->type ?? 'N/A' }}</span></li>
                                                <li><span>Added on: {{ $product->created_at->format('M d, Y') }}</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- shop details area end -->

    <!-- related products area start -->
    <section class="related__product pb-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section__title-wrapper text-center mb-55">
                        <div class="section__title mb-10">
                            <h2>Related Products</h2>
                        </div>
                        <div class="section__sub-title">
                            <p>You might also like these products</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse($related_products as $related)
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="product__wrapper mb-60">
                        <div class="product__thumb">
                            <a href="{{ route('shop.product_details', $related->id) }}" class="w-img">
                                @if ($related->image)
                                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ htmlspecialchars($related->product_name) }}">
                                @else
                                    <img src="https://placehold.co/250x250/cccccc/333333?text=No+Image" alt="No Image">
                                @endif
                            </a>
                            <div class="product__action transition-3">
                                <a href="#" data-bs-toggle="tooltip" data-placement="top" title="Add to Wishlist">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="#" data-bs-toggle="tooltip" data-placement="top" title="Compare">
                                    <i class="fas fa-sliders-h"></i>
                                </a>
                                <a href="{{ route('shop.product_details', $related->id) }}" data-bs-toggle="tooltip" data-placement="top" title="Quick View">
                                    <i class="fas fa-search"></i>
                                </a>
                            </div>
                            @if($related->type == 'latest update')
                            <div class="product__sale">
                                <span class="new">new</span>
                            </div>
                            @elseif($related->type == 'top product')
                            <div class="product__sale">
                                <span class="percent">-20%</span>
                            </div>
                            @endif
                        </div>
                        <div class="product__content p-relative">
                            <div class="product__content-inner">
                                <h4><a href="{{ route('shop.product_details', $related->id) }}">{{ htmlspecialchars($related->product_name) }}</a></h4>
                                <div class="product__price transition-3">
                                    <span>${{ number_format($related->price, 2) }}</span>
                                    @if($related->type == 'top product')
                                    <span class="old-price">${{ number_format($related->price * 1.2, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="add-cart p-absolute transition-3">
                                <a href="{{ route('shop.product_details', $related->id) }}">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>No related products found.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- related products area end -->
</main>
@endsection

@push('scripts')
<script>
    // Quantity Plus/Minus functionality
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.querySelector('.cart-plus-minus input[name="quantity"]');
        if (quantityInput) {
            const minusButton = quantityInput.previousElementSibling;
            const plusButton = quantityInput.nextElementSibling;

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

            // Ensure input is always a number and at least 1
            quantityInput.addEventListener('change', function() {
                let value = parseInt(this.value);
                if (isNaN(value) || value < 1) {
                    this.value = 1;
                }
            });
        }
    });
</script>
@endpush