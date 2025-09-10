@extends('layout.front') {{-- Changed to extend 'front' --}}

@section('title', 'Welcome to My Shop')

@section('content')

<main>
    <!-- slider area start -->
    <section class="slider__area p-relative">
        <div class="slider-active">

            <!-- Slide 1 -->
            <div class="single-slider slider__height d-flex align-items-center" data-background="assets/front/img/slider/bg1.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-8 col-sm-10 col-12">
                            <div class="slider__content">
                                <h2 data-animation="fadeInUp" data-delay=".2s">Where Every Stitch<br> Tells a Story</h2>
                                <p data-animation="fadeInUp" data-delay=".4s">At PCLUXE, we craft more than fashion — we create statements of strength, style, and self-expression.</p>
                                <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Shop the Collection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="single-slider slider__height d-flex align-items-center" data-background="assets/front/img/slider/bg2.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10 col-12">
                            <div class="slider__content">
                                <h2 data-animation="fadeInUp" data-delay=".2s">Power in Every Look</h2>
                                <p data-animation="fadeInUp" data-delay=".4s">Fashion should feel powerful. PCLUXE delivers timeless elegance and bold confidence — no compromises.</p>
                                <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="single-slider slider__height d-flex align-items-center" data-background="assets/front/img/slider/bg3.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10 col-12">
                            <div class="slider__content">
                                <h2 data-animation="fadeInUp" data-delay=".2s">Style That Speaks Volumes</h2>
                                <p data-animation="fadeInUp" data-delay=".4s">From street classics to luxury statements, PCLUXE is your lifestyle brand for quality that turns heads.</p>
                                <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Browse Styles</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- slider area end -->

    <!-- banner area start -->
    <div class="banner__area-2 pb-30 pt-100">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section__title-wrapper text-center mb-55">
                        <div class="section__title mb-10">
                            <h2>Latest Products</h2>
                        </div>
                        <div class="section__sub-title">
                            <p>Browse our complete collection</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row px-2">
                @forelse ($latestProducts as $product)
                @php
                $count = $loop->iteration;
                $position_class = ($count % 2 == 0) ? 'banner-left pl-15' : 'banner-right pr-15';
                $content_class = ($count % 2 == 0) ? 'banner__content-2-right' : '';
                @endphp
                <div class="col-xl-3 col-lg-6">
                    <div class="banner__item-2 {{ $position_class }} p-relative mb-30">
                        <div class="banner__thumb fix">
                            <a href="{{ route('shop.product_details', $product->id) }}" class="w-img">
                                @if ($product->image)
                                <img height="400px" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}">
                                @else
                                <img height="400px" src="[https://placehold.co/400x400/cccccc/333333?text=No+Image](https://placehold.co/400x400/cccccc/333333?text=No+Image)" alt="No Image">
                                @endif
                                @if ($product->type == 'latest update')
                                <div class="product__sale">
                                    <span class="new">Top Sellers</span>
                                </div>
                                @endif
                            </a>
                        </div>
                        <div class="banner__content-2 {{ $content_class }} p-absolute transition-3">
                            <span>{{ ucfirst($product->category) }}</span>
                            <h4><a href="{{ route('shop.product_details', $product->id) }}">{{ $product->product_name }}</a></h4>
                            <p>{{ Str::limit($product->description, 100) }}</p>
                            <a href="{{ route('shop.product_details', $product->id) }}" class="os-btn os-btn-2">
                                buy now / <span>${{ number_format($product->price, 2) }}</span>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>No latest products available. Check back soon!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- banner area end -->

    <!-- product area start -->
    <section class="product__area pt-60 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section__title-wrapper text-center mb-55">
                        <div class="section__title mb-10">
                            <h2>All Products</h2>
                        </div>
                        <div class="section__sub-title">
                            <p>Browse our complete collection</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                @forelse ($allProducts as $product)
                @php
                $isNew = (strtotime($product->created_at) > strtotime('-7 days'));
                $onSale = ($product->type == 'top product');
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="product__wrapper mb-30">
                        <div class="product__thumb">
                            <a href="{{ route('shop.product_details', $product->id) }}" class="w-img">
                                @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" width="400" height="300">
                                @else
                                <img src="[https://placehold.co/250x250/cccccc/333333?text=No+Image](https://placehold.co/250x250/cccccc/333333?text=No+Image)" alt="No Image">
                                @endif
                            </a>
                            <div class="product__action transition-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#productModalId-{{ $product->product_id }}" data-product-id="{{ $product->id }}">
                                    <i class="fas fa-search"></i>
                                </a>
                            </div>
                            @if ($isNew || $onSale)
                            <div class="product__sale">
                                @if ($isNew)
                                <span class="new">new</span>
                                @endif
                                @if ($onSale)
                                <span class="percent">-20%</span> {{-- Assuming a 20% discount for top products --}}
                                @endif
                            </div>
                            @endif
                        </div>
                        <div class="product__content p-relative">
                            <div class="product__content-inner">
                                <h4><a href="{{ route('shop.product_details', $product->id) }}">{{ $product->product_name }}</a></h4>
                                <div class="product__price transition-3">
                                    <span>${{ number_format($product->price, 2) }}</span>
                                    @if ($onSale)
                                    <span class="old-price">${{ number_format($product->price * 1.16, 2) }}</span> {{-- Example old price for 20% discount --}}
                                    @endif
                                </div>
                                <div class="product__meta" style="display: flex; gap: 8px; margin: 8px 0; font-family: 'Courier New', monospace;">
                                    <span style="color: #5D4037; background: #EFEBE9; padding: 2px 6px; border: 1px dotted #8D6E63;">Category: {{ $product->category }}</span>
                                </div>
                            </div>
                            <div class="add-cart p-absolute transition-3">
                                @if ($product->status == 'in-stock')
                                <a href="{{ route('shop.product_details', $product->id) }}" class="add-to-cart">+ View Product</a>
                                @else
                                <a href="#" class="out-of-stock">Out of Stock</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Product Quick View Modal -->
                    <div class="modal fade" id="productModalId-{{ $product->product_id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered product__modal" role="document">
                            <div class="modal-content">
                                <div class="product__modal-wrapper p-relative">
                                    <div class="product__modal-close p-absolute">
                                        <button data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
                                    </div>
                                    <div class="product__modal-inner">
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                <div class="product__modal-box">
                                                    <div class="tab-content" id="modalTabContent">
                                                        <div class="tab-pane fade show active" id="nav1" role="tabpanel" aria-labelledby="nav1-tab">
                                                            <div class="product__modal-img w-img">
                                                                @if ($product->image)
                                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}">
                                                                @else
                                                                <img src="[https://placehold.co/500x500/cccccc/333333?text=No+Image](https://placehold.co/500x500/cccccc/333333?text=No+Image)" alt="No Image">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                <div class="product__modal-content">
                                                    <h4><a href="{{ route('shop.product_details', $product->id) }}">{{ $product->product_name }}</a></h4>
                                                    <div class="product__modal-des mb-40">
                                                        <p>{{ $product->description }}</p>
                                                    </div>
                                                    <div class="product__modal-stock">
                                                        <span>Availability: </span>
                                                        <span>{{ ucfirst(str_replace('-', ' ', $product->status)) }}</span>
                                                    </div>
                                                    <div class="product__modal-stock sku mb-30">
                                                        <span>Product ID: </span>
                                                        <span>{{ $product->product_id }}</span>
                                                    </div>

                                                    <div class="product__modal-price">
                                                        <span>${{ number_format($product->price, 2) }}</span>
                                                        @if ($onSale)
                                                        <span class="old-price">${{ number_format($product->price * 1.16, 2) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('shop.product_details', $product->id) }}" class="add-cart-btn mr-10">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>No products found.</p>
                </div>
                @endforelse
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="product__load-btn text-center mt-25">
                        <a href="{{ route('shop.index') }}" class="os-btn os-btn-3">View All Products</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product area end -->




    <!-- blog area start -->
    <section class="blog__area pb-70 bg-dark">
        <div class="container ">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section__title-wrapper text-center mb-55">
                        <div class="section__title mb-10 pt-30">
                            <h2>Our Blog Posts</h2>
                        </div>
                        <div class="section__sub-title">
                            <p>Welcome to fashion that speaks volumes.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="blog__slider owl-carousel">
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog3.jpg" alt="blog"></a>
                            </div>

                        </div>
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog1.jpg" alt="blog"></a>
                            </div>

                        </div>
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog4.jpg" alt="blog"></a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog area end -->


</main>


@endsection()

@push('scripts')
<script>
    // Quick View Modal Dynamic Content
    document.addEventListener('DOMContentLoaded', function() {
        var quickViewModal = document.getElementById('productQuickViewModal'); // A single modal for quick view
        if (!quickViewModal) {
            // Create a single modal element if it doesn't exist
            quickViewModal = document.createElement('div');
            quickViewModal.className = 'modal fade';
            quickViewModal.id = 'productQuickViewModal';
            quickViewModal.setAttribute('tabindex', '-1');
            quickViewModal.setAttribute('role', 'dialog');
            quickViewModal.setAttribute('aria-hidden', 'true');
            document.body.appendChild(quickViewModal);
        }

        document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target^="#productModalId-"]').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                const productId = this.getAttribute('data-product-id');
                // Fetch product details via AJAX and populate the modal
                fetch(`/api/products/${productId}`) // You'll need to create this API route
                    .then(response => response.json())
                    .then(product => {
                        // Populate the modal content dynamically
                        quickViewModal.innerHTML = `
                            <div class="modal-dialog modal-dialog-centered product__modal" role="document">
                                <div class="modal-content">
                                    <div class="product__modal-wrapper p-relative">
                                        <div class="product__modal-close p-absolute">
                                            <button data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
                                        </div>
                                        <div class="product__modal-inner">
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                    <div class="product__modal-box">
                                                        <div class="tab-content">
                                                            <div class="tab-pane fade show active">
                                                                <div class="product__modal-img w-img">
                                                                    <img src="${product.image ? '/storage/' + product.image : 'https://placehold.co/500x500/cccccc/333333?text=No+Image'}" alt="${product.product_name}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                    <div class="product__modal-content">
                                                        <h4><a href="/product-details/${product.id}">${product.product_name}</a></h4>
                                                        <div class="product__modal-des mb-40">
                                                            <p>${product.description}</p>
                                                        </div>
                                                        <div class="product__modal-stock">
                                                            <span>Availability: </span>
                                                            <span>${product.status.replace('-', ' ')}</span>
                                                        </div>
                                                        <div class="product__modal-stock sku mb-30">
                                                            <span>Product ID: </span>
                                                            <span>${product.product_id}</span>
                                                        </div>
                                                        <div class="product__modal-price">
                                                            <span>$${product.price.toFixed(2)}</span>
                                                            ${product.type === 'top product' ? `<span class="old-price">$${(product.price * 1.2).toFixed(2)}</span>` : ''}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="/product-details/${product.id}" class="add-cart-btn mr-10">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        var modalInstance = new bootstrap.Modal(quickViewModal);
                        modalInstance.show();
                    })
                    .catch(error => console.error('Error fetching product details:', error));
            });
        });
    });
</script>
@endpush